<?php


ini_set('display_errors', '1');

error_reporting(E_ALL);
ini_set('log_errors', '1');
ini_set('error_log', '/home/onebodyonespirit/www/www/bible/bible-errors.log');

function connectBibleDatabase($host, $user, $password, $database, $port) {
	try {
		$conn = @mysqli_connect($host, $user, $password, $database, $port);
	} catch (mysqli_sql_exception $error) {
		$code = (int) $error->getCode();
		error_log('Bible database connection failed (MySQL error ' . $code . ')');
		http_response_code(500);
		exit('Database connection unavailable (MySQL error ' . $code . ').');
	}
	if ($conn === false) {
		$code = (int) mysqli_connect_errno();
		error_log('Bible database connection failed (MySQL error ' . $code . ')');
		http_response_code(500);
		exit('Database connection unavailable (MySQL error ' . $code . ').');
	}
	return $conn;
}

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

$conn = connectBibleDatabase($dbhost, $dbuser, $dbpass, $dbname, $dbport);

?>
