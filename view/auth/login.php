<?php $title = '登录 - AI彩票预测系统'; $disclaimer = '请使用已注册的账号登录系统'; ?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="auth-container">
    <div class="cyber-card auth-card">
        <div class="card-header">
            <h1 class="neon-text-cyan">&#128272; 登录</h1>
            <p class="card-subtitle">接入AI预测中枢</p>
        </div>
        <form id="loginForm" class="auth-form">
            <div class="form-group">
                <label class="form-label">用户名 / 邮箱</label>
                <div class="input-wrapper">
                    <span class="input-icon">&#128100;</span>
                    <input type="text" name="username" id="username" class="cyber-input" placeholder="请输入用户名或邮箱" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">密码</label>
                <div class="input-wrapper">
                    <span class="input-icon">&#128274;</span>
                    <input type="password" name="password" id="password" class="cyber-input" placeholder="请输入密码" required>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="cyber-btn primary-btn glow-btn">&#9654; 登录</button>
            </div>
            <div class="form-footer">
                <a href="/index.php?action=register" class="form-link">还没有账号？立即注册</a>
            </div>
            <div id="loginMsg" class="form-msg"></div>
        </form>
    </div>
</div>

<script>
(function() {
    var form = document.getElementById('loginForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        var msgEl = document.getElementById('loginMsg');
        var username = document.getElementById('username').value.trim();
        var password = document.getElementById('password').value;
        if (!username || !password) {
            msgEl.innerHTML = '<span class="msg-error">请填写完整</span>';
            return;
        }
        msgEl.innerHTML = '<span class="msg-loading">验证中...</span>';
        Ajax.post('/api/api_user.php?action=login', {
            username: username,
            password: password
        }, function(res) {
            if (res.code === 0) {
                msgEl.innerHTML = '<span class="msg-success">登录成功！跳转中...</span>';
                setTimeout(function() { location.href = '/index.php?action=dashboard'; }, 600);
            } else {
                msgEl.innerHTML = '<span class="msg-error">' + (res.message || '登录失败') + '</span>';
            }
        });
    });
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
