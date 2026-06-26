# Cookie Clicker / 饼干点击器

一个简单的饼干点击器小游戏，纯 PHP 后端 + 前端交互。

A simple cookie clicker game with PHP backend and interactive frontend.

## 功能 Features

- 🍪 点击饼干赚金币 / Click cookies to earn coins
- ⬆️ 升级点击收益 / Upgrade click power
- 🤖 自动收益（每秒自动赚饼干） / Auto-earn cookies per second
- 💾 数据持久化（JSON 文件存储） / Persistent save via JSON file
- 📱 移动端适配 / Mobile responsive

## 部署 Deployment

1. 复制配置
```bash
cp config.example.php config.php
```

2. 设置数据目录权限
```bash
chmod -R 777 data/
```

3. 将 `game/` 目录放到任意 PHP 7.4+ 服务器的 webroot 下即可运行。

Place the `game/` directory under any PHP 7.4+ web server, create `config.php`, and set proper permissions on `data/`.

## 项目结构 Structure

```
game/
├── index.php            # 前端页面 Frontend
├── api.php              # 游戏 API Game API
├── config.php           # 配置 （需自行创建）
├── config.example.php   # 配置模板
├── GameLogic.php        # 游戏逻辑
├── GameState.php        # 游戏状态管理
├── AutoIncrement.php    # 自增 ID 生成器
├── data/                # 数据存储（自动创建）
└── .backup/             # 备份（可忽略）
```

## 开源协议 License

GNU General Public License v3.0
