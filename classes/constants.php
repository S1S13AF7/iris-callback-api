<?php
# кодування UTF-8

version_compare(PHP_VERSION, '7.0', '>=') or die('PHP >= 7.0 required');

# Коди помилок протоколу Iris Callback API
if (!defined('UB_ERROR_NO_DATA')) {
	define('UB_ERROR_NO_DATA', 1);
}
if (!defined('UB_ERROR_NO_METHOD_FOUND')) {
	define('UB_ERROR_NO_METHOD_FOUND', 2);
}
if (!defined('UB_ERROR_USER_SECRET')) {
	define('UB_ERROR_USER_SECRET', 3);
}
if (!defined('UB_ERROR_NO_CHAT')) {
	define('UB_ERROR_NO_CHAT', 4);
}
if (!defined('UB_ERROR_CANT_BIND_CHAT')) {
	define('UB_ERROR_CANT_BIND_CHAT', 10);
}

#EOF
