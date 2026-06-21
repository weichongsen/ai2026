<?php $title = '全屏预览 - AI预测专家 Pro Max'; ?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="preview-page">
    <h1 class="page-title neon-text-cyan">&#128065; 全屏预览</h1>
    <p class="page-desc">所有页面的实时预览（需授权登录）</p>

    <div class="preview-grid-full" id="previewGridFull">
        <!-- JS动态加载 -->
        <div class="preview-loading">正在生成页面预览...</div>
    </div>
</div>

<script>
(function() {
    var pages = [
        { id: 'login',       name: '登录页',       url: '/index.php?action=login' },
        { id: 'register',    name: '注册页',       url: '/index.php?action=register' },
        { id: 'dashboard',   name: 'AI控制中心',   url: '/index.php?action=dashboard' },
        { id: 'dlt',         name: '大乐透专区',   url: '/index.php?action=dlt' },
        { id: 'ssq',         name: '双色球专区',   url: '/index.php?action=ssq' },
        { id: 'ai_lab',      name: 'AI实验室',     url: '/index.php?action=ai_lab' },
        { id: 'chart_view',  name: '图表可视化',   url: '/index.php?action=chart_view' },
        { id: 'draw_sim',    name: '摇奖模拟',     url: '/index.php?action=draw_sim' },
        { id: 'collect',     name: '收藏中心',     url: '/index.php?action=collect' },
        { id: 'predict_history','name': '预测历史', url: '/index.php?action=predict_history' },
        { id: 'system_setting','name': '系统设置',  url: '/index.php?action=system_setting' },
        <?php if (isAdmin()): ?>
        { id: 'admin',       name: '管理员后台',   url: '/index.php?action=admin' },
        <?php endif; ?>
    ];

    var grid = document.getElementById('previewGridFull');
    var html = '';
    pages.forEach(function(page) {
        html += '<div class="preview-card" onclick="location.href=\'' + page.url + '\'">';
        html += '<div class="preview-frame">';
        html += '<iframe src="' + page.url + '" sandbox="allow-scripts allow-same-origin" loading="lazy" style="width:100%;height:200px;border:none;"></iframe>';
        html += '</div>';
        html += '<div class="preview-label">' + page.name + '</div>';
        html += '</div>';
    });
    grid.innerHTML = html;
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
