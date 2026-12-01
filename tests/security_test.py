import os
import unittest
from html.parser import HTMLParser
from urllib.error import HTTPError
from urllib.parse import urlencode
from urllib.request import urlopen


BASE_URL = os.environ["BIBLE_TEST_BASE_URL"].rstrip("/")


def request(path, params):
    url = BASE_URL + path + "?" + urlencode(params)
    try:
        response = urlopen(url)
    except HTTPError as error:
        response = error
    with response:
        return response.status, response.read().decode("utf-8")


class IframeParser(HTMLParser):
    def __init__(self):
        super().__init__()
        self.iframes = []

    def handle_starttag(self, tag, attrs):
        if tag == "iframe":
            self.iframes.append(dict(attrs))


class SecurityTests(unittest.TestCase):
    def test_chapter_queries_and_injection_rejection(self):
        status, body = request("/bible/main.php", {
            "book": "1", "chapter": "1", "verse": "1-3", "nowrap": "true"
        })
        self.assertEqual(status, 200)
        self.assertIn("In the beginning", body)
        self.assertIn("And the earth", body)
        self.assertNotIn("And God saw the light", body)
        status, body = request("/bible/main.php", {
            "book": "1", "chapter": "1-2", "strongs": "true", "nowrap": "true"
        })
        self.assertEqual(status, 200)
        self.assertIn("getStrongs.php?num=", body)
        self.assertIn("<h2>Chapter 2</h2>", body)
        self.assertNotIn("Fatal error", body)
        for field in ("book", "chapter", "verse"):
            params = {"book": "1", "chapter": "1", "verse": "1"}
            params[field] = "1 OR 1=1"
            with self.subTest(field=field):
                self.assertEqual(request("/bible/main.php", params)[0], 400)

    def test_search_is_parameterized_and_highlights_literal_text(self):
        for path, key in (("/bible/search.php", "s"), ("/bible/main.php", "search")):
            with self.subTest(path=path):
                status, body = request(path, {key: "beginning"})
                self.assertEqual(status, 200)
                self.assertIn("<u>beginning</u>", body)
                status, body = request(path, {key: "' OR '1'='1"})
                self.assertEqual(status, 200)
                self.assertIn("(0 matches)", body)

    def test_strongs_lookup_rejects_sql_and_preserves_languages(self):
        for number in ("0430", "26"):
            with self.subTest(number=number):
                status, body = request("/bible/getStrongs.php", {"num": number})
                self.assertEqual(status, 200)
                self.assertIn("<h3", body)
        self.assertEqual(request("/bible/getStrongs.php", {"num": '1" OR 1=1'})[0], 400)

    def test_request_values_cannot_inject_scripts(self):
        payload = "</script><script>alert(93848)</script>"
        cases = (
            ("/bible/index.php", {"book": payload}),
            ("/bible/index.php", {"book": "1", "chapter": "1", "highlight": payload}),
            ("/bible/index.php", {"book": "1", "chapter": "1", "verse": payload}),
            ("/bible/main.php", {"search": payload}),
            ("/bible/search.php", {"s": payload}),
        )
        for path, params in cases:
            with self.subTest(path=path, params=params):
                status, body = request(path, params)
                self.assertEqual(status, 200)
                self.assertNotIn(payload, body)
                self.assertNotIn("<script>alert(93848)</script>", body)

    def test_hymnal_parameter_cannot_inject_iframe_attributes(self):
        status, body = request("/music/app.php", {"hymnal": 'ucg" onload="alert(93848)'})
        self.assertEqual(status, 200)
        parser = IframeParser()
        parser.feed(body)
        self.assertEqual(len(parser.iframes), 1)
        self.assertNotIn("onload", parser.iframes[0])
        self.assertEqual(
            parser.iframes[0]["src"],
            "https://hymnal.corbinrose.com?c=ucg%22%20onload%3D%22alert%2893848%29",
        )


if __name__ == "__main__":
    unittest.main()
