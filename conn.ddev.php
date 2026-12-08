<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

$dbhost = 'db';
$dbuser = 'db';
$dbpass = 'db';
$dbname = 'db';
$dbport = 3306;

$conn = connectBibleDatabase($dbhost, $dbuser, $dbpass, $dbname, $dbport);

?>
