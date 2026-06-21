<?php
$title = '收藏中心 - AI预测专家 Pro Max';
if (!isLoggedIn()) { header('Location: /index.php?action=login'); exit; }
?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="collect-page">
    <h1 class="page-title neon-text-gold">&#9734; 收藏中心</h1>

    <div class="collect-controls">
        <select id="collectLotteryType" class="cyber-select">
            <option value="">全部彩种</option>
            <option value="ssq">双色球</option>
            <option value="dlt">大乐透</option>
        </select>
        <input type="text" id="collectSearch" class="cyber-input" placeholder="搜索收藏...">
        <button class="cyber-btn primary-btn" onclick="loadCollects()">&#128269; 搜索</button>
        <button class="cyber-btn danger-btn" onclick="batchDeleteCollects()">&#10005; 批量删除</button>
    </div>

    <div class="collect-list" id="collectList">
        <div class="loading-placeholder">加载中...</div>
    </div>

    <div class="pagination" id="collectPagination"></div>
</div>

<script>
(function() {
    var currentPage = 1;
    var selectedIds = {};

    window.loadCollects = function(page) {
        page = page || 1;
        currentPage = page;
        var type = document.getElementById('collectLotteryType').value;
        var keyword = document.getElementById('collectSearch').value;
        var params = 'page=' + page;
        if (type) params += '&lottery_type=' + type;
        if (keyword) params += '&keyword=' + encodeURIComponent(keyword);

        var url = keyword ? '/index.php?action=search_collect&' + params : '/index.php?action=list_collect&' + params;
        Ajax.get(url, function(res) {
            if (res.code === 0) {
                renderCollects(res.data);
            }
        });
    };

    function renderCollects(data) {
        var el = document.getElementById('collectList');
        if (!data.list || data.list.length === 0) {
            el.innerHTML = '<div class="no-data">暂无收藏</div>';
            return;
        }
        var html = '';
        data.list.forEach(function(item) {
            html += '<div class="collect-item" data-id="' + item.id + '">';
            html += '<input type="checkbox" class="collect-check" onchange="toggleSelect(' + item.id + ', this.checked)">';
            html += '<div class="collect-type">' + item.lottery_type.toUpperCase() + '</div>';
            html += '<div class="collect-numbers">';
            var nums = item.numbers;
            if (typeof nums === 'string') nums = JSON.parse(nums);
            if (nums.front) {
                nums.front.forEach(function(n) {
                    html += '<span class="ball-mini front-ball">' + String(n).padStart(2, '0') + '</span>';
                });
                nums.back.forEach(function(n) {
                    html += '<span class="ball-mini back-ball">' + String(n).padStart(2, '0') + '</span>';
                });
            }
            html += '</div>';
            html += '<div class="collect-source">来源: ' + (item.source || 'manual') + '</div>';
            html += '<div class="collect-time">' + (item.created_at || '').substring(0, 10) + '</div>';
            html += '<button class="cyber-btn small-btn danger-btn" onclick="deleteCollect(' + item.id + ')">&#10005;</button>';
            html += '</div>';
        });
        el.innerHTML = html;

        // 分页
        var pagEl = document.getElementById('collectPagination');
        var totalPages = Math.ceil(data.total / data.pageSize);
        if (totalPages <= 1) { pagEl.innerHTML = ''; return; }
        var pagHtml = '';
        for (var i = 1; i <= totalPages; i++) {
            pagHtml += '<button class="page-btn ' + (i === data.page ? 'active' : '') + '" onclick="loadCollects(' + i + ')">' + i + '</button>';
        }
        pagEl.innerHTML = pagHtml;
    }

    window.toggleSelect = function(id, checked) {
        if (checked) selectedIds[id] = true;
        else delete selectedIds[id];
    };

    window.deleteCollect = function(id) {
        if (!confirm('确认删除此收藏？')) return;
        Ajax.post('/index.php?action=delete_collect', {id: id}, function(res) {
            if (res.code === 0) loadCollects(currentPage);
            else alert(res.message);
        });
    };

    window.batchDeleteCollects = function() {
        var ids = Object.keys(selectedIds);
        if (ids.length === 0) { alert('请先选择要删除的收藏'); return; }
        if (!confirm('确认删除选中的' + ids.length + '条收藏？')) return;
        Ajax.post('/index.php?action=batch_delete_collect', {ids: JSON.stringify(ids.map(Number))}, function(res) {
            if (res.code === 0) {
                selectedIds = {};
                loadCollects(currentPage);
            }
        });
    };

    loadCollects(1);
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
