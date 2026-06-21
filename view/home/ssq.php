<?php $title = '双色球专区 - AI预测专家 Pro Max'; ?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="lottery-page">
    <h1 class="page-title neon-text-red">&#9679; 双色球专区</h1>
    <p class="page-desc">红球 01-33 选6 + 蓝球 01-16 选1</p>

    <!-- AI预测结果区 -->
    <div class="predict-section">
        <div class="cyber-card">
            <div class="card-header">
                <h2>AI预测推荐</h2>
                <div class="group-selector">
                    <button class="group-btn active" data-groups="1">1组</button>
                    <button class="group-btn" data-groups="5">5组</button>
                    <button class="group-btn vip-only" data-groups="10">10组 &#9813;</button>
                </div>
            </div>
            <div class="predict-form">
                <div class="form-row">
                    <label>AI策略：</label>
                    <select id="ssqStrategy" class="cyber-select">
                        <option value="hot">热号追击</option>
                        <option value="cold">冷号反弹</option>
                        <option value="missing">遗漏回补</option>
                        <option value="consecutive">连号分析</option>
                        <option value="monte_carlo">蒙特卡洛</option>
                        <option value="markov">马尔可夫链</option>
                        <option value="bayesian">贝叶斯推演</option>
                        <option value="auto">智能综合(推荐)</option>
                    </select>
                    <button class="cyber-btn primary-btn" id="btnPredictSsq" onclick="predictLottery('ssq')">&#9881; AI预测</button>
                </div>
            </div>
            <div id="ssqPredictResult" class="predict-result">
                <div class="result-placeholder">
                    <span class="neon-text-red">&#9679;</span>
                    <p>点击上方按钮启动AI预测引擎</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 近期开奖数据 -->
    <div class="recent-data-section">
        <div class="cyber-card">
            <h2>近期开奖数据</h2>
            <div class="data-table-wrapper">
                <table class="cyber-table" id="ssqDataTable">
                    <thead>
                        <tr>
                            <th>期号</th>
                            <th>开奖日期</th>
                            <th>红球</th>
                            <th>蓝球</th>
                            <th>奖池(亿)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="5" class="table-loading">加载中...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 走势图 -->
    <div class="chart-section">
        <div class="cyber-card">
            <h2>号码走势</h2>
            <div id="ssqTrendChart" style="width:100%;height:400px;"></div>
        </div>
    </div>
</div>

<script src="/static/js/echarts_render.js"></script>
<script src="/static/js/draw_animation.js"></script>
<script>
(function() {
    // 权限检查
    window.isLoggedInVip = function() {
        <?php if (isLoggedIn()): ?>
            return <?php echo ($_SESSION['is_vip'] ?? false) ? 'true' : 'false'; ?>;
        <?php else: ?>
            return false;
        <?php endif; ?>
    };

    var groupBtns = document.querySelectorAll('.group-btn');
    var activeGroups = 1;
    groupBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            if (this.classList.contains('vip-only') && !isLoggedInVip()) {
                openVipModal(); return;
            }
            groupBtns.forEach(function(b) { b.classList.remove('active'); });
            this.classList.add('active');
            activeGroups = parseInt(this.dataset.groups);
        });
    });

    window.predictLottery = function(type) {
        <?php if (!isLoggedIn()): ?>
            alert('请先登录');
            location.href = '/index.php?action=login';
            return;
        <?php endif; ?>
        var strategy = document.getElementById(type + 'Strategy').value;
        var resultEl = document.getElementById(type + 'PredictResult');
        resultEl.innerHTML = '<div class="result-loading">AI分析中<span class="loading-dots">...</span></div>';
        Ajax.post('/api/api_predict.php?action=predict', {
            lottery_type: type,
            strategy: strategy,
            groups: activeGroups
        }, function(res) {
            if (res.code === 0) {
                var html = '';
                res.data.groups.forEach(function(group, idx) {
                    html += '<div class="predict-group">';
                    html += '<div class="group-num">组' + (idx + 1) + '</div>';
                    html += '<div class="ball-row">';
                    group.front.forEach(function(n) {
                        html += '<span class="ball front-ball">' + String(n).padStart(2, '0') + '</span>';
                    });
                    group.back.forEach(function(n) {
                        html += '<span class="ball back-ball">' + String(n).padStart(2, '0') + '</span>';
                    });
                    html += '</div>';
                    if (group.score) {
                        html += '<span class="score-badge">评分: ' + group.score.toFixed(1) + '</span>';
                    }
                    if (group.reason) {
                        html += '<p class="predict-reason">' + group.reason + '</p>';
                    }
                    html += '<div class="predict-actions">';
                    html += '<button class="cyber-btn small-btn" onclick="simulateDraw(\'' + type + '\', ' + JSON.stringify(group.front) + ', ' + JSON.stringify(group.back) + ')">&#127922; 模拟摇奖</button>';
                    html += '<button class="cyber-btn small-btn" onclick="addCollect(\'' + type + '\', ' + JSON.stringify(group.front) + ', ' + JSON.stringify(group.back) + ')">&#9734; 收藏</button>';
                    html += '</div>';
                    html += '</div>';
                });
                resultEl.innerHTML = html;
                animateBalls();
            } else {
                resultEl.innerHTML = '<div class="result-error">' + (res.message || '预测失败') + '</div>';
            }
        });
    };

    window.simulateDraw = function(type, front, back) {
        alert('模拟摇奖中...\n' + type.toUpperCase() + ' 前区: ' + front.join(',') + ' 后区: ' + back.join(','));
    };

    window.addCollect = function(type, front, back) {
        Ajax.post('/index.php?action=add_collect', {
            lottery_type: type,
            numbers: JSON.stringify({front: front, back: back}),
            source: 'predict'
        }, function(res) {
            alert(res.code === 0 ? '收藏成功' : (res.message || '收藏失败'));
        });
    };

    // 加载近期数据
    Ajax.get('/api/api_export.php?action=lottery_data&lottery_type=ssq&limit=20', function(res) {
        if (res.code === 0) {
            var tbody = document.getElementById('ssqDataTable').querySelector('tbody');
            if (res.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5">暂无数据</td></tr>';
                return;
            }
            var html = '';
            res.data.forEach(function(row) {
                html += '<tr>';
                html += '<td>' + (row.period || '') + '</td>';
                html += '<td>' + (row.draw_date || '').substring(0, 10) + '</td>';
                html += '<td>' + renderBalls(row.red_balls || [], 'front') + '</td>';
                html += '<td>' + renderBalls(row.blue_balls || [], 'back') + '</td>';
                html += '<td>' + ((row.pool_amount || 0) / 100000000).toFixed(2) + '</td>';
                html += '</tr>';
            });
            tbody.innerHTML = html;
        }
    });

    function renderBalls(nums, type) {
        return nums.map(function(n) {
            return '<span class="ball-mini ' + type + '-ball">' + String(n).padStart(2, '0') + '</span>';
        }).join('');
    }

    function animateBalls() {
        var balls = document.querySelectorAll('.ball:not(.ball-mini)');
        balls.forEach(function(b, i) {
            b.style.animation = 'none';
            b.offsetHeight;
            b.style.animation = 'ballPopIn 0.3s ease-out ' + (i * 0.05) + 's both';
        });
    }
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
