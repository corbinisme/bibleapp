<?php

require_once __DIR__ . '/conn.php';

if (getenv('IS_DDEV_PROJECT') === 'true') {
	$bibleforgeDbName = 'bible';
} else {
	if (!isset($config['bibleforge_dbname']) || $config['bibleforge_dbname'] === '') {
		throw new RuntimeException('Missing Bible database configuration: bibleforge_dbname');
	}
	$bibleforgeDbName = $config['bibleforge_dbname'];
}

$bibleConn = connectBibleDatabase($dbhost, $dbuser, $dbpass, $bibleforgeDbName, $dbport);
mysqli_set_charset($bibleConn, 'utf8mb4');

function getBookNames($conn) {
	$names = array();
	$books = mysqli_query($conn, 'SELECT number, book FROM books');
	while ($row = mysqli_fetch_assoc($books)) {
		$names[(int)$row['number']] = $row['book'];
	}
	return $names;
}

function getBookName($names, $number) {
	if (!isset($names[(int)$number])) {
		throw new RuntimeException('Book metadata not found for book ' . (int)$number);
	}
	return $names[(int)$number];
}

function getChapterWords($conn, $book, $chapter, $firstVerse = 0, $lastVerse = 255) {
	// BibleForge verse IDs encode the book, chapter, and verse.
	$firstId = $book * 1000000 + $chapter * 1000 + max(0, $firstVerse);
	$lastId = $book * 1000000 + $chapter * 1000 + min(255, $lastVerse);
	$statement = mysqli_prepare($conn, 'SELECT e.verse, e.word, e.implied, e.paragraph, o.strongs
		FROM bible_en e LEFT JOIN bible_original o ON o.id = e.orig_id
		WHERE e.verseID BETWEEN ? AND ? AND e.book = ? AND e.chapter = ?
		ORDER BY e.verse, e.id');
	mysqli_stmt_bind_param($statement, 'iiii', $firstId, $lastId, $book, $chapter);
	mysqli_stmt_execute($statement);
	$results = mysqli_stmt_get_result($statement);
	mysqli_stmt_close($statement);
	return $results;
}

function renderChapterWords($results, $book, $chapter, $idPrefix, $showStrongs) {
	$currentVerse = null;
	$language = $book <= 39 ? 'hebrew' : 'greek';
	while ($row = mysqli_fetch_assoc($results)) {
		$verse = (int)$row['verse'];
		if ($currentVerse !== $verse) {
			if ($currentVerse !== null) {
				echo '</span> ';
				if ((int)$row['paragraph'] === 1) {
					echo '</p><p>';
				}
			} else {
				echo '<p>';
			}
			$currentVerse = $verse;
			$id = htmlspecialchars($idPrefix . $chapter . $verse, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
			$label = $verse === 0 ? 'Title' : ($verse === 255 ? 'Note' : (string)$verse);
			echo "<span id='" . $id . "'><strong>" . $label . '</strong> ';
		}

		$word = $row['word'];
		if ($word === '' && (!$showStrongs || $row['strongs'] === null)) {
			continue;
		}
		$text = $word === '' ? '&deg;' : htmlspecialchars($word, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
		if ((int)$row['implied'] === 1) {
			$text = '<em>' . $text . '</em>';
		}
		if ($showStrongs && $row['strongs'] !== null && (int)$row['strongs'] > 0) {
			$label = $word === '' ? ' title="No English word" aria-label="Untranslated Strong\'s '
				. ($language === 'hebrew' ? 'H' : 'G') . (int)$row['strongs'] . '"' : '';
			$text = "<a class='strongs-link' href='getStrongs.php?num=" . (int)$row['strongs']
				. '&amp;language=' . $language . "'" . $label . '>' . $text . '</a>';
		}
		echo $text . ' ';
	}
	if ($currentVerse !== null) {
		echo '</span></p>';
	}
}
