<?php
# кодування UTF-8

version_compare(PHP_VERSION, '7.0', '>=') or die('PHP >= 7.0 required');

class UbDataManager {

	function get($userId) {
		return $this->prepareUser(UbDbUtil::selectOne($this->getSelect('id_user = ' . UbDbUtil::intVal($userId))));
	}

	private function getSelect($cond) {
		return 'SELECT * FROM userbot_data WHERE ' . $cond;
	}

	public function getByIdSecret($userId, $secret) {
		return $this->prepareUser(UbDbUtil::selectOne($this->getSelect('id_user = ' . UbDbUtil::intVal($userId) . ' AND secret = ' . UbDbUtil::stringVal($secret))));
	}

	private function prepareUser($u) {
		if (!is_array($u)) {
			return $u;
		}
		if (!array_key_exists('token1', $u)) {
			try {
				UbDbUtil::query("ALTER TABLE `userbot_data` ADD `token1` varchar(255) NOT NULL DEFAULT '' AFTER `token`");
			} catch (\Throwable $e) {
				# ігноруємо, якщо колонка вже додана
			}
			$u['token1'] = '';
		}
		if (!empty($u['token1'])) {
			$u['token'] = $u['token1'];
		}
		return $u;
	}
}
