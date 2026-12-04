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

# Коди помилок VK API
if (!defined('VK_BOT_ERROR_ACCESS_DENIED')) {
	define('VK_BOT_ERROR_ACCESS_DENIED', 15);
}
if (!defined('VK_BOT_ERROR_CANT_DELETE_FOR_ALL_USERS')) {
	define('VK_BOT_ERROR_CANT_DELETE_FOR_ALL_USERS', 924);
}
#EOF
