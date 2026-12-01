<?php
if ((isset($_GET['search']) && !is_string($_GET['search'])) ||
	(isset($_GET['book']) && (!is_string($_GET['book']) || !preg_match('/\A[1-9][0-9]{0,2}\z/', $_GET['book']))) ||
	(isset($_GET['chapter']) && (!is_string($_GET['chapter']) || !preg_match('/\A[1-9][0-9]{0,2}(?:-[1-9][0-9]{0,2})?\z/', $_GET['chapter']))) ||
	(isset($_GET['verse']) && (!is_string($_GET['verse']) || !preg_match('/\A(?:-1|[0-9]{1,3}(?:-[0-9]{1,3})?)\z/', $_GET['verse'])))) {
	http_response_code(400);
	exit('Invalid Bible request');
}

$root = realpath($_SERVER["DOCUMENT_ROOT"]);
$page = "bible";
include "{$root}//include/head.php";
include("common.php");

if (!isset($_GET['nowrap'])) {
	include 'top.php';
}

if (isset($_GET['search'])) {
	$results = searchVerses($bibleConn, $_GET['search']);
	$bookNames = getBookNames($conn);
	echo '<h2>You searched for ' . htmlspecialchars($_GET['search'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	echo '(' . mysqli_num_rows($results) . ' matches)</h2>';
	?>
	<form name="searcher">
		<label>Search: <input type="text" name="search"/></label>
		<input type="submit" />
	</form>
	<?php
	while ($result = mysqli_fetch_assoc($results)) {
		echo "<a href='main.php?book=" . $result['book'] . '&amp;chapter=' . $result['chapter']
			. '&amp;verse=' . $result['verse'] . "'><strong>";
		echo htmlspecialchars(getBookName($bookNames, $result['book']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
		echo ' ' . $result['chapter'] . ':' . $result['verse'] . '</strong></a> ';
		echo highlightSearchMatches($result['text'], $_GET['search']) . '<hr />';
	}
} elseif (isset($_GET['book'])) {
	$endChap = min((int)$endChap, (int)$chaps);
	$firstVerse = isset($_GET['chapter'], $_GET['verse']) ? (int)$verseStart : 0;
	$lastVerse = isset($_GET['chapter'], $_GET['verse']) ? (int)$verseEnd : 255;
	for ($iterate = (int)$startChap; $iterate <= $endChap; $iterate++) {
		echo '<h2>Chapter ' . $iterate . '</h2>';
		$results = getChapterWords($bibleConn, (int)$number, $iterate, $firstVerse, $lastVerse);
		renderChapterWords($results, (int)$number, $iterate, $number, $showStrongs);
	}
	echo "<section class='showMore'>";
	if (isset($_GET['verse'])) {
		echo "<a href='main.php?book={$number}&amp;chapter={$startChap}&amp;highlight=" . $_GET['verse'] . "'>show full chapter</a> | ";
	}
	if (isset($_GET['chapter'])) {
		echo "<a href='main.php?book={$number}'>show full book</a> | ";
	}
	echo "<a href='main.php'>back to list</a></section>";
} else {
	$books = getBookNames($conn);
	echo '<h1>Books of the Bible</h1><table>';
	foreach ($books as $number => $name) {
		echo "<tr><td><a name='book" . $number . "' href='main.php?book=" . $number . "'>"
			. htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</a></td></tr>';
	}
	echo '</table>';
}

if (!isset($_GET['nowrap'])) {
	echo '<script>var book = ' . (int)($_GET['book'] ?? 1)
		. '; var bibleLegacyPage = true; var initialChapter = ' . (int)($startChap ?? 1) . ';</script>';
	include 'bot.php';
}
mysqli_close($bibleConn);
mysqli_close($conn);
