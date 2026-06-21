<?php $title = 'AI控制中心 - AI预测专家 Pro Max'; $showHud = true; ?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="dashboard-page">
    <!-- HUD 头部信息栏 -->
    <div class="hud-header">
        <div class="hud-item">
            <span class="hud-label">系统状态</span>
            <span class="hud-value neon-text-green">&#9679; ONLINE</span>
        </div>
        <div class="hud-item">
            <span class="hud-label">AI引擎</span>
            <span class="hud-value neon-text-cyan">ACTIVE</span>
        </div>
        <div class="hud-item">
            <span class="hud-label">数据量</span>
            <span class="hud-value" id="hudDataCount">--</span>
        </div>
        <div class="hud-item">
            <span class="hud-label">VIP</span>
            <span class="hud-value" id="hudVipStatus"><?php echo (isLoggedIn() && ($_SESSION['is_vip'] ?? false)) ? '<span class="neon-text-gold">&#9813; VIP</span>' : '<span class="neon-text-gray">FREE</span>'; ?></span>
        </div>
    </div>

    <!-- 中央雷达扫描区 -->
    <div class="radar-container" id="radarContainer">
        <canvas id="radarCanvas" width="400" height="400"></canvas>
        <div class="radar-center">
            <div class="ai-sphere" id="aiSphere">
                <svg viewBox="0 0 100 100" class="sphere-glow">
                    <circle cx="50" cy="50" r="45" fill="none" stroke="url(#sphereGrad)" stroke-width="2"/>
                    <defs>
                        <radialGradient id="sphereGrad">
                            <stop offset="0%" stop-color="#00F5FF"/>
                            <stop offset="100%" stop-color="#6E00FF"/>
                        </radialGradient>
                    </defs>
                </svg>
                <span class="sphere-label">AI</span>
            </div>
        </div>
        <div class="radar-ring"></div>
        <div class="radar-ring r2"></div>
        <div class="radar-ring r3"></div>
    </div>

    <!-- 快速入口卡片 -->
    <div class="quick-entries">
        <a href="/index.php?action=dlt" class="quick-card">
            <div class="qc-icon">&#9918;</div>
            <div class="qc-title">大乐透专区</div>
            <div class="qc-desc">前区35选5 + 后区12选2</div>
        </a>
        <a href="/index.php?action=ssq" class="quick-card">
            <div class="qc-icon">&#9679;</div>
            <div class="qc-title">双色球专区</div>
            <div class="qc-desc">红球33选6 + 蓝球16选1</div>
        </a>
        <a href="/index.php?action=ai_lab" class="quick-card">
            <div class="qc-icon">&#9881;</div>
            <div class="qc-title">AI实验室</div>
            <div class="qc-desc">深度学习策略对比</div>
        </a>
        <a href="/index.php?action=chart_view" class="quick-card">
            <div class="qc-icon">&#9776;</div>
            <div class="qc-title">图表可视化</div>
            <div class="qc-desc">多维数据分析</div>
        </a>
    </div>

    <!-- 实时数据面板 -->
    <div class="stats-panel">
        <div class="stat-card">
            <div class="stat-value neon-text-cyan" id="statPredictCount">0</div>
            <div class="stat-label">今日预测</div>
        </div>
        <div class="stat-card">
            <div class="stat-value neon-text-green" id="statHitRate">0%</div>
            <div class="stat-label">近期命中</div>
        </div>
        <div class="stat-card">
            <div class="stat-value neon-text-purple" id="statAccuracy">0%</div>
            <div class="stat-label">AI准确率</div>
        </div>
        <div class="stat-card">
            <div class="stat-value neon-text-gold" id="statTotalData">0</div>
            <div class="stat-label">数据总量</div>
        </div>
    </div>
</div>

<script>
(function() {
    // 雷达扫描动画
    var canvas = document.getElementById('radarCanvas');
    if (canvas) {
        var ctx = canvas.getContext('2d');
        var angle = 0;
        function drawRadar() {
            var w = canvas.width, h = canvas.height, cx = w/2, cy = h/2;
            ctx.clearRect(0, 0, w, h);
            // 扫描线
            ctx.strokeStyle = 'rgba(0, 245, 255, 0.3)';
            ctx.lineWidth = 1;
            for (var i = 1; i <= 4; i++) {
                ctx.beginPath();
                ctx.arc(cx, cy, i * 40, 0, Math.PI * 2);
                ctx.stroke();
            }
            // 扫描扇形
            ctx.save();
            ctx.beginPath();
            ctx.moveTo(cx, cy);
            ctx.arc(cx, cy, 160, angle, angle + 0.5);
            ctx.closePath();
            var grad = ctx.createRadialGradient(cx, cy, 0, cx, cy, 160);
            grad.addColorStop(0, 'rgba(0, 245, 255, 0.4)');
            grad.addColorStop(1, 'rgba(0, 245, 255, 0)');
            ctx.fillStyle = grad;
            ctx.fill();
            ctx.restore();
            angle += 0.02;
            requestAnimationFrame(drawRadar);
        }
        drawRadar();
    }
    // AI球体旋转
    var sphere = document.getElementById('aiSphere');
    if (sphere) {
        var rot = 0;
        setInterval(function() {
            rot += 6;
            sphere.style.transform = 'rotateX(' + Math.sin(rot * Math.PI / 180) * 20 + 'deg) rotateY(' + rot + 'deg)';
        }, 50);
    }
    // 数字翻牌动画
    function animateNumber(el, target) {
        var current = parseInt(el.innerText) || 0;
        if (current === target) return;
        var step = Math.ceil(Math.abs(target - current) / 30);
        var timer = setInterval(function() {
            if (current < target) { current = Math.min(current + step, target); }
            else { current = Math.max(current - step, target); }
            el.innerText = current;
            if (current === target) clearInterval(timer);
        }, 30);
    }
    // 加载统计数据
    Ajax.get('/api/api_admin.php?action=stats', function(res) {
        if (res.code === 0 && res.data) {
            animateNumber(document.getElementById('statTotalData'), res.data.total_lottery_data || 0);
            document.getElementById('hudDataCount').innerText = (res.data.total_lottery_data || 0) + '条';
        }
    });
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
