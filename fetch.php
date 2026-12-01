<?php
$positiveInteger = array('options' => array('min_range' => 1));
$book = filter_var($_REQUEST['book'] ?? null, FILTER_VALIDATE_INT, $positiveInteger);
$chapter = filter_var($_REQUEST['chapter'] ?? null, FILTER_VALIDATE_INT, $positiveInteger);
if ($book === false || $chapter === false ||
	(isset($_GET['book']) && filter_var($_GET['book'], FILTER_VALIDATE_INT, $positiveInteger) === false) ||
	(isset($_GET['chapter']) && filter_var($_GET['chapter'], FILTER_VALIDATE_INT, $positiveInteger) === false) ||
	(isset($_GET['verse']) && !is_string($_GET['verse'])) ||
	(isset($_REQUEST['verse']) && !is_string($_REQUEST['verse']))) {
	http_response_code(400);
	exit('Invalid chapter request');
}

include("common.php");
$verse = $_REQUEST['verse'] ?? null;
$showStrongs = ($_REQUEST['strongs'] ?? '') === 'true';
$bookNames = getBookNames($conn);
if (!isset($bookNames[$book])) {
	http_response_code(404);
	exit('Book not found');
}
$bookName = $bookNames[$book];
$results = getChapterWords($bibleConn, $book, $chapter);
if (mysqli_num_rows($results) === 0) {
	http_response_code(404);
	exit('Chapter not found');
}

echo '<h2>' . htmlspecialchars($bookName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . ' ' . $chapter;
if ($verse !== null && $verse !== '-1') {
	echo ':' . htmlspecialchars($verse, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
echo '</h2>';
renderChapterWords($results, $book, $chapter, $bookName, $showStrongs);
