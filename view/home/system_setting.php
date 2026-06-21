<?php
$title = '系统设置 - AI预测专家 Pro Max';
if (!isLoggedIn()) { header('Location: /index.php?action=login'); exit; }
?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="setting-page">
    <h1 class="page-title neon-text-purple">&#9878; 系统设置</h1>

    <div class="settings-container">
        <!-- 外观设置 -->
        <div class="cyber-card setting-card">
            <h2>外观设置</h2>
            <div class="setting-item">
                <label>主题颜色</label>
                <select id="settingTheme" class="cyber-select">
                    <option value="#0B1020">深空黑(默认)</option>
                    <option value="#1a1a2e">暗夜紫</option>
                    <option value="#0d1b2a">深海蓝</option>
                </select>
            </div>
            <div class="setting-item">
                <label>动画效果</label>
                <label class="toggle-switch">
                    <input type="checkbox" id="settingAnimation" checked>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <div class="setting-item">
                <label>音效</label>
                <label class="toggle-switch">
                    <input type="checkbox" id="settingSound" checked>
                    <span class="toggle-slider"></span>
                </label>
            </div>
        </div>

        <!-- 预测设置 -->
        <div class="cyber-card setting-card">
            <h2>预测设置</h2>
            <div class="setting-item">
                <label>免费预测次数限制</label>
                <input type="number" id="settingFreeLimit" class="cyber-input" value="3" min="1" max="10">
            </div>
        </div>

        <!-- 数据管理 -->
        <div class="cyber-card setting-card">
            <h2>数据管理</h2>
            <div class="setting-item">
                <label>导入开奖数据</label>
                <input type="file" id="importFile" accept=".json" class="cyber-input">
                <button class="cyber-btn small-btn" onclick="importData()">&#128229; 导入</button>
            </div>
            <div class="setting-item">
                <button class="cyber-btn primary-btn" onclick="exportData()">&#128228; 导出数据(JSON)</button>
            </div>
        </div>

        <!-- 按钮区 -->
        <div class="settings-actions">
            <button class="cyber-btn primary-btn glow-btn" onclick="saveSettings()">&#10003; 保存设置</button>
            <button class="cyber-btn secondary-btn" onclick="resetSettings()">&#8634; 恢复默认</button>
        </div>
        <div id="settingMsg" class="form-msg"></div>
    </div>
</div>

<script>
(function() {
    window.saveSettings = function() {
        var configs = {
            theme_color: { value: document.getElementById('settingTheme').value, type: 'string' },
            animation_enabled: { value: document.getElementById('settingAnimation').checked ? 'true' : 'false', type: 'boolean' },
            sound_enabled: { value: document.getElementById('settingSound').checked ? 'true' : 'false', type: 'boolean' },
            free_predict_limit: { value: document.getElementById('settingFreeLimit').value, type: 'integer' }
        };
        Ajax.post('/index.php?action=batch_update_configs', {configs: JSON.stringify(configs)}, function(res) {
            var msgEl = document.getElementById('settingMsg');
            msgEl.innerHTML = '<span class="msg-success">' + (res.message || '保存成功') + '</span>';
            setTimeout(function() { msgEl.innerHTML = ''; }, 2000);
        });
    };

    window.resetSettings = function() {
        if (!confirm('确认恢复默认设置？')) return;
        Ajax.post('/index.php?action=reset_configs', {}, function(res) {
            document.getElementById('settingTheme').value = '#0B1020';
            document.getElementById('settingAnimation').checked = true;
            document.getElementById('settingSound').checked = true;
            document.getElementById('settingFreeLimit').value = '3';
            var msgEl = document.getElementById('settingMsg');
            msgEl.innerHTML = '<span class="msg-success">已恢复默认</span>';
            setTimeout(function() { msgEl.innerHTML = ''; }, 2000);
        });
    };

    window.importData = function() {
        var file = document.getElementById('importFile').files[0];
        if (!file) { alert('请选择文件'); return; }
        var formData = new FormData();
        formData.append('data_file', file);
        // 使用原生fetch上传文件
        fetch('/index.php?action=import_data', { method: 'POST', body: formData })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                alert(res.message || '导入完成');
            });
    };

    window.exportData = function() {
        window.open('/api/api_export.php?action=lottery_data&lottery_type=ssq');
    };
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
