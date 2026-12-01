<?php
$search = $_REQUEST['s'] ?? null;
if (!is_string($search)) {
	http_response_code(400);
	exit('Invalid search');
}

include("common.php");
$results = searchVerses($bibleConn, $search);
$bookNames = getBookNames($conn);
echo "<h2>You searched for " . htmlspecialchars($search, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
echo "(" . mysqli_num_rows($results) . " matches)</h2>";

while ($result = mysqli_fetch_assoc($results)) {
	echo "<a href='javascript:void(0)' class='searchLinks' data-book='" . $result['book'] . "'";
	echo " data-chapter='" . $result['chapter'] . "' data-verse='" . $result['verse'] . "'>";
	echo "<strong>" . htmlspecialchars(getBookName($bookNames, $result['book']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . " ";
	echo $result['chapter'] . ":" . $result['verse'];
	echo "</strong></a> " . highlightSearchMatches($result['text'], $search) . "<hr />";
}
