<?php 
	if(isset($_GET['show'])) {
		highlight_file( __FILE__ );
	}
ini_set ('display_errors', 1);
error_reporting (E_ALL | E_STRICT); // show errors!!!!

// connect to db
include("conn.php");	  
require_once __DIR__ . '/bibleforge.php';


$word_list = array();

$wrapper = true;
if(isset($_GET['nowrap'])) {

	$wrapper=false;
	if($_GET['nowrap']=="false") {
		$wrapper=true;
	}
}

$paragraphs = true;
	if(isset($_GET['p'])) {
		$par = $_GET['p'];
		if($par=="false") {
			$paragraphs = true;
		}
	} else {
		$paragraphs = true;
	}
	$showStrongs = true;
	if(isset($_GET['strongs'])) {
		$strongs = $_GET['strongs'];
		if($strongs=="false") {
			$showStrongs = false;
		}
	} else {
		$showStrongs = false;
}


// list verses
if(isset($_GET['book'])) {
	$fullBook=false;
	$number = $_GET['book'];
	$bookStatement = mysqli_prepare($conn, "SELECT * FROM books WHERE number = ?");
	mysqli_stmt_bind_param($bookStatement, 's', $number);
	mysqli_stmt_execute($bookStatement);
	$info = mysqli_stmt_get_result($bookStatement);
	mysqli_stmt_close($bookStatement);
	$bookName ="";
	$chaps = "0";
	while($infos = mysqli_fetch_array($info,1)) {
		//echo "<h1>" . $infos['book'] . "</h1>";	
		$bookName = $infos['book'];
		$chaps = $infos['chapters'];
	}
	//echo "<h1>" . $_GET['book'] . "</h1>";
	if(isset($_GET['chapter'])){
		$pos = strpos($_GET['chapter'], "-");
		if($pos===false){
			$startChap = $_GET['chapter'];
			$endChap = $_GET['chapter'];
		} else {
		$pieces = explode("-", $_GET['chapter']);
		$startChap = $pieces[0];
		$endChap = $pieces[1];
		}
	} else {
		$startChap = "1";
		$endChap = $chaps;
		$fullBook = true;
	}
	
	$chapDuration = $endChap - $startChap;
	
	$verseStart = 1;
	$verseEnd = 1;
	$verseQuery = false;
	$verseRange;
	if(isset($_GET['verse'])) {
		$verseQuery = true;
		$verseRange = $_GET['verse'];

		$pie = explode("-", $verseRange);
		$pieSize = count($pie);
		
		if($pieSize>1) {
			$verseStart = $pie[0];
			$verseEnd = $pie[1];
		} else {
			$verseStart = $verseRange;
			$verseEnd = $verseRange;
		}

	} else {
		$verseStart = 0;
		$verseEnd = 0;
	}
	if($verseEnd>$verseStart) {
		//echo "verses: " . $verseStart . " to " . $verseEnd;
	} else {
		//echo "verse " . $verseStart;
	}

} else {
	$bookName="Search";
	$fullBook=true;
	if(isset($_GET['search'])) {
		$bookName = "Search: " . $_GET['search'];
	}
	
}


function brackets($val) {
	
	return $val;
}

function searchVerses($conn, $search) {
	$pattern = '%' . $search . '%';
	$statement = mysqli_prepare($conn, "SELECT book, chapter, verse, words AS text FROM bible_en_verses WHERE words LIKE ? ORDER BY book, chapter, verse");
	mysqli_stmt_bind_param($statement, 's', $pattern);
	mysqli_stmt_execute($statement);
	$results = mysqli_stmt_get_result($statement);
	mysqli_stmt_close($statement);
	return $results;
}

function highlightSearchMatches($text, $search) {
	if ($search === '') {
		return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	}
	$parts = preg_split('/(' . preg_quote($search, '/') . ')/i', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
	if ($parts === false) {
		throw new RuntimeException('Unable to highlight search results');
	}
	$html = '';
	foreach ($parts as $index => $part) {
		$escaped = htmlspecialchars($part, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
		$html .= $index % 2 ? '<u>' . $escaped . '</u>' : $escaped;
	}
	return $html;
}
