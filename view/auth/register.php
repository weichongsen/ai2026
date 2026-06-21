<?php $title = '注册 - AI彩票预测系统'; $disclaimer = '注册即表示同意本系统的使用条款和免责声明'; ?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="auth-container">
    <div class="cyber-card auth-card">
        <div class="card-header">
            <h1 class="neon-text-purple">&#128737; 注册</h1>
            <p class="card-subtitle">加入AI预测社区</p>
        </div>
        <form id="registerForm" class="auth-form">
            <div class="form-group">
                <label class="form-label">用户名</label>
                <div class="input-wrapper">
                    <span class="input-icon">&#128100;</span>
                    <input type="text" name="username" id="username" class="cyber-input" placeholder="3-50个字符" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">邮箱</label>
                <div class="input-wrapper">
                    <span class="input-icon">&#9993;</span>
                    <input type="email" name="email" id="email" class="cyber-input" placeholder="your@email.com" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">密码</label>
                <div class="input-wrapper">
                    <span class="input-icon">&#128274;</span>
                    <input type="password" name="password" id="password" class="cyber-input" placeholder="至少6位" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">确认密码</label>
                <div class="input-wrapper">
                    <span class="input-icon">&#128274;</span>
                    <input type="password" name="confirm_password" id="confirm_password" class="cyber-input" placeholder="再次输入密码" required>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="cyber-btn primary-btn glow-btn-purple">&#9654; 注册</button>
            </div>
            <div class="form-footer">
                <a href="/index.php?action=login" class="form-link">已有账号？立即登录</a>
            </div>
            <div id="registerMsg" class="form-msg"></div>
        </form>
    </div>
</div>

<script>
(function() {
    var form = document.getElementById('registerForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        var msgEl = document.getElementById('registerMsg');
        var username = document.getElementById('username').value.trim();
        var email = document.getElementById('email').value.trim();
        var password = document.getElementById('password').value;
        var confirm = document.getElementById('confirm_password').value;
        if (!username || !email || !password) {
            msgEl.innerHTML = '<span class="msg-error">所有字段必须填写</span>';
            return;
        }
        if (password !== confirm) {
            msgEl.innerHTML = '<span class="msg-error">两次密码不一致</span>';
            return;
        }
        msgEl.innerHTML = '<span class="msg-loading">注册中...</span>';
        Ajax.post('/api/api_user.php?action=register', {
            username: username,
            email: email,
            password: password,
            confirm_password: confirm
        }, function(res) {
            if (res.code === 0) {
                msgEl.innerHTML = '<span class="msg-success">注册成功！跳转中...</span>';
                setTimeout(function() { location.href = '/index.php?action=dashboard'; }, 600);
            } else {
                msgEl.innerHTML = '<span class="msg-error">' + (res.message || '注册失败') + '</span>';
            }
        });
    });
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
