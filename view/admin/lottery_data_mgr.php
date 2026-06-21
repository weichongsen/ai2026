<?php
if (!isAdmin()) { header('Location: /index.php?action=dashboard'); exit; }
?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="admin-page">
    <h1 class="page-title neon-text-red">&#128736; 开奖数据管理</h1>

    <div class="admin-nav">
        <a href="/index.php?action=admin" class="admin-nav-item">仪表盘</a>
        <a href="/index.php?action=admin_user_manage" class="admin-nav-item">用户管理</a>
        <a href="/index.php?action=admin_lottery_data_mgr" class="admin-nav-item active">开奖数据</a>
        <a href="/index.php?action=admin_audio_mgr" class="admin-nav-item">音效管理</a>
        <a href="/index.php?action=admin_data_export" class="admin-nav-item">数据导出</a>
    </div>

    <div class="cyber-card">
        <h2>添加开奖数据</h2>
        <form id="addLotteryForm" class="admin-form">
            <div class="form-row">
                <div class="form-group">
                    <label>彩种</label>
                    <select name="lottery_type" class="cyber-select">
                        <option value="ssq">双色球</option>
                        <option value="dlt">大乐透</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>期号</label>
                    <input type="text" name="period" class="cyber-input" placeholder="如: 2026070" required>
                </div>
                <div class="form-group">
                    <label>开奖日期</label>
                    <input type="text" name="draw_date" class="cyber-input" placeholder="2026-06-21" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>前区号码 JSON</label>
                    <input type="text" name="red_balls" class="cyber-input" placeholder='[1,5,12,20,25,33]' required>
                </div>
                <div class="form-group">
                    <label>后区号码 JSON</label>
                    <input type="text" name="blue_balls" class="cyber-input" placeholder='[8]'>
                </div>
                <div class="form-group">
                    <label>奖池(元)</label>
                    <input type="number" name="pool_amount" class="cyber-input" placeholder="980000000" step="1">
                </div>
            </div>
            <button type="submit" class="cyber-btn primary-btn">添加</button>
        </form>
    </div>

    <div class="cyber-card">
        <h2>批量导入</h2>
        <textarea id="bulkImportText" class="cyber-textarea" rows="8" placeholder='[{"lottery_type":"ssq","period":"2026070","draw_date":"2026-06-21","red_balls":[1,5,12,20,25,33],"blue_balls":[8],"pool_amount":980000000}]'></textarea>
        <button class="cyber-btn primary-btn" onclick="bulkImport()">批量导入</button>
    </div>

    <div class="cyber-card">
        <h2>数据列表</h2>
        <div class="admin-controls">
            <select id="adminLotteryType" class="cyber-select">
                <option value="ssq">双色球</option>
                <option value="dlt">大乐透</option>
            </select>
            <button class="cyber-btn small-btn" onclick="loadLotteryData()">&#8635; 刷新</button>
        </div>
        <div class="data-table-wrapper">
            <table class="cyber-table" id="lotteryDataTable">
                <thead>
                    <tr><th>ID</th><th>彩种</th><th>期号</th><th>日期</th><th>号码</th><th>操作</th></tr>
                </thead>
                <tbody><tr><td colspan="6" class="table-loading">加载中...</td></tr></tbody>
            </table>
        </div>
        <div class="pagination" id="lotteryPagination"></div>
    </div>
</div>

<script>
(function() {
    document.getElementById('addLotteryForm').addEventListener('submit', function(e) {
        e.preventDefault();
        var fd = new FormData(this);
        var data = {};
        fd.forEach(function(v, k) { data[k] = v; });
        Ajax.post('/api/api_admin.php?action=add_lottery_data', data, function(res) {
            if (res.code === 0) {
                alert('添加成功');
                loadLotteryData();
            } else {
                alert(res.message || '添加失败');
            }
        });
    });

    window.bulkImport = function() {
        var text = document.getElementById('bulkImportText').value;
        if (!text) { alert('请输入数据'); return; }
        Ajax.post('/api/api_admin.php?action=bulk_import', {records: text}, function(res) {
            if (res.code === 0) {
                alert(res.message);
                loadLotteryData();
            } else {
                alert(res.message);
            }
        });
    };

    var currentPage = 1;
    window.loadLotteryData = function(page) {
        page = page || 1;
        currentPage = page;
        var type = document.getElementById('adminLotteryType').value;
        Ajax.get('/api/api_admin.php?action=lottery_list&lottery_type=' + type + '&page=' + page, function(res) {
            if (res.code === 0) {
                var tbody = document.getElementById('lotteryDataTable').querySelector('tbody');
                var html = '';
                res.data.list.forEach(function(row) {
                    html += '<tr>';
                    html += '<td>' + row.id + '</td>';
                    html += '<td>' + row.lottery_type.toUpperCase() + '</td>';
                    html += '<td>' + row.period + '</td>';
                    html += '<td>' + (row.draw_date || '').substring(0, 10) + '</td>';
                    html += '<td>' + renderMiniBalls(row.red_balls) + ' ' + renderMiniBalls(row.blue_balls) + '</td>';
                    html += '<td><button class="cyber-btn small-btn danger-btn" onclick="deleteLottery(' + row.id + ')">删除</button></td>';
                    html += '</tr>';
                });
                tbody.innerHTML = html;
                var pagEl = document.getElementById('lotteryPagination');
                var tp = Math.ceil(res.data.total / res.data.pageSize);
                if (tp <= 1) { pagEl.innerHTML = ''; return; }
                var ph = '';
                for (var i = 1; i <= tp; i++) ph += '<button class="page-btn ' + (i === page ? 'active' : '') + '" onclick="loadLotteryData(' + i + ')">' + i + '</button>';
                pagEl.innerHTML = ph;
            }
        });
    };

    function renderMiniBalls(nums) {
        if (typeof nums === 'string') nums = JSON.parse(nums);
        if (!nums) return '';
        return nums.map(function(n) { return '<span class="ball-mini front-ball">' + String(n).padStart(2, '0') + '</span>'; }).join('');
    }

    window.deleteLottery = function(id) {
        if (!confirm('确认删除？')) return;
        Ajax.post('/api/api_admin.php?action=delete_lottery_data', {id: id}, function(res) {
            if (res.code === 0) loadLotteryData(currentPage);
        });
    };

    loadLotteryData(1);
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
