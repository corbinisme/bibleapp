import unittest
from html.parser import HTMLParser

from security_test import request


class VerseLinks(HTMLParser):
    def __init__(self, verse_id):
        super().__init__()
        self.verse_id = verse_id
        self.in_verse = False
        self.link = None
        self.links = []

    def handle_starttag(self, tag, attrs):
        attrs = dict(attrs)
        if tag == "span" and attrs.get("id") == self.verse_id:
            self.in_verse = True
        elif self.in_verse and tag == "a":
            self.link = [attrs["href"], ""]

    def handle_data(self, data):
        if self.link is not None:
            self.link[1] += data

    def handle_endtag(self, tag):
        if tag == "a" and self.link is not None:
            self.links.append(tuple(self.link))
            self.link = None
        elif tag == "span" and self.in_verse:
            self.in_verse = False


class BibleForgeTests(unittest.TestCase):
    def test_hebrew_words_and_untranslated_token(self):
        status, body = request("/bible/fetch.php", {
            "book": "1", "chapter": "1", "strongs": "true"
        })
        self.assertEqual(status, 200)
        parser = VerseLinks("Genesis11")
        parser.feed(body)
        self.assertIn(("getStrongs.php?num=7225&language=hebrew", "beginning"), parser.links)
        self.assertIn(("getStrongs.php?num=8064&language=hebrew", "heaven"), parser.links)
        self.assertIn(("getStrongs.php?num=853&language=hebrew", "°"), parser.links)
        self.assertNotIn(("getStrongs.php?num=8064&language=hebrew", "°"), parser.links)

    def test_greek_words_and_special_verse(self):
        status, body = request("/bible/fetch.php", {
            "book": "40", "chapter": "1", "strongs": "true"
        })
        self.assertEqual(status, 200)
        parser = VerseLinks("Matthew11")
        parser.feed(body)
        self.assertIn(("getStrongs.php?num=2424&language=greek", "Jesus"), parser.links)
        status, body = request("/bible/fetch.php", {"book": "19", "chapter": "3"})
        self.assertEqual(status, 200)
        self.assertIn("<span id='Psalms30'><strong>Title</strong>", body)

    def test_lexicon_language_and_missing_entries(self):
        status, hebrew = request("/bible/getStrongs.php", {"num": "430", "language": "hebrew"})
        self.assertEqual(status, 200)
        self.assertIn("<strong>H430</strong>", hebrew)
        self.assertIn("ʾĕlōhîm", hebrew)
        status, greek = request("/bible/getStrongs.php", {"num": "430", "language": "greek"})
        self.assertEqual(status, 200)
        self.assertIn("<strong>G430</strong>", greek)
        self.assertIn("anechomai", greek)
        self.assertEqual(request("/bible/getStrongs.php", {"num": "999999", "language": "hebrew"})[0], 404)
        self.assertEqual(request("/bible/getStrongs.php", {"num": "430", "language": "other"})[0], 400)

    def test_related_hebrew_entries_are_explicit_cross_references(self):
        status, body = request("/bible/getStrongs.php", {
            "num": "2424", "language": "greek", "related": "1"
        })
        self.assertEqual(status, 200)
        self.assertIn("<strong>G2424</strong>", body)
        self.assertIn("<strong>H3091</strong>", body)
        self.assertLess(body.index("<strong>G2424</strong>"), body.index("<hr>"))
        self.assertLess(body.index("<hr>"), body.index("<strong>H3091</strong>"))
        self.assertNotIn("<strong>H2424</strong>", body)

        status, body = request("/bible/getStrongs.php", {
            "num": "2424", "language": "greek"
        })
        self.assertEqual(status, 200)
        self.assertNotIn("<strong>H3091</strong>", body)

        status, body = request("/bible/getStrongs.php", {
            "num": "184", "language": "greek", "related": "1"
        })
        self.assertEqual(status, 200)
        self.assertIn("<strong>H1818</strong>", body)
        self.assertIn("<strong>H2506</strong>", body)

        status, body = request("/bible/getStrongs.php", {
            "num": "430", "language": "greek", "related": "1"
        })
        self.assertEqual(status, 200)
        self.assertIn("<strong>G430</strong>", body)
        self.assertNotIn("<hr>", body)
        self.assertNotIn("<strong>H430</strong>", body)

        status, body = request("/bible/getStrongs.php", {
            "num": "430", "language": "hebrew", "related": "1"
        })
        self.assertEqual(status, 200)
        self.assertIn("<strong>H430</strong>", body)
        self.assertNotIn("<strong>G430</strong>", body)

    def test_missing_chapter_is_explicit(self):
        self.assertEqual(request("/bible/fetch.php", {"book": "1", "chapter": "999"})[0], 404)


if __name__ == "__main__":
    unittest.main()
