<?php
if (!isAdmin()) { header('Location: /index.php?action=dashboard'); exit; }
?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="admin-page">
    <h1 class="page-title neon-text-red">&#128736; 音效管理</h1>

    <div class="admin-nav">
        <a href="/index.php?action=admin" class="admin-nav-item">仪表盘</a>
        <a href="/index.php?action=admin_user_manage" class="admin-nav-item">用户管理</a>
        <a href="/index.php?action=admin_lottery_data_mgr" class="admin-nav-item">开奖数据</a>
        <a href="/index.php?action=admin_audio_mgr" class="admin-nav-item active">音效管理</a>
        <a href="/index.php?action=admin_data_export" class="admin-nav-item">数据导出</a>
    </div>

    <div class="cyber-card">
        <h2>系统音效</h2>
        <p class="admin-hint">当前系统使用Web Audio API合成音效，无需上传音频文件。以下为预设音效风格列表。</p>
        <table class="cyber-table">
            <thead>
                <tr><th>场景</th><th>类型</th><th>描述</th><th>操作</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td>按钮点击</td>
                    <td>SynthTap</td>
                    <td>短促合成音，类似科幻UI点击</td>
                    <td><button class="cyber-btn small-btn" onclick="playTestSound('click')">&#9654; 试听</button></td>
                </tr>
                <tr>
                    <td>预测完成</td>
                    <td>SweepUp</td>
                    <td>频率上升扫描音，预告结果</td>
                    <td><button class="cyber-btn small-btn" onclick="playTestSound('predict')">&#9654; 试听</button></td>
                </tr>
                <tr>
                    <td>摇奖滚筒</td>
                    <td>RotateLoop</td>
                    <td>持续低频旋转音效</td>
                    <td><button class="cyber-btn small-btn" onclick="playTestSound('draw')">&#9654; 试听</button></td>
                </tr>
                <tr>
                    <td>中球弹出</td>
                    <td>BallPop</td>
                    <td>清脆弹出音，模拟球体碰撞</td>
                    <td><button class="cyber-btn small-btn" onclick="playTestSound('pop')">&#9654; 试听</button></td>
                </tr>
                <tr>
                    <td>错误提醒</td>
                    <td>ErrorBleep</td>
                    <td>短暂告警音</td>
                    <td><button class="cyber-btn small-btn" onclick="playTestSound('error')">&#9654; 试听</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
(function() {
    var audioCtx = null;
    function getAudioCtx() {
        if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        return audioCtx;
    }
    window.playTestSound = function(type) {
        var ctx = getAudioCtx();
        var osc = ctx.createOscillator();
        var gain = ctx.createGain();
        osc.connect(gain);
        gain.connect(ctx.destination);

        switch(type) {
            case 'click':
                osc.type = 'sine';
                osc.frequency.setValueAtTime(880, ctx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(440, ctx.currentTime + 0.1);
                gain.gain.setValueAtTime(0.15, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.15);
                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + 0.15);
                break;
            case 'predict':
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(200, ctx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(1200, ctx.currentTime + 0.5);
                gain.gain.setValueAtTime(0.1, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.6);
                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + 0.6);
                break;
            case 'draw':
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(150, ctx.currentTime);
                osc.frequency.setValueAtTime(180, ctx.currentTime + 0.3);
                osc.frequency.setValueAtTime(140, ctx.currentTime + 0.6);
                gain.gain.setValueAtTime(0.08, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 1);
                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + 1);
                break;
            case 'pop':
                osc.type = 'sine';
                osc.frequency.setValueAtTime(600, ctx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(100, ctx.currentTime + 0.08);
                gain.gain.setValueAtTime(0.2, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.1);
                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + 0.1);
                break;
            case 'error':
                osc.type = 'square';
                osc.frequency.setValueAtTime(200, ctx.currentTime);
                osc.frequency.setValueAtTime(150, ctx.currentTime + 0.1);
                gain.gain.setValueAtTime(0.12, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.25);
                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + 0.25);
                break;
        }
    };
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
