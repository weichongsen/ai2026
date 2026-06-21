<?php $title = '摇奖模拟 - AI预测专家 Pro Max'; ?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="draw-page">
    <h1 class="page-title neon-text-gold">&#127922; 摇奖模拟</h1>
    <p class="page-desc">真实的摇奖机滚筒旋转动画体验</p>

    <!-- 摇奖选择 -->
    <div class="draw-type-select">
        <button class="cyber-btn type-btn active" data-type="ssq" onclick="setDrawType('ssq')">双色球</button>
        <button class="cyber-btn type-btn" data-type="dlt" onclick="setDrawType('dlt')">大乐透</button>
    </div>

    <!-- 摇奖机区域 -->
    <div class="draw-machine">
        <div class="machine-frame">
            <div class="roller-container" id="rollerContainer">
                <!-- 滚筒动态生成 -->
            </div>
            <div class="machine-base">
                <div class="machine-light"></div>
                <button class="cyber-btn primary-btn glow-btn-gold" id="btnStartDraw" onclick="startDraw()">
                    &#9654; 启动摇奖
                </button>
            </div>
        </div>
    </div>

    <!-- 结果展示区 -->
    <div class="draw-result" id="drawResult">
        <div class="result-placeholder">
            <span class="neon-text-gold">&#127922;</span>
            <p>点击启动摇奖按钮开始</p>
        </div>
    </div>

    <!-- 近期模拟记录 -->
    <div class="draw-history">
        <div class="cyber-card">
            <h2>模拟记录</h2>
            <div id="drawHistoryList" class="history-list">
                <p class="no-data">暂无记录</p>
            </div>
        </div>
    </div>
</div>

<script src="/static/js/draw_animation.js"></script>
<script>
(function() {
    var currentType = 'ssq';
    window.setDrawType = function(type) {
        currentType = type;
        document.querySelectorAll('.type-btn').forEach(function(b) { b.classList.remove('active'); });
        document.querySelector('.type-btn[data-type="' + type + '"]').classList.add('active');
    };

    window.startDraw = function() {
        var btn = document.getElementById('btnStartDraw');
        btn.disabled = true;
        btn.textContent = '摇奖中...';
        document.getElementById('drawResult').innerHTML = '<div class="result-loading">滚筒旋转中<span class="loading-dots">...</span></div>';

        // 初始化滚筒动画
        initRollerAnimation(currentType);

        // 3秒旋转 + 4秒定格
        setTimeout(function() {
            Ajax.get('/api/api_draw.php?action=generate&lottery_type=' + currentType, function(res) {
                stopRollerAnimation();
                btn.disabled = false;
                btn.textContent = '&#9654; 启动摇奖';
                if (res.code === 0) {
                    var data = res.data;
                    // 4秒定格后展示结果
                    setTimeout(function() {
                        var html = '<div class="draw-numbers">';
                        html += '<div class="ball-row">';
                        data.front.forEach(function(n) {
                            html += '<span class="ball front-ball draw-ball-anim">' + String(n).padStart(2, '0') + '</span>';
                        });
                        data.back.forEach(function(n) {
                            html += '<span class="ball back-ball draw-ball-anim">' + String(n).padStart(2, '0') + '</span>';
                        });
                        html += '</div></div>';
                        document.getElementById('drawResult').innerHTML = html;
                        // 逐球弹出动画
                        var balls = document.querySelectorAll('.draw-ball-anim');
                        balls.forEach(function(b, i) {
                            b.style.animation = 'none'; b.offsetHeight;
                            b.style.animation = 'ballPopIn 0.3s ease-out ' + (i * 0.15) + 's both';
                            b.style.animationDelay = (i * 0.15) + 's';
                        });
                        addHistoryItem(currentType, data);
                    }, 4000);
                } else {
                    document.getElementById('drawResult').innerHTML = '<div class="result-error">摇奖失败</div>';
                }
            });
        }, 3000);
    };

    function addHistoryItem(type, data) {
        var list = document.getElementById('drawHistoryList');
        if (list.querySelector('.no-data')) { list.innerHTML = ''; }
        var item = document.createElement('div');
        item.className = 'history-item';
        item.innerHTML = '<span class="history-type">' + type.toUpperCase() + '</span>' +
            '<span class="history-time">' + new Date().toLocaleTimeString() + '</span>' +
            '<span class="history-nums">' + data.front.concat(data.back).map(function(n) { return String(n).padStart(2, '0'); }).join(' ') + '</span>';
        list.insertBefore(item, list.firstChild);
    }

    function initRollerAnimation(type) {
        var container = document.getElementById('rollerContainer');
        var rollerCount = type === 'ssq' ? 7 : 7;
        container.innerHTML = '';
        for (var i = 0; i < rollerCount; i++) {
            var roller = document.createElement('div');
            roller.className = 'roller';
            roller.style.animation = 'rollerSpin 0.1s linear infinite';
            var digit = document.createElement('div');
            digit.className = 'roller-digit';
            digit.textContent = '--';
            roller.appendChild(digit);
            container.appendChild(roller);
        }
    }

    function stopRollerAnimation() {
        var rollers = document.querySelectorAll('.roller');
        rollers.forEach(function(r) {
            r.style.animation = 'rollerStop 1s ease-out forwards';
        });
    }
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
