<?php

ini_set('display_errors', 1);
error_reporting(E_ALL | E_STRICT);

$dbhost = 'db';
$dbuser = 'db';
$dbpass = 'db';
$dbname = 'db';
$dbport = 3306;

$conn = mysqli_connect($dbhost, $dbuser, $dbpass) or die
    ('Error connecting to mysql');

mysqli_select_db($conn, $dbname);

?>
