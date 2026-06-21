# 赛博朋克AI彩票预测专家 Pro Max

全栈 PHP 原生项目，基于 Supabase PostgreSQL 数据库，部署于 Railway 平台。赛博朋克视觉风格 + AI 智能预测引擎。

---

## 项目结构

```
ai2026/
├── Procfile                    # Railway 启动命令
├── composer.json               # PHP 依赖声明
├── .gitignore                  # Git 忽略规则
├── index.php                   # 单入口路由
├── README.md                   # 本文档
├── sql/
│   └── supabase_postgres.sql   # 完整建表语句（7张表）
├── config/
│   ├── db_supabase.php         # Supabase PDO 连接（Railway 环境变量）
│   ├── constant.php            # AI 权重 / 彩种区间 / VIP 规则 / 主题色
│   └── session_init.php        # 会话初始化
├── model/                      # PDO CRUD 封装（7个模型）
│   ├── User.php
│   ├── LotteryData.php
│   ├── Collect.php
│   ├── PredictLog.php
│   ├── VipRecord.php
│   ├── Admin.php
│   └── SystemConfig.php
├── controller/                 # 业务控制器（10个）
│   ├── AuthCtrl.php
│   ├── IndexCtrl.php
│   ├── AiPredictCtrl.php
│   ├── DrawSimCtrl.php
│   ├── ChartCtrl.php
│   ├── CollectCtrl.php
│   ├── SettingCtrl.php
│   ├── VipCtrl.php
│   ├── AdminCtrl.php
│   └── PreviewCtrl.php
├── api/                        # JSON API（5个）
│   ├── api_user.php
│   ├── api_predict.php
│   ├── api_draw.php
│   ├── api_admin.php
│   └── api_export.php
├── view/                       # HTML 模板
│   ├── public/
│   │   ├── header.php
│   │   ├── footer.php
│   │   ├── vip_modal.php
│   │   └── preview_modal.php
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── home/
│   │   ├── dashboard.php
│   │   ├── dlt.php
│   │   ├── ssq.php
│   │   ├── ai_lab.php
│   │   ├── chart_view.php
│   │   ├── draw_sim.php
│   │   ├── collect.php
│   │   ├── predict_history.php
│   │   └── system_setting.php
│   ├── admin/
│   │   ├── admin_dash.php
│   │   ├── user_manage.php
│   │   ├── lottery_data_mgr.php
│   │   ├── audio_mgr.php
│   │   └── data_export.php
│   └── preview/
│       └── full_preview.php
└── static/                     # 静态资源
    ├── css/
    │   ├── cyber_global.css
    │   └── echarts_cyber.css
    └── js/
        ├── particle_background.js
        ├── draw_animation.js
        ├── echarts_render.js
        ├── ajax_request.js
        └── preview_control.js
```

---

## 技术栈

| 层 | 技术 |
|---|---|
| 运行时 | PHP 8.0+ (built-in server) |
| 数据库 | Supabase PostgreSQL |
| 前端 | 原生 HTML5 + CSS3 + JavaScript (ES5) |
| 图表 | ECharts 5 CDN |
| 特效 | Canvas 粒子星空 / Web Audio API 音效 / CSS3 动画 |
| 部署 | Railway |

---

## 快速开始

### 1. Supabase 配置

1. 注册 [Supabase](https://supabase.com/) 并创建项目
2. 进入 SQL Editor，执行 `sql/supabase_postgres.sql` 创建全部表
3. 获取项目连接信息：`Settings` → `Database` → `Connection string`

### 2. 本地测试

```bash
# 设置环境变量（PowerShell）
$env:SUPABASE_HOST="db.xxxxxxxxxxxx.supabase.co"
$env:SUPABASE_PORT="6543"
$env:SUPABASE_DBNAME="postgres"
$env:SUPABASE_USER="postgres"
$env:SUPABASE_PASSWORD="your-password"
$env:SESSION_SECRET="random-32-char-string"

# 启动
php -S 0.0.0.0:8080 -t .
```

浏览器访问：`http://localhost:8080`

### 3. Railway 部署

1. 将项目推送到 GitHub 仓库
2. 登录 [Railway](https://railway.app/)
3. 新建项目 → **Deploy from GitHub repo**
4. 选择 PHP 运行时（自动识别 Procfile）
5. 配置环境变量（`Variables` 页面）：

| 变量名 | 示例值 | 说明 |
|---|---|---|
| `SUPABASE_HOST` | `db.xxxxx.supabase.co` | Supabase 主机 |
| `SUPABASE_PORT` | `6543` | 端口（默认6543） |
| `SUPABASE_DBNAME` | `postgres` | 数据库名 |
| `SUPABASE_USER` | `postgres` | 用户名 |
| `SUPABASE_PASSWORD` | `your-password` | 密码 |
| `SESSION_SECRET` | `随机32位字符串` | 会话密钥 |
| `APP_ENV` | `production` | 运行环境 |
| `BACKUP_ENABLED` | `false` | 是否启用全量备份 |

6. 部署完成后，Railway 会生成域名（如 `xxx.up.railway.app`）

---

## 功能模块

### 用户端
- **AI 控制中心**：仪表盘、统计数据总览、快捷入口
- **双色球/大乐透专区**：号码分析、AI 预测、结果展示
- **AI 实验室**：多策略预测（马尔可夫链 / 遗传算法 / 蒙特卡洛 / 贝叶斯）、权重调节
- **图表可视化**：频率折线图、和值柱状图、奇偶饼图、冷热号分布
- **摇奖模拟**：7 秒滚筒动画（3秒旋转 + 4秒定格揭示）
- **收藏中心**：收藏号码、搜索、批量删除
- **预测历史**：历史记录查看、删除
- **系统设置**：主题/动画/音效切换、数据导入导出

### 管理员端
- **仪表盘**：用户/数据/预测统计、图表
- **用户管理**：用户列表、VIP 状态编辑
- **开奖数据管理**：添加/批量导入/删除
- **音效管理**：Web Audio API 合成音效试听
- **数据导出**：JSON/CSV 导出、全量备份

---

## 赛博朋克视觉特效

| 特效 | 实现 | 文件 |
|---|---|---|
| 粒子星空背景 | Canvas 绘制 + 鼠标排斥交互 | `particle_background.js` |
| HUD 边框扫描线 | CSS `::before`/`::after` 伪元素渐变动画 | `cyber_global.css` |
| 霓虹发光文字 | `text-shadow` 多层叠加 | `cyber_global.css` |
| 雷达扫描 | CSS 旋转动画 + 径向渐变 | `cyber_global.css` |
| AI 旋转球体 | CSS 3D 变换 + 多层环形旋转 | `cyber_global.css` |
| 数字翻牌动画 | CSS `rotateX` 3D 翻转 | `cyber_global.css` |
| 摇奖机滚筒 | JS 控制 3 秒数字快闪 + 4 秒逐个定格 | `draw_animation.js` |
| 鼠标吸附 | mousemove 3D 微倾斜 + 光点跟踪 | `preview_control.js` |
| ECharts 赛博主题 | 深色底 + 霓虹配色 + 发光阴影 | `echarts_render.js` |

配色方案：`#00F5FF`(青) / `#6E00FF`(紫) / `#00FF9D`(绿) / `#FF4D6D`(红) / `#0B1020`(深空黑底)

---

## 安全说明

- 前端禁止直连 Supabase，全部走 PHP 后端 API
- 所有数据库操作使用 PDO 参数化查询，防止 SQL 注入
- 密码使用 `password_hash()` (bcrypt) 加密存储
- 会话密钥通过 Railway 环境变量注入
- 敏感配置文件已加入 `.gitignore`
- 文件操作遵循最小权限原则

---

## 环境变量完整列表

| 变量名 | 必填 | 默认值 | 说明 |
|---|---|---|---|
| `SUPABASE_HOST` | 是 | — | Supabase 数据库主机 |
| `SUPABASE_PORT` | 是 | 6543 | 数据库端口 |
| `SUPABASE_DBNAME` | 是 | postgres | 数据库名称 |
| `SUPABASE_USER` | 是 | postgres | 数据库用户 |
| `SUPABASE_PASSWORD` | 是 | — | 数据库密码 |
| `SESSION_SECRET` | 是 | — | PHP 会话加密密钥 |
| `APP_ENV` | 否 | production | 运行环境 |
| `BACKUP_ENABLED` | 否 | false | 全量备份开关 |

---

## 许可证

MIT - 仅供学习研究使用，请勿用于非法用途。
