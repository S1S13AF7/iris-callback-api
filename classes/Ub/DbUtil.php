<?php
# кодування UTF-8

version_compare(PHP_VERSION, '7.0', '>=') or die('PHP >= 7.0 required');

$db_conf = dirname(__DIR__) . '/db.php';
$db_example = dirname(__DIR__) . '/db.example.php';

if (!is_file($db_conf) && is_file($db_example)) {
	@copy($db_example, $db_conf);
}

if (is_file($db_conf)) {
	require_once $db_conf;
} else {
	header('Content-Type: text/plain; charset=utf-8', true);
	exit('DB config not found (classes/db.php)');
}

class UbDbUtil {
	/** @return mysqli|null */
	static function singleton() {
		static $db;
		if (!$db) {
			if (!defined('DB_HOST') || !defined('DB_USER') || !defined('DB_PASSWORD') || !defined('DB_DATABASE')) {
				header('Content-Type: text/plain; charset=utf-8', true);
				exit('DB connection constants are not defined');
			}
			mysqli_report(MYSQLI_REPORT_OFF);
			$db = @new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);
			if ($db->connect_errno) {
				$errno = $db->connect_errno;
				$db = null;
				header('Content-Type: application/json; charset=utf-8', true);
				echo json_encode([
					'error' => [
						'error_code' => $errno,
						'error_msg' => 'DB connection error (check classes/db.php)'
					]
				], JSON_UNESCAPED_UNICODE);
				exit;
			}
			$db->set_charset('utf8mb4');
		}
		return $db;
	}

	static function select($query) {
		$db = self::singleton();
		$items = $db->query($query);
		if (!$items) {
			return [];
		}
		return $items->fetch_all(MYSQLI_ASSOC);
	}

	static function selectOne($query) {
		$items = self::select($query);
		if (count($items) > 0)
			return $items[0];
		return null;
	}

	static function query($query) {
		$db = self::singleton();
		$db->query($query);
		return $db->affected_rows;
	}

	static function stringVal($val) {
		return '"' . self::stringValStripped($val) . '"';
	}

	static function stringValStrippedLike($val) {
		return str_replace(array('%', '_'), array('\%', '\_'), self::stringValStripped($val));
	}

	static function stringValStripped($val) {
		$db = self::singleton();
		return $db->escape_string((string)$val);
	}

	static function intVal($val) {
		return intval($val);
	}
}
