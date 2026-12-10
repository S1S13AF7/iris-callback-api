<?php
# кодування UTF-8

version_compare(PHP_VERSION, '7.0', '>=') or die('PHP >= 7.0 required');

define('ROOT_PATH', dirname(__DIR__) . '/');
define('CLASSES_PATH', __DIR__ . '/');

$db_conf = CLASSES_PATH . 'db.php';
$db_example = CLASSES_PATH . 'db.example.php';

if (is_file(CLASSES_PATH . 'constants.php')) {
	require_once(CLASSES_PATH . 'constants.php');
}

if (!is_file($db_conf) && is_file($db_example)) {
	@copy($db_example, $db_conf);
}

if (is_file($db_conf)) {
	require_once($db_conf);
} else {
	header('Content-Type: text/plain; charset=utf-8', true);
	exit('DB config not found (classes/db.php)');
}

spl_autoload_register(function ($class) {
	$path = CLASSES_PATH . str_replace('\\', '/', $class) . '.php';
	if (is_file($path)) {
		require_once($path);
	}
});

define("SITE_ENCODING", "utf-8");

date_default_timezone_set("Europe/Moscow");

function ppc_strlen($str, $encoding = "UTF-8") {
	return mb_strlen($str, $encoding);
}

function ppc_substr($str, $start, $length = null, $encoding = "UTF-8") {
	if ($length === null)
		$length = ppc_strlen($str);
	return mb_substr($str, $start, $length, $encoding);
}

function ppc_strpos($haystack, $needle, $offset = NULL, $encoding = "UTF-8") {
	return mb_strpos($haystack, $needle, $offset, $encoding);
}

function ppc_strtolower($str, $encoding = "UTF-8") {
	return mb_strtolower($str, $encoding);
}

function ppc_strtoupper($str, $encoding = "UTF-8") {
	return mb_strtoupper($str, $encoding);
}

function ppc_strstr($haystack, $needle, $part, $encoding = "UTF-8") {
	return mb_strstr($haystack, $needle, $part, $encoding);
}

function ppc_charAt($text, $i) {
	if (ppc_strlen($text) <= $i)
		return NULL;
	return ppc_substr($text, $i, 1);
}

function startsWith($text, $part) {
	return (strpos($text, $part) === 0);
}