<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * GameState - 饼干点击器游戏状态管理类
 * 使用JSON文件持久化存储游戏进度
 */
class GameState {
    public float $cookies;
    public float $clickPower;
    public float $autoPower;
    public int $lastTimestamp;
    public int $upgradeClickLevel;
    public int $upgradeAutoLevel;

    public function __construct() {
        $this->reset();
    }

    /**
     * 重置为初始状态
     */
    public function reset(): void {
        $this->cookies = INITIAL_COOKIES;
        $this->clickPower = INITIAL_CLICK_POWER;
        $this->autoPower = INITIAL_AUTO_POWER;
        $this->lastTimestamp = time();
        $this->upgradeClickLevel = INITIAL_CLICK_LEVEL;
        $this->upgradeAutoLevel = INITIAL_AUTO_LEVEL;
    }

    /**
     * 从JSON文件加载游戏状态
     */
    public static function load(): self {
        $state = new self();
        $savePath = SAVE_FILE_PATH;
        
        if (!file_exists($savePath)) {
            // 如果存档文件不存在，创建默认存档
            $state->save();
            return $state;
        }

        $json = file_get_contents($savePath);
        if ($json === false) {
            return $state;
        }

        $data = json_decode($json, true);
        if ($data === null || !is_array($data)) {
            return $state;
        }

        $state->cookies = (float)($data['cookies'] ?? INITIAL_COOKIES);
        $state->clickPower = (float)($data['clickPower'] ?? INITIAL_CLICK_POWER);
        $state->autoPower = (float)($data['autoPower'] ?? INITIAL_AUTO_POWER);
        $state->lastTimestamp = (int)($data['lastTimestamp'] ?? time());
        $state->upgradeClickLevel = (int)($data['upgradeClickLevel'] ?? INITIAL_CLICK_LEVEL);
        $state->upgradeAutoLevel = (int)($data['upgradeAutoLevel'] ?? INITIAL_AUTO_LEVEL);

        // 如果存档中没有 lastTimestamp，设为当前时间
        if ($state->lastTimestamp <= 0) {
            $state->lastTimestamp = time();
        }

        return $state;
    }

    /**
     * 保存当前游戏状态到JSON文件
     */
    public function save(): bool {
        $data = [
            'cookies' => $this->cookies,
            'clickPower' => $this->clickPower,
            'autoPower' => $this->autoPower,
            'lastTimestamp' => $this->lastTimestamp,
            'upgradeClickLevel' => $this->upgradeClickLevel,
            'upgradeAutoLevel' => $this->upgradeAutoLevel,
        ];

        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            return false;
        }

        // 确保目录存在
        $dir = dirname(SAVE_FILE_PATH);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $result = file_put_contents(SAVE_FILE_PATH, $json, LOCK_EX);
        return $result !== false;
    }

    /**
     * 转换为数组（用于JSON响应）
     */
    public function toArray(): array {
        return [
            'cookies' => $this->cookies,
            'clickPower' => $this->clickPower,
            'autoPower' => $this->autoPower,
            'upgradeClickLevel' => $this->upgradeClickLevel,
            'upgradeAutoLevel' => $this->upgradeAutoLevel,
            'clickUpgradeCost' => getClickUpgradeCost($this->upgradeClickLevel),
            'autoUpgradeCost' => getAutoUpgradeCost($this->upgradeAutoLevel),
        ];
    }
}
