<?php
declare(strict_types=1);

/**
 * 饼干点击器 API 入口
 * 处理所有前端请求：点击、升级、同步挂机收益
 * 所有响应均为 JSON 格式
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/GameState.php';
require_once __DIR__ . '/GameLogic.php';
require_once __DIR__ . '/AutoIncrement.php';

// 设置 HTTP 响应头
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// 处理 OPTIONS 预检请求
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// 解析请求参数（支持 GET 和 POST）
$action = $_REQUEST['action'] ?? '';
$upgradeId = $_REQUEST['upgrade_id'] ?? '';

// 加载游戏状态
$state = GameState::load();

// 根据动作类型执行相应的游戏逻辑
switch ($action) {
    case API_ACTION_CLICK:
        // 点击：增加饼干
        $state = GameLogic::handleClick($state);
        $state->save();
        $response = [
            'success' => true,
            'message' => '点击成功！+'.round($state->clickPower, 1).' 饼干',
            'state' => $state->toArray(),
        ];
        break;

    case API_ACTION_BUY_UPGRADE:
        // 升级：购买升级
        if (empty($upgradeId)) {
            $response = [
                'success' => false,
                'message' => '缺少升级类型参数',
                'state' => $state->toArray(),
            ];
            break;
        }

        $result = GameLogic::handleBuyUpgrade($state, $upgradeId);
        $result['state']->save();
        $response = [
            'success' => $result['success'],
            'message' => $result['message'],
            'state' => $result['state']->toArray(),
        ];
        break;

    case API_ACTION_SYNC:
        // 同步：计算挂机收益并返回最新状态
        $summary = AutoIncrement::getIdleEarningsSummary($state);
        $state = AutoIncrement::calculateIdleEarnings($state);
        $state->save();
        $response = [
            'success' => true,
            'message' => $summary['message'],
            'idleEarned' => $summary['earned'],
            'idleSeconds' => $summary['seconds'],
            'state' => $state->toArray(),
        ];
        break;

    default:
        // 默认：返回当前状态
        $response = [
            'success' => true,
            'message' => '',
            'state' => $state->toArray(),
        ];
        break;
}

echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
