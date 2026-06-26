<?php
declare(strict_types=1);

/**
 * Cookie Clicker - Game Configuration
 * Copy this file to config.php and adjust values if needed.
 * 复制本文件为 config.php，按需修改参数。
 */

define('INITIAL_COOKIES', 0);
define('INITIAL_CLICK_POWER', 1);
define('INITIAL_AUTO_POWER', 0.5);
define('INITIAL_CLICK_LEVEL', 0);
define('INITIAL_AUTO_LEVEL', 0);

define('CLICK_UPGRADE_BASE_COST', 10);
define('CLICK_UPGRADE_COST_MULTIPLIER', 1.5);
define('AUTO_UPGRADE_BASE_COST', 50);
define('AUTO_UPGRADE_COST_MULTIPLIER', 1.8);

define('CLICK_POWER_INCREMENT', 1);
define('AUTO_POWER_INCREMENT', 0.5);

define('SAVE_FILE_PATH', __DIR__ . '/data/game_save.json');
