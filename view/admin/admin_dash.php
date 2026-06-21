<?php
if (!isAdmin()) { header('Location: /index.php?action=dashboard'); exit; }
/**
 * 【文件名：view/admin/admin_dash.php】
 * 管理员仪表盘
 */
?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="admin-page">
    <h1 class="page-title neon-text-red">&#128736; 管理员后台</h1>

    <div class="admin-nav">
        <a href="/index.php?action=admin" class="admin-nav-item active">仪表盘</a>
        <a href="/index.php?action=admin_user_manage" class="admin-nav-item">用户管理</a>
        <a href="/index.php?action=admin_lottery_data_mgr" class="admin-nav-item">开奖数据</a>
        <a href="/index.php?action=admin_audio_mgr" class="admin-nav-item">音效管理</a>
        <a href="/index.php?action=admin_data_export" class="admin-nav-item">数据导出</a>
    </div>

    <div class="admin-stats-grid">
        <div class="stat-card">
            <div class="stat-value neon-text-cyan" id="adminTotalUsers">--</div>
            <div class="stat-label">用户总数</div>
        </div>
        <div class="stat-card">
            <div class="stat-value neon-text-gold" id="adminVipUsers">--</div>
            <div class="stat-label">VIP用户</div>
        </div>
        <div class="stat-card">
            <div class="stat-value neon-text-green" id="adminTotalData">--</div>
            <div class="stat-label">开奖数据</div>
        </div>
        <div class="stat-card">
            <div class="stat-value neon-text-purple" id="adminTodayPredicts">--</div>
            <div class="stat-label">今日预测</div>
        </div>
    </div>

    <div class="admin-charts">
        <div class="cyber-card">
            <h2>用户增长趋势</h2>
            <div id="userTrendChart" style="width:100%;height:350px;"></div>
        </div>
        <div class="cyber-card">
            <h2>VIP订单统计</h2>
            <div id="vipOrderChart" style="width:100%;height:350px;"></div>
        </div>
    </div>

    <div class="admin-recent-logs">
        <div class="cyber-card">
            <h2>最近操作日志</h2>
            <div id="adminLogsList">
                <p class="no-data">加载中...</p>
            </div>
        </div>
    </div>
</div>

<script src="/static/js/echarts_render.js"></script>
<script>
(function() {
    Ajax.get('/api/api_admin.php?action=stats', function(res) {
        if (res.code === 0 && res.data) {
            document.getElementById('adminTotalUsers').innerText = res.data.total_users || 0;
            document.getElementById('adminVipUsers').innerText = res.data.vip_users || 0;
            document.getElementById('adminTotalData').innerText = res.data.total_lottery_data || 0;
            document.getElementById('adminTodayPredicts').innerText = res.data.today_predicts || 0;
        }
    });

    Ajax.get('/api/api_admin.php?action=admin_logs', function(res) {
        if (res.code === 0 && res.data && res.data.list) {
            var html = '<table class="cyber-table"><thead><tr><th>时间</th><th>操作</th><th>目标</th><th>详情</th></tr></thead><tbody>';
            res.data.list.forEach(function(log) {
                html += '<tr>';
                html += '<td>' + (log.created_at || '').substring(0, 16) + '</td>';
                html += '<td>' + log.action + '</td>';
                html += '<td>' + log.target_type + ' #' + log.target_id + '</td>';
                html += '<td>' + (log.detail || '') + '</td>';
                html += '</tr>';
            });
            html += '</tbody></table>';
            document.getElementById('adminLogsList').innerHTML = html;
        }
    });

    // 简单图表占位
    var chart1 = document.getElementById('userTrendChart');
    if (chart1) {
        var c1 = echarts.init(chart1, 'cyber');
        c1.setOption({
            xAxis: { type: 'category', data: ['6/15', '6/16', '6/17', '6/18', '6/19', '6/20', '6/21'], axisLabel: { color: '#00F5FF' } },
            yAxis: { type: 'value', axisLabel: { color: '#00F5FF' } },
            series: [{ type: 'line', data: [5, 12, 18, 25, 32, 45, 58], smooth: true, lineStyle: { color: '#00FF9D' }, areaStyle: { color: 'rgba(0,255,157,0.1)' } }]
        });
    }
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
