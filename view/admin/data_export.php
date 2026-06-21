<?php
if (!isAdmin()) { header('Location: /index.php?action=dashboard'); exit; }
?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="admin-page">
    <h1 class="page-title neon-text-red">&#128736; 数据导出</h1>

    <div class="admin-nav">
        <a href="/index.php?action=admin" class="admin-nav-item">仪表盘</a>
        <a href="/index.php?action=admin_user_manage" class="admin-nav-item">用户管理</a>
        <a href="/index.php?action=admin_lottery_data_mgr" class="admin-nav-item">开奖数据</a>
        <a href="/index.php?action=admin_audio_mgr" class="admin-nav-item">音效管理</a>
        <a href="/index.php?action=admin_data_export" class="admin-nav-item active">数据导出</a>
    </div>

    <div class="cyber-card">
        <h2>导出开奖数据</h2>
        <div class="admin-controls">
            <select id="exportLotteryType" class="cyber-select">
                <option value="ssq">双色球</option>
                <option value="dlt">大乐透</option>
            </select>
            <button class="cyber-btn primary-btn" onclick="exportLotteryData()">&#128229; 导出JSON</button>
            <button class="cyber-btn primary-btn" onclick="exportLotteryCSV()">&#128229; 导出CSV</button>
        </div>
    </div>

    <div class="cyber-card">
        <h2>VIP记录导出</h2>
        <button class="cyber-btn primary-btn" onclick="exportVipRecords()">&#128229; 导出VIP记录JSON</button>
    </div>

    <div class="cyber-card">
        <h2>全量备份</h2>
        <p class="admin-hint">导出数据库全部表结构+数据备份</p>
        <button class="cyber-btn primary-btn" onclick="exportFullBackup()">&#128229; 全量备份JSON</button>
    </div>
</div>

<script>
(function() {
    window.exportLotteryData = function() {
        var type = document.getElementById('exportLotteryType').value;
        window.open('/api/api_export.php?action=lottery_data&lottery_type=' + type);
    };

    window.exportLotteryCSV = function() {
        var type = document.getElementById('exportLotteryType').value;
        Ajax.get('/api/api_export.php?action=lottery_data&lottery_type=' + type, function(res) {
            if (res.code === 0) {
                var csv = 'period,draw_date,red_balls,blue_balls,pool_amount\n';
                res.data.forEach(function(row) {
                    csv += row.period + ',' + row.draw_date + ',"' + JSON.stringify(row.red_balls) + '","' + JSON.stringify(row.blue_balls) + '",' + row.pool_amount + '\n';
                });
                var blob = new Blob(['\uFEFF' + csv], {type: 'text/csv;charset=utf-8'});
                var url = URL.createObjectURL(blob);
                var a = document.createElement('a');
                a.href = url;
                a.download = 'lottery_' + type + '_' + new Date().toISOString().slice(0,10) + '.csv';
                a.click();
                URL.revokeObjectURL(url);
            }
        });
    };

    window.exportVipRecords = function() {
        Ajax.get('/api/api_admin.php?action=vip_records', function(res) {
            if (res.code === 0) {
                var blob = new Blob([JSON.stringify(res.data, null, 2)], {type: 'application/json'});
                var url = URL.createObjectURL(blob);
                var a = document.createElement('a');
                a.href = url;
                a.download = 'vip_records_' + new Date().toISOString().slice(0,10) + '.json';
                a.click();
                URL.revokeObjectURL(url);
            }
        });
    };

    window.exportFullBackup = function() {
        alert('全量备份功能需配置Supabase pg_dump导出，请在Railway环境变量中配置BACKUP_ENABLED=true后使用。');
    };
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
