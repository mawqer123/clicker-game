<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🍪 饼干点击器 - 挂机小游戏</title>
    <style>
        /* === 全局样式 === */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(145deg, #2d1810 0%, #4a2c1a 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .game-container {
            max-width: 800px;
            width: 100%;
            background: linear-gradient(180deg, #f5e6d3 0%, #e8d5c0 100%);
            border-radius: 48px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5), inset 0 2px 4px rgba(255,255,255,0.3);
            position: relative;
            overflow: hidden;
        }
        .game-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 20%, rgba(255,200,150,0.1) 0%, transparent 60%);
            pointer-events: none;
        }

        /* === 头部 === */
        .header {
            text-align: center;
            margin-bottom: 24px;
            position: relative;
            z-index: 1;
        }
        .header h1 {
            font-size: 28px;
            color: #3e2723;
            text-shadow: 0 2px 4px rgba(255,255,255,0.3);
            letter-spacing: 2px;
        }
        .header h1 span {
            display: inline-block;
            animation: bounceCookie 2s infinite;
        }
        @keyframes bounceCookie {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(10deg); }
        }

        /* === 饼干计数器 === */
        .cookie-counter {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #5d4037, #3e2723);
            border-radius: 32px;
            margin-bottom: 20px;
            box-shadow: inset 0 2px 8px rgba(0,0,0,0.3), 0 4px 12px rgba(0,0,0,0.2);
            position: relative;
            z-index: 1;
        }
        .cookie-counter .count {
            font-size: 64px;
            font-weight: 800;
            color: #ffd54f;
            text-shadow: 0 0 20px rgba(255,213,79,0.3);
            line-height: 1;
            transition: transform 0.1s;
        }
        .cookie-counter .count.bump {
            animation: bump 0.15s ease-out;
        }
        @keyframes bump {
            0% { transform: scale(1); }
            50% { transform: scale(1.15); }
            100% { transform: scale(1); }
        }
        .cookie-counter .label {
            font-size: 18px;
            color: #d7ccc8;
            margin-top: 4px;
        }
        .cookie-counter .per-second {
            font-size: 14px;
            color: #a1887f;
            margin-top: 2px;
        }
        .cookie-counter .per-second strong {
            color: #ffcc80;
        }

        /* === 点击饼干按钮 === */
        .click-area {
            text-align: center;
            margin-bottom: 24px;
            position: relative;
            z-index: 1;
        }
        .cookie-btn {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            border: none;
            background: radial-gradient(circle at 35% 35%, #ffb74d, #f57c00);
            cursor: pointer;
            box-shadow: 0 8px 24px rgba(245,124,0,0.4), inset 0 -4px 8px rgba(0,0,0,0.2), inset 0 4px 8px rgba(255,255,255,0.3);
            font-size: 80px;
            transition: all 0.1s;
            position: relative;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        .cookie-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 32px rgba(245,124,0,0.5), inset 0 -4px 8px rgba(0,0,0,0.2), inset 0 4px 8px rgba(255,255,255,0.3);
        }
        .cookie-btn:active {
            transform: scale(0.95);
            box-shadow: 0 4px 12px rgba(245,124,0,0.3), inset 0 -2px 4px rgba(0,0,0,0.2);
        }
        .cookie-btn .click-power {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 16px;
            color: #fff;
            background: rgba(0,0,0,0.3);
            padding: 4px 16px;
            border-radius: 20px;
            backdrop-filter: blur(4px);
            white-space: nowrap;
        }

        /* 点击特效浮字 */
        .click-float {
            position: fixed;
            pointer-events: none;
            font-size: 28px;
            font-weight: 800;
            color: #ff6f00;
            text-shadow: 0 2px 8px rgba(255,111,0,0.4);
            animation: floatUp 1s ease-out forwards;
            z-index: 1000;
        }
        @keyframes floatUp {
            0% { opacity: 1; transform: translateY(0) scale(1); }
            100% { opacity: 0; transform: translateY(-120px) scale(1.5); }
        }

        /* === 面板布局 === */
        .panels {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            position: relative;
            z-index: 1;
        }
        @media (max-width: 600px) {
            .panels { grid-template-columns: 1fr; }
            .cookie-counter .count { font-size: 48px; }
            .cookie-btn { width: 160px; height: 160px; font-size: 64px; }
        }

        .panel {
            background: rgba(255,255,255,0.6);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            border: 1px solid rgba(255,255,255,0.4);
        }
        .panel h3 {
            font-size: 16px;
            color: #5d4037;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* === 升级商店 === */
        .upgrade-item {
            background: rgba(255,255,255,0.5);
            border-radius: 16px;
            padding: 12px 16px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s;
            border: 1px solid transparent;
        }
        .upgrade-item:hover {
            border-color: #d7ccc8;
            background: rgba(255,255,255,0.7);
        }
        .upgrade-item .info {
            flex: 1;
        }
        .upgrade-item .info .name {
            font-weight: 600;
            color: #3e2723;
            font-size: 14px;
        }
        .upgrade-item .info .detail {
            font-size: 12px;
            color: #8d6e63;
            margin-top: 2px;
        }
        .upgrade-item .info .level {
            font-size: 11px;
            color: #a1887f;
            margin-top: 2px;
        }
        .upgrade-btn {
            padding: 8px 20px;
            border: none;
            border-radius: 30px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
            min-width: 80px;
        }
        .upgrade-btn.click-upgrade {
            background: linear-gradient(135deg, #ff8a65, #d84315);
            color: #fff;
            box-shadow: 0 2px 8px rgba(216,67,21,0.3);
        }
        .upgrade-btn.click-upgrade:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(216,67,21,0.4);
        }
        .upgrade-btn.auto-upgrade {
            background: linear-gradient(135deg, #4fc3f7, #0288d1);
            color: #fff;
            box-shadow: 0 2px 8px rgba(2,136,209,0.3);
        }
        .upgrade-btn.auto-upgrade:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(2,136,209,0.4);
        }
        .upgrade-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
        }

        /* === 状态信息 === */
        .status-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .stat-card {
            background: rgba(255,255,255,0.5);
            border-radius: 14px;
            padding: 12px;
            text-align: center;
        }
        .stat-card .stat-value {
            font-size: 22px;
            font-weight: 700;
            color: #3e2723;
        }
        .stat-card .stat-label {
            font-size: 12px;
            color: #8d6e63;
            margin-top: 2px;
        }

        /* === 消息通知 === */
        .message-area {
            margin-top: 16px;
            padding: 12px 16px;
            background: rgba(255,255,255,0.5);
            border-radius: 16px;
            font-size: 14px;
            color: #5d4037;
            text-align: center;
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            position: relative;
            z-index: 1;
        }
        .message-area.success {
            background: rgba(76,175,80,0.15);
            color: #2e7d32;
        }
        .message-area.error {
            background: rgba(244,67,54,0.15);
            color: #c62828;
        }
        .message-area.idle {
            background: rgba(255,193,7,0.15);
            color: #f57f17;
        }

        /* === 离线收益弹窗 === */
        .idle-modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s;
        }
        .idle-modal-overlay.show {
            display: flex;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .idle-modal {
            background: linear-gradient(180deg, #f5e6d3, #e8d5c0);
            border-radius: 32px;
            padding: 40px;
            max-width: 400px;
            width: 90%;
            text-align: center;
            box-shadow: 0 24px 80px rgba(0,0,0,0.4);
            animation: slideUp 0.4s ease-out;
        }
        @keyframes slideUp {
            from { transform: translateY(40px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .idle-modal .emoji {
            font-size: 64px;
            margin-bottom: 12px;
        }
        .idle-modal h2 {
            color: #3e2723;
            font-size: 24px;
            margin-bottom: 8px;
        }
        .idle-modal .earned {
            font-size: 48px;
            font-weight: 800;
            color: #ff6f00;
            margin: 8px 0;
        }
        .idle-modal .sub {
            color: #8d6e63;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .idle-modal .claim-btn {
            padding: 12px 48px;
            border: none;
            border-radius: 30px;
            background: linear-gradient(135deg, #ff8a65, #d84315);
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(216,67,21,0.3);
            transition: all 0.2s;
        }
        .idle-modal .claim-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 24px rgba(216,67,21,0.4);
        }
    </style>
</head>
<body>

<div class="game-container">
    <div class="header">
        <h1><span>🍪</span> 饼干点击器</h1>
    </div>

    <!-- 饼干计数器 -->
    <div class="cookie-counter">
        <div class="count" id="cookieCount">0</div>
        <div class="label">🍪 饼干</div>
        <div class="per-second">每秒 <strong id="autoDisplay">0.5</strong> 个饼干</div>
    </div>

    <!-- 点击区域 -->
    <div class="click-area">
        <button class="cookie-btn" id="cookieBtn" title="点击我！">
            🍪
            <span class="click-power">+<span id="clickPowerDisplay">1</span></span>
        </button>
    </div>

    <!-- 面板 -->
    <div class="panels">
        <!-- 升级商店 -->
        <div class="panel">
            <h3>🛒 升级商店</h3>
            <div class="upgrade-item">
                <div class="info">
                    <div class="name">👆 点击升级</div>
                    <div class="detail">每次点击 <strong>+1</strong> 饼干</div>
                    <div class="level">等级 <span id="clickLevel">0</span></div>
                </div>
                <button class="upgrade-btn click-upgrade" id="buyClickUpgrade" data-upgrade="click">
                    <span id="clickCost">10</span> 🍪
                </button>
            </div>
            <div class="upgrade-item">
                <div class="info">
                    <div class="name">⏰ 自动收益</div>
                    <div class="detail">每秒 <strong>+0.5</strong> 饼干</div>
                    <div class="level">等级 <span id="autoLevel">0</span></div>
                </div>
                <button class="upgrade-btn auto-upgrade" id="buyAutoUpgrade" data-upgrade="auto">
                    <span id="autoCost">50</span> 🍪
                </button>
            </div>
        </div>

        <!-- 状态面板 -->
        <div class="panel">
            <h3>📊 游戏状态</h3>
            <div class="status-grid">
                <div class="stat-card">
                    <div class="stat-value" id="statClickPower">1</div>
                    <div class="stat-label">点击收益</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="statAutoPower">0.5</div>
                    <div class="stat-label">自动收益/秒</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="statTotalClicks">0</div>
                    <div class="stat-label">总点击</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="statLevels">0</div>
                    <div class="stat-label">总升级等级</div>
                </div>
            </div>
        </div>
    </div>

    <!-- 消息 -->
    <div class="message-area" id="messageArea">💡 点击饼干开始收集吧！</div>
</div>

<!-- 离线收益弹窗 -->
<div class="idle-modal-overlay" id="idleModal">
    <div class="idle-modal">
        <div class="emoji">🎉</div>
        <h2>欢迎回来！</h2>
        <div class="earned" id="idleEarned">+0</div>
        <div class="sub" id="idleMessage">你离线期间赚取了饼干！</div>
        <button class="claim-btn" id="claimBtn">领取！</button>
    </div>
</div>

<script>
// ============================================================
// 饼干点击器 - 前端交互脚本
// ============================================================

// DOM 引用
const cookieCountEl = document.getElementById('cookieCount');
const cookieBtn = document.getElementById('cookieBtn');
const clickPowerDisplay = document.getElementById('clickPowerDisplay');
const autoDisplay = document.getElementById('autoDisplay');
const clickLevel = document.getElementById('clickLevel');
const autoLevel = document.getElementById('autoLevel');
const clickCost = document.getElementById('clickCost');
const autoCost = document.getElementById('autoCost');
const buyClickBtn = document.getElementById('buyClickUpgrade');
const buyAutoBtn = document.getElementById('buyAutoUpgrade');
const messageArea = document.getElementById('messageArea');
const statClickPower = document.getElementById('statClickPower');
const statAutoPower = document.getElementById('statAutoPower');
const statTotalClicks = document.getElementById('statTotalClicks');
const statLevels = document.getElementById('statLevels');
const idleModal = document.getElementById('idleModal');
const idleEarned = document.getElementById('idleEarned');
const idleMessage = document.getElementById('idleMessage');
const claimBtn = document.getElementById('claimBtn');

// 统计（仅前端显示）
let totalClicks = 0;

// ============================================================
// 工具函数
// ============================================================

function formatCookies(n) {
    if (n >= 1e9) return (n / 1e9).toFixed(2) + ' B';
    if (n >= 1e6) return (n / 1e6).toFixed(2) + ' M';
    if (n >= 1e3) return (n / 1e3).toFixed(1) + ' K';
    return n.toFixed(1);
}

function showMessage(msg, type) {
    messageArea.textContent = msg;
    messageArea.className = 'message-area' + (type ? ' ' + type : '');
    // 3秒后重置
    clearTimeout(messageArea._timer);
    messageArea._timer = setTimeout(() => {
        if (messageArea.className === 'message-area ' + type) {
            messageArea.className = 'message-area';
            messageArea.textContent = '💡 点击饼干继续收集吧！';
        }
    }, 3000);
}

// ============================================================
// 更新 UI
// ============================================================

function updateUI(state) {
    // 饼干数量
    const oldCount = cookieCountEl.textContent;
    const newCount = formatCookies(state.cookies);
    cookieCountEl.textContent = newCount;
    if (newCount !== oldCount) {
        cookieCountEl.classList.remove('bump');
        void cookieCountEl.offsetWidth; // 重绘
        cookieCountEl.classList.add('bump');
    }

    // 点击收益
    clickPowerDisplay.textContent = state.clickPower;
    statClickPower.textContent = state.clickPower;

    // 自动收益
    autoDisplay.textContent = state.autoPower;
    statAutoPower.textContent = state.autoPower;

    // 等级
    clickLevel.textContent = state.upgradeClickLevel;
    autoLevel.textContent = state.upgradeAutoLevel;

    // 价格
    clickCost.textContent = formatCookies(state.clickUpgradeCost);
    autoCost.textContent = formatCookies(state.autoUpgradeCost);

    // 状态面板
    statTotalClicks.textContent = totalClicks;
    statLevels.textContent = state.upgradeClickLevel + state.upgradeAutoLevel;

    // 按钮启用/禁用
    buyClickBtn.disabled = (state.cookies < state.clickUpgradeCost);
    buyAutoBtn.disabled = (state.cookies < state.autoUpgradeCost);
}

// ============================================================
// API 通信
// ============================================================

async function apiRequest(action, upgradeId) {
    const params = new URLSearchParams();
    params.append('action', action);
    if (upgradeId) {
        params.append('upgrade_id', upgradeId);
    }

    try {
        const response = await fetch('api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: params.toString(),
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const data = await response.json();
        return data;
    } catch (err) {
        console.error('API 请求失败:', err);
        showMessage('⚠️ 网络错误，请重试', 'error');
        return null;
    }
}

// ============================================================
// 点击操作
// ============================================================

async function handleClick() {
    const data = await apiRequest('click');
    if (!data || !data.success) return;

    totalClicks++;

    // 浮字动画
    const rect = cookieBtn.getBoundingClientRect();
    const floatEl = document.createElement('div');
    floatEl.className = 'click-float';
    floatEl.textContent = '+' + formatCookies(data.state.clickPower);
    floatEl.style.left = (rect.left + rect.width / 2 - 40 + (Math.random() - 0.5) * 100) + 'px';
    floatEl.style.top = (rect.top - 20) + 'px';
    document.body.appendChild(floatEl);
    setTimeout(() => floatEl.remove(), 1000);

    updateUI(data.state);
}

// ============================================================
// 升级操作
// ============================================================

async function handleUpgrade(upgradeId) {
    const data = await apiRequest('buy_upgrade', upgradeId);
    if (!data) return;

    if (data.success) {
        showMessage(data.message, 'success');
    } else {
        showMessage(data.message, 'error');
    }

    updateUI(data.state);
}

// ============================================================
// 同步挂机收益
// ============================================================

async function syncState() {
    const data = await apiRequest('sync');
    if (!data || !data.success) return;

    // 如果有离线收益，显示弹窗
    if (data.idleEarned > 0) {
        idleEarned.textContent = '+' + formatCookies(data.idleEarned);
        idleMessage.textContent = data.message || '你离线期间赚取了饼干！';
        idleModal.classList.add('show');
    }

    updateUI(data.state);
}

// ============================================================
// 事件绑定
// ============================================================

cookieBtn.addEventListener('click', handleClick);

buyClickBtn.addEventListener('click', () => handleUpgrade('click'));
buyAutoBtn.addEventListener('click', () => handleUpgrade('auto'));

// 键盘快捷键：空格键点击
document.addEventListener('keydown', (e) => {
    if (e.target.tagName === 'BUTTON' || e.target.tagName === 'INPUT') return;
    if (e.key === ' ' || e.key === 'Space') {
        e.preventDefault();
        handleClick();
    }
});

// 离线收益弹窗关闭
claimBtn.addEventListener('click', () => {
    idleModal.classList.remove('show');
    showMessage('🍪 离线收益已领取！', 'idle');
});

// ============================================================
// 定时同步（每5秒同步一次挂机收益）
// ============================================================

function startAutoSync() {
    setInterval(syncState, 5000);
}

// ============================================================
// 初始化：首次加载同步状态
// ============================================================

async function init() {
    const data = await apiRequest('sync');
    if (data && data.success) {
        // 初始同步已经计算了离线收益
        if (data.idleEarned > 0) {
            idleEarned.textContent = '+' + formatCookies(data.idleEarned);
            idleMessage.textContent = data.message || '欢迎回来！你离线期间赚取了饼干！';
            idleModal.classList.add('show');
        }
        updateUI(data.state);
    } else {
        // 如果同步失败，尝试直接获取状态
        const fallback = await apiRequest('');
        if (fallback) {
            updateUI(fallback.state);
        }
    }
    startAutoSync();
}

// 启动游戏
init();
</script>

</body>
</html>
