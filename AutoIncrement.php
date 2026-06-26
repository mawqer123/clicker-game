<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/GameState.php';

/**
 * AutoIncrement - 挂机收益自动计算模块
 * 根据两次请求的时间差和当前自动收益速率，计算离线期间赚取的饼干
 */
class AutoIncrement {

    /**
     * 计算挂机收益
     * 
     * 根据当前时间与上次记录时间的时间差，结合自动收益速率，
     * 计算应增加的饼干数量，并更新最后时间戳。
     *
     * @param GameState $state 当前游戏状态
     * @param int $currentTimestamp 当前时间戳（秒），如果为0则使用time()
     * @return GameState 更新后的游戏状态
     */
    public static function calculateIdleEarnings(GameState $state, int $currentTimestamp = 0): GameState {
        if ($currentTimestamp <= 0) {
            $currentTimestamp = time();
        }

        $lastTimestamp = $state->lastTimestamp;

        // 如果时间戳异常（当前时间早于上次时间），认为是新会话，不计算离线收益
        if ($currentTimestamp <= $lastTimestamp) {
            $state->lastTimestamp = $currentTimestamp;
            return $state;
        }

        $timeDiff = $currentTimestamp - $lastTimestamp;

        // 限制最大离线时间（防止玩家离开太久导致收益爆炸）
        // 最多计算 86400 秒（24小时）的离线收益
        $maxIdleTime = 86400;
        if ($timeDiff > $maxIdleTime) {
            $timeDiff = $maxIdleTime;
        }

        // 计算挂机收益（自动收益速率 × 离线秒数）
        $idleEarnings = $state->autoPower * $timeDiff;

        // 更新饼干数量
        $state->cookies += $idleEarnings;

        // 更新最后时间戳
        $state->lastTimestamp = $currentTimestamp;

        return $state;
    }

    /**
     * 获取挂机收益摘要（用于通知玩家离线收益）
     */
    public static function getIdleEarningsSummary(GameState $state, int $currentTimestamp = 0): array {
        if ($currentTimestamp <= 0) {
            $currentTimestamp = time();
        }

        $timeDiff = $currentTimestamp - $state->lastTimestamp;
        if ($timeDiff <= 0) {
            return [
                'earned' => 0.0,
                'seconds' => 0,
                'message' => '',
            ];
        }

        $maxIdleTime = 86400;
        if ($timeDiff > $maxIdleTime) {
            $timeDiff = $maxIdleTime;
        }

        $earned = $state->autoPower * $timeDiff;

        $seconds = $timeDiff;
        $minutes = intdiv($seconds, 60);
        $hours = intdiv($minutes, 60);

        $timeStr = '';
        if ($hours > 0) {
            $timeStr .= "{$hours}小时";
            $minutes %= 60;
        }
        if ($minutes > 0) {
            $timeStr .= "{$minutes}分钟";
        }
        $seconds %= 60;
        if ($seconds > 0 || $timeStr === '') {
            $timeStr .= "{$seconds}秒";
        }

        return [
            'earned' => round($earned, 1),
            'seconds' => $timeDiff,
            'message' => sprintf('你离线了%s，挂机赚取了 %.1f 饼干！', $timeStr, $earned),
        ];
    }
}
