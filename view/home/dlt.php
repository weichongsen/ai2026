<?php $title = '大乐透专区 - AI预测专家 Pro Max'; ?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="lottery-page">
    <h1 class="page-title neon-text-purple">&#9918; 大乐透专区</h1>
    <p class="page-desc">前区 01-35 选5 + 后区 01-12 选2</p>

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
                    <select id="dltStrategy" class="cyber-select">
                        <option value="hot">热号追击</option>
                        <option value="cold">冷号反弹</option>
                        <option value="missing">遗漏回补</option>
                        <option value="consecutive">连号分析</option>
                        <option value="monte_carlo">蒙特卡洛</option>
                        <option value="markov">马尔可夫链</option>
                        <option value="bayesian">贝叶斯推演</option>
                        <option value="auto">智能综合(推荐)</option>
                    </select>
                    <button class="cyber-btn primary-btn" id="btnPredictDlt" onclick="predictLottery('dlt')">&#9881; AI预测</button>
                </div>
            </div>
            <div id="dltPredictResult" class="predict-result">
                <div class="result-placeholder">
                    <span class="neon-text-blue">&#9881;</span>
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
                <table class="cyber-table" id="dltDataTable">
                    <thead>
                        <tr>
                            <th>期号</th>
                            <th>开奖日期</th>
                            <th>前区</th>
                            <th>后区</th>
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
            <div id="dltTrendChart" style="width:100%;height:400px;"></div>
        </div>
    </div>
</div>

<script src="/static/js/echarts_render.js"></script>
<script src="/static/js/draw_animation.js"></script>
<script>
(function() {
    var strategyEl = document.getElementById('dltStrategy');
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
                        html += '<span class="ball front-ball">' + n + '</span>';
                    });
                    group.back.forEach(function(n) {
                        html += '<span class="ball back-ball">' + n + '</span>';
                    });
                    html += '</div>';
                    if (group.score) {
                        html += '<span class="score-badge">评分: ' + group.score.toFixed(1) + '</span>';
                    }
                    if (group.reason) {
                        html += '<p class="predict-reason">' + group.reason + '</p>';
                    }
                    html += '</div>';
                });
                resultEl.innerHTML = html;
                animateBalls();
            } else {
                resultEl.innerHTML = '<div class="result-error">' + (res.message || '预测失败') + '</div>';
            }
        });
    };

    // 加载近期数据
    Ajax.get('/api/api_export.php?action=lottery_data&lottery_type=dlt&limit=20', function(res) {
        if (res.code === 0) {
            var tbody = document.getElementById('dltDataTable').querySelector('tbody');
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
