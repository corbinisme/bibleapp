<?php
$num = $_GET['num'] ?? '01';
$language = $_GET['language'] ?? (is_string($num) && str_starts_with($num, '0') ? 'hebrew' : 'greek');
if (!is_string($num) || !preg_match('/\A[0-9]{1,6}\z/', $num) ||
	!is_string($language) || !in_array($language, array('hebrew', 'greek'), true)) {
	http_response_code(400);
	exit("Invalid Strong's lookup");
}

require_once __DIR__ . '/bibleforge.php';
$table = $language === 'hebrew' ? 'lexicon_hebrew' : 'lexicon_greek';
$number = (int)$num;
$statement = mysqli_prepare($bibleConn, "SELECT * FROM $table WHERE strongs = ? ORDER BY id");
mysqli_stmt_bind_param($statement, 'i', $number);
mysqli_stmt_execute($statement);
$results = mysqli_stmt_get_result($statement);
mysqli_stmt_close($statement);
if (mysqli_num_rows($results) === 0) {
	http_response_code(404);
	exit("Strong's entry not found");
}

function lexiconText($value) {
	return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function renderLexiconDefinition($value) {
	if (is_array($value)) {
		echo '<ul>';
		foreach ($value as $item) {
			echo '<li>';
			renderLexiconDefinition($item);
			echo '</li>';
		}
		echo '</ul>';
	} elseif (is_string($value)) {
		echo lexiconText($value);
	} else {
		throw new UnexpectedValueException('Invalid lexicon definition');
	}
}

function renderLexiconEntry($row, $data, $language, $number) {
	$prefix = $language === 'hebrew' ? 'H' : 'G';
	echo '<div class="lexicon-entry"><strong>' . $prefix . $number . '</strong> ';
	echo '<h3 class="inline">' . lexiconText($row['base_word']) . '</h3>';
	if (isset($data['pronun']['sbl'])) {
		echo '<p>' . lexiconText($data['pronun']['sbl']) . '</p>';
	}
	if (isset($data['pronun']['dic'])) {
		echo '<p>Pronunciation: ' . lexiconText($data['pronun']['dic']) . '</p>';
	}
	if (isset($row['part_of_speech']) && $row['part_of_speech'] !== '') {
		echo '<p>Part of speech: ' . lexiconText($row['part_of_speech']) . '</p>';
	}
	if (isset($data['deriv']) && $data['deriv'] !== '') {
		echo '<p>Derivation: ' . lexiconText($data['deriv']) . '</p>';
	}
	if (isset($data['def']['short']) && $data['def']['short'] !== '') {
		echo '<p>' . lexiconText($data['def']['short']) . '</p>';
	}
	if (isset($data['def']['long'])) {
		renderLexiconDefinition($data['def']['long']);
	}
	if ($row['usage'] !== '') {
		echo '<p>Usage: ' . lexiconText($row['usage']) . '</p>';
	}
	echo '</div>';
}

$hebrewReferences = array();
while ($row = mysqli_fetch_assoc($results)) {
	$data = json_decode($row['data'], true, 512, JSON_THROW_ON_ERROR);
	renderLexiconEntry($row, $data, $language, $number);
	if ($language === 'greek' && ($_GET['related'] ?? null) === '1' && isset($data['see'])) {
		if (!is_array($data['see'])) {
			throw new UnexpectedValueException('Invalid lexicon cross-references');
		}
		foreach ($data['see'] as $reference) {
			if (is_string($reference) && preg_match('/\AH[0-9]{1,6}\z/', $reference)) {
				$hebrewNumber = (int)substr($reference, 1);
				if ($hebrewNumber > 0) {
					$hebrewReferences[$hebrewNumber] = $hebrewNumber;
				}
			}
		}
	}
}

if ($hebrewReferences) {
	$statement = mysqli_prepare($bibleConn, 'SELECT * FROM lexicon_hebrew WHERE strongs = ? ORDER BY id');
	foreach ($hebrewReferences as $hebrewNumber) {
		mysqli_stmt_bind_param($statement, 'i', $hebrewNumber);
		mysqli_stmt_execute($statement);
		$relatedResults = mysqli_stmt_get_result($statement);
		echo '<hr><section aria-label="Related Hebrew lexicon entry H' . $hebrewNumber . '">';
		echo '<h3>Related Hebrew entry</h3>';
		if (mysqli_num_rows($relatedResults) === 0) {
			echo '<p>Hebrew entry H' . $hebrewNumber . ' not found.</p>';
		}
		while ($row = mysqli_fetch_assoc($relatedResults)) {
			$data = json_decode($row['data'], true, 512, JSON_THROW_ON_ERROR);
			renderLexiconEntry($row, $data, 'hebrew', $hebrewNumber);
		}
		echo '</section>';
	}
	mysqli_stmt_close($statement);
}
mysqli_close($bibleConn);
mysqli_close($conn);
