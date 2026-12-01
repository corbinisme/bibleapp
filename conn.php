<?php

if (getenv('IS_DDEV_PROJECT') === 'true') {
	include __DIR__ . '/conn.ddev.php';
	return;
}

$config = parse_ini_file(__DIR__ . '/.env');
if ($config === false) {
	throw new RuntimeException('Unable to load Bible database configuration');
}

foreach (array('dbhost', 'dbuser', 'dbpass', 'dbname') as $key) {
	if (!array_key_exists($key, $config)) {
		throw new RuntimeException('Missing Bible database configuration: ' . $key);
	}
}

$dbhost = $config['dbhost'];
$dbuser = $config['dbuser'];
$dbpass = $config['dbpass'];
$dbname = $config['dbname'];
$dbport = isset($config['dbport']) ? (int) $config['dbport'] : 3308;

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname, $dbport);
if (!$conn) {
	throw new RuntimeException('Error connecting to MySQL: ' . mysqli_connect_error());
}

?>
