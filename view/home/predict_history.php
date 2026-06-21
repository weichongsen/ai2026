<?php
$title = '预测历史 - AI预测专家 Pro Max';
if (!isLoggedIn()) { header('Location: /index.php?action=login'); exit; }
?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="history-page">
    <h1 class="page-title neon-text-cyan">&#128200; 预测历史</h1>

    <div class="history-controls">
        <select id="historyLotteryType" class="cyber-select">
            <option value="">全部彩种</option>
            <option value="ssq">双色球</option>
            <option value="dlt">大乐透</option>
        </select>
        <button class="cyber-btn primary-btn" onclick="loadPredictHistory()">&#8635; 刷新</button>
        <button class="cyber-btn danger-btn" onclick="batchDeleteHistory()">&#10005; 批量删除</button>
    </div>

    <div class="history-list" id="historyList">
        <div class="loading-placeholder">加载中...</div>
    </div>

    <div class="pagination" id="historyPagination"></div>
</div>

<script>
(function() {
    var currentPage = 1;
    var selectedIds = {};

    window.loadPredictHistory = function(page) {
        page = page || 1;
        currentPage = page;
        var type = document.getElementById('historyLotteryType').value;
        var params = 'page=' + page;
        if (type) params += '&lottery_type=' + type;

        Ajax.get('/index.php?action=list_predict_logs&' + params, function(res) {
            if (res.code === 0) {
                renderHistory(res.data);
            }
        });
    };

    function renderHistory(data) {
        var el = document.getElementById('historyList');
        if (!data.list || data.list.length === 0) {
            el.innerHTML = '<div class="no-data">暂无预测记录</div>';
            return;
        }
        var html = '<table class="cyber-table"><thead><tr><th>选择</th><th>彩种</th><th>策略</th><th>预测号码</th><th>评分</th><th>时间</th><th>操作</th></tr></thead><tbody>';
        data.list.forEach(function(item) {
            html += '<tr>';
            html += '<td><input type="checkbox" onchange="toggleSelectHistory(' + item.id + ', this.checked)"></td>';
            html += '<td>' + item.lottery_type.toUpperCase() + '</td>';
            html += '<td>' + (item.strategy || 'auto') + '</td>';
            html += '<td>' + renderNumbers(item.numbers) + '</td>';
            html += '<td>' + (item.score ? item.score.toFixed(1) : '--') + '</td>';
            html += '<td>' + (item.created_at || '').substring(0, 16) + '</td>';
            html += '<td><button class="cyber-btn small-btn danger-btn" onclick="deleteHistory(' + item.id + ')">&#10005;</button></td>';
            html += '</tr>';
        });
        html += '</tbody></table>';
        el.innerHTML = html;

        var pagEl = document.getElementById('historyPagination');
        var totalPages = Math.ceil(data.total / data.pageSize);
        if (totalPages <= 1) { pagEl.innerHTML = ''; return; }
        var pagHtml = '';
        for (var i = 1; i <= totalPages; i++) {
            pagHtml += '<button class="page-btn ' + (i === data.page ? 'active' : '') + '" onclick="loadPredictHistory(' + i + ')">' + i + '</button>';
        }
        pagEl.innerHTML = pagHtml;
    }

    function renderNumbers(nums) {
        if (typeof nums === 'string') nums = JSON.parse(nums);
        if (!nums || !nums.front) return '--';
        var html = '';
        nums.front.forEach(function(n) {
            html += '<span class="ball-mini front-ball">' + String(n).padStart(2, '0') + '</span>';
        });
        nums.back.forEach(function(n) {
            html += '<span class="ball-mini back-ball">' + String(n).padStart(2, '0') + '</span>';
        });
        return html;
    }

    window.toggleSelectHistory = function(id, checked) {
        if (checked) selectedIds[id] = true;
        else delete selectedIds[id];
    };

    window.deleteHistory = function(id) {
        if (!confirm('确认删除此预测记录？')) return;
        Ajax.post('/index.php?action=delete_predict_log', {id: id}, function(res) {
            if (res.code === 0) loadPredictHistory(currentPage);
            else alert(res.message);
        });
    };

    window.batchDeleteHistory = function() {
        var ids = Object.keys(selectedIds);
        if (ids.length === 0) { alert('请先选择要删除的记录'); return; }
        if (!confirm('确认删除选中的' + ids.length + '条记录？')) return;
        Ajax.post('/index.php?action=batch_delete_predict_log', {ids: JSON.stringify(ids.map(Number))}, function(res) {
            if (res.code === 0) {
                selectedIds = {};
                loadPredictHistory(currentPage);
            }
        });
    };

    loadPredictHistory(1);
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
