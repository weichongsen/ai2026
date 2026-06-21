<?php
/**
 * 【文件名：view/public/header.php】
 * 导航栏、免责声明、粒子背景容器
 */
if (!isset($title)) $title = 'AI彩票模拟预测系统';
$disclaimer = $disclaimer ?? '本系统仅用于历史开奖数据统计分析、数据可视化、模拟摇奖娱乐，不宣传、不暗示、不保证能够精准预测未来彩票开奖结果，仅作技术研究演示。';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link rel="stylesheet" href="/static/css/cyber_global.css">
    <link rel="stylesheet" href="/static/css/echarts_cyber.css">
    <script src="https://cdn.jsdelivr.net/npm/echarts@5.5.0/dist/echarts.min.js"></script>
</head>
<body>
<!-- 粒子星空背景 -->
<canvas id="particleCanvas"></canvas>

<!-- 全局免责声明 -->
<div class="cyber-disclaimer-bar">
    <span class="disclaimer-icon">&#9888;</span>
    <span class="disclaimer-text"><?php echo htmlspecialchars($disclaimer); ?></span>
</div>

<!-- 导航栏 -->
<nav class="cyber-nav">
    <div class="nav-brand">
        <span class="brand-icon">&#9763;</span>
        <span class="brand-text">AI预测专家 Pro Max</span>
    </div>
    <div class="nav-links">
        <a href="/index.php?action=dashboard" class="nav-link" data-page="dashboard">
            <span class="nav-icon">&#9733;</span> AI控制中心
        </a>
        <a href="/index.php?action=dlt" class="nav-link" data-page="dlt">
            <span class="nav-icon">&#9918;</span> 大乐透
        </a>
        <a href="/index.php?action=ssq" class="nav-link" data-page="ssq">
            <span class="nav-icon">&#9679;</span> 双色球
        </a>
        <a href="/index.php?action=ai_lab" class="nav-link" data-page="ai_lab">
            <span class="nav-icon">&#9881;</span> AI实验室
        </a>
        <a href="/index.php?action=chart_view" class="nav-link" data-page="chart_view">
            <span class="nav-icon">&#9776;</span> 图表中心
        </a>
        <a href="/index.php?action=draw_sim" class="nav-link" data-page="draw_sim">
            <span class="nav-icon">&#127922;</span> 摇奖模拟
        </a>
        <a href="/index.php?action=collect" class="nav-link" data-page="collect">
            <span class="nav-icon">&#9734;</span> 收藏
        </a>
        <a href="/index.php?action=predict_history" class="nav-link" data-page="predict_history">
            <span class="nav-icon">&#128200;</span> 预测历史
        </a>
        <a href="/index.php?action=system_setting" class="nav-link" data-page="system_setting">
            <span class="nav-icon">&#9878;</span> 设置
        </a>
        <button class="nav-link preview-btn" id="btnPreview" title="页面预览">
            <span class="nav-icon">&#128065;</span> 预览
        </button>
        <?php if (isLoggedIn()): ?>
            <?php $isVip = $_SESSION['is_vip'] ?? false; ?>
            <span class="nav-vip-badge <?php echo $isVip ? 'vip-active' : 'vip-inactive'; ?>" id="vipBadge" title="<?php echo $isVip ? 'VIP会员' : '点击开通VIP'; ?>">
                <?php echo $isVip ? '&#9813; VIP' : '&#128274; VIP'; ?>
            </span>
            <span class="nav-user"><?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?></span>
            <?php if (isAdmin()): ?>
                <a href="/index.php?action=admin" class="nav-link admin-link" data-page="admin">
                    <span class="nav-icon">&#128736;</span> 管理
                </a>
            <?php endif; ?>
            <a href="/index.php?action=logout" class="nav-link">退出</a>
        <?php else: ?>
            <a href="/index.php?action=login" class="nav-link">登录</a>
        <?php endif; ?>
    </div>
</nav>

<!-- 主内容区 -->
<main id="mainContent" class="cyber-main">
<?php require_once __DIR__ . '/vip_modal.php'; ?>
<?php require_once __DIR__ . '/preview_modal.php'; ?>
