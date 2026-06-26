<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/GameState.php';

/**
 * GameLogic - 饼干点击器核心游戏逻辑
 * 所有与点击、升级相关的计算都在这里
 */
class GameLogic {

    /**
     * 处理点击操作
     * 根据当前点击收益增加饼干数量
     */
    public static function handleClick(GameState $state): GameState {
        $state->cookies += $state->clickPower;
        return $state;
    }

    /**
     * 处理升级购买
     * 
     * @param GameState $state 当前游戏状态
     * @param string $upgradeId 升级类型：'click' 或 'auto'
     * @return array{success: bool, message: string, state: GameState}
     */
    public static function handleBuyUpgrade(GameState $state, string $upgradeId): array {
        if ($upgradeId === 'click') {
            $cost = getClickUpgradeCost($state->upgradeClickLevel);
            
            if ($state->cookies < $cost) {
                return [
                    'success' => false,
                    'message' => sprintf('饼干不足！需要 %.1f 饼干，你只有 %.1f', $cost, $state->cookies),
                    'state' => $state,
                ];
            }

            $state->cookies -= $cost;
            $state->upgradeClickLevel++;
            $state->clickPower += CLICK_POWER_INCREMENT;

            return [
                'success' => true,
                'message' => sprintf('点击升级成功！等级 %d，每次点击 +%.1f 饼干', $state->upgradeClickLevel, $state->clickPower),
                'state' => $state,
            ];
        }

        if ($upgradeId === 'auto') {
            $cost = getAutoUpgradeCost($state->upgradeAutoLevel);
            
            if ($state->cookies < $cost) {
                return [
                    'success' => false,
                    'message' => sprintf('饼干不足！需要 %.1f 饼干，你只有 %.1f', $cost, $state->cookies),
                    'state' => $state,
                ];
            }

            $state->cookies -= $cost;
            $state->upgradeAutoLevel++;
            $state->autoPower += AUTO_POWER_INCREMENT;

            return [
                'success' => true,
                'message' => sprintf('自动收益升级成功！等级 %d，每秒 +%.1f 饼干', $state->upgradeAutoLevel, $state->autoPower),
                'state' => $state,
            ];
        }

        return [
            'success' => false,
            'message' => '未知的升级类型',
            'state' => $state,
        ];
    }
}
