<?php
if (!isAdmin()) { header('Location: /index.php?action=dashboard'); exit; }
?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="admin-page">
    <h1 class="page-title neon-text-red">&#128736; 用户管理</h1>

    <div class="admin-nav">
        <a href="/index.php?action=admin" class="admin-nav-item">仪表盘</a>
        <a href="/index.php?action=admin_user_manage" class="admin-nav-item active">用户管理</a>
        <a href="/index.php?action=admin_lottery_data_mgr" class="admin-nav-item">开奖数据</a>
        <a href="/index.php?action=admin_audio_mgr" class="admin-nav-item">音效管理</a>
        <a href="/index.php?action=admin_data_export" class="admin-nav-item">数据导出</a>
    </div>

    <div class="cyber-card">
        <h2>用户列表</h2>
        <div class="admin-controls">
            <button class="cyber-btn small-btn" onclick="loadUsers()">&#8635; 刷新</button>
        </div>
        <div class="data-table-wrapper">
            <table class="cyber-table" id="userTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>用户名</th>
                        <th>邮箱</th>
                        <th>角色</th>
                        <th>VIP</th>
                        <th>VIP到期</th>
                        <th>注册时间</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="8" class="table-loading">加载中...</td></tr>
                </tbody>
            </table>
        </div>
        <div class="pagination" id="userPagination"></div>
    </div>

    <!-- VIP编辑模态框 -->
    <div class="cyber-modal-overlay" id="vipEditModal" style="display:none;">
        <div class="cyber-modal">
            <div class="modal-header">
                <h3>编辑VIP状态</h3>
                <button class="modal-close" onclick="closeVipEdit()">&#10005;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="vipEditUserId">
                <div class="form-group">
                    <label>VIP状态</label>
                    <select id="vipEditStatus" class="cyber-select">
                        <option value="true">开通</option>
                        <option value="false">取消</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>时长(天)</label>
                    <input type="number" id="vipEditDays" class="cyber-input" value="30" min="1" max="3650">
                </div>
                <button class="cyber-btn primary-btn" onclick="submitVipEdit()">确认</button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var currentPage = 1;
    window.loadUsers = function(page) {
        page = page || 1;
        currentPage = page;
        Ajax.get('/api/api_admin.php?action=users&page=' + page, function(res) {
            if (res.code === 0) {
                var tbody = document.getElementById('userTable').querySelector('tbody');
                var html = '';
                res.data.list.forEach(function(u) {
                    html += '<tr>';
                    html += '<td>' + u.id + '</td>';
                    html += '<td>' + u.username + '</td>';
                    html += '<td>' + u.email + '</td>';
                    html += '<td>' + u.role + '</td>';
                    html += '<td>' + (u.is_vip ? '<span class="neon-text-gold">&#9813; VIP</span>' : '普通') + '</td>';
                    html += '<td>' + (u.vip_expire_at || '--') + '</td>';
                    html += '<td>' + (u.created_at || '').substring(0, 10) + '</td>';
                    html += '<td><button class="cyber-btn small-btn" onclick="editUserVip(' + u.id + ')">编辑VIP</button></td>';
                    html += '</tr>';
                });
                tbody.innerHTML = html;
                var pagEl = document.getElementById('userPagination');
                var tp = Math.ceil(res.data.total / res.data.pageSize);
                if (tp <= 1) { pagEl.innerHTML = ''; return; }
                var ph = '';
                for (var i = 1; i <= tp; i++) ph += '<button class="page-btn ' + (i === page ? 'active' : '') + '" onclick="loadUsers(' + i + ')">' + i + '</button>';
                pagEl.innerHTML = ph;
            }
        });
    };

    window.editUserVip = function(userId) {
        document.getElementById('vipEditUserId').value = userId;
        document.getElementById('vipEditModal').style.display = 'flex';
    };

    window.closeVipEdit = function() {
        document.getElementById('vipEditModal').style.display = 'none';
    };

    window.submitVipEdit = function() {
        var userId = document.getElementById('vipEditUserId').value;
        var isVip = document.getElementById('vipEditStatus').value;
        var days = document.getElementById('vipEditDays').value;
        Ajax.post('/api/api_admin.php?action=update_user_vip', {
            user_id: userId,
            is_vip: isVip,
            plan_days: days
        }, function(res) {
            if (res.code === 0) {
                closeVipEdit();
                loadUsers(currentPage);
            }
        });
    };

    loadUsers(1);
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
