<?php $title = 'AI实验室 - AI预测专家 Pro Max'; ?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="lab-page">
    <h1 class="page-title neon-text-cyan">&#9881; AI实验室</h1>
    <p class="page-desc">深度学习策略对比与分析</p>

    <!-- 策略对比面板 -->
    <div class="lab-strategies">
        <div class="cyber-card">
            <h2>策略对比引擎</h2>
            <div class="strategy-grid" id="strategyGrid">
                <!-- 动态渲染 -->
                <div class="strategy-item loading">加载策略中...</div>
            </div>
        </div>
    </div>

    <!-- 策略详情 -->
    <div class="lab-detail">
        <div class="cyber-card">
            <h2 id="detailStrategyName">选择策略查看详情</h2>
            <div id="detailContent" class="detail-content">
                <p>点击上方策略卡片查看详细分析</p>
            </div>
        </div>
    </div>

    <!-- 评分对比图表 -->
    <div class="lab-chart">
        <div class="cyber-card">
            <h2>策略评分对比</h2>
            <div id="strategyScoreChart" style="width:100%;height:400px;"></div>
        </div>
    </div>
</div>

<script src="/static/js/echarts_render.js"></script>
<script>
(function() {
    var strategies = [
        { id: 'hot', name: '热号追击', desc: '统计近期高频出现的热门号码，跟踪趋势', weight: 0.25, icon: '&#128293;', color: '#FF4D6D' },
        { id: 'cold', name: '冷号反弹', desc: '寻找长期未出的冷门号码，博取回补', weight: 0.15, icon: '&#10052;', color: '#00F5FF' },
        { id: 'missing', name: '遗漏回补', desc: '分析号码遗漏间隔，预判回补周期', weight: 0.15, icon: '&#8987;', color: '#6E00FF' },
        { id: 'consecutive', name: '连号分析', desc: '解析历史连号模式与分布规律', weight: 0.10, icon: '&#128280;', color: '#00FF9D' },
        { id: 'monte_carlo', name: '蒙特卡洛', desc: '大规模随机模拟，概率收敛预测', weight: 0.15, icon: '&#127922;', color: '#FFD700' },
        { id: 'markov', name: '马尔可夫链', desc: '状态转移矩阵推演，时序依赖建模', weight: 0.10, icon: '&#9884;', color: '#FF9500' },
        { id: 'bayesian', name: '贝叶斯推演', desc: '先验概率+观测更新，动态修正预测', weight: 0.10, icon: '&#9883;', color: '#E040FB' }
    ];

    var grid = document.getElementById('strategyGrid');
    var html = '';
    strategies.forEach(function(s) {
        html += '<div class="strategy-card" data-strategy="' + s.id + '" onclick="showStrategyDetail(\'' + s.id + '\')">';
        html += '<div class="strategy-icon" style="color:' + s.color + '">' + s.icon + '</div>';
        html += '<div class="strategy-name">' + s.name + '</div>';
        html += '<div class="strategy-weight">权重 ' + (s.weight * 100).toFixed(0) + '%</div>';
        html += '</div>';
    });
    grid.innerHTML = html;

    window.showStrategyDetail = function(id) {
        var s = strategies.find(function(item) { return item.id === id; });
        if (!s) return;
        document.getElementById('detailStrategyName').innerHTML = s.icon + ' ' + s.name;
        document.getElementById('detailContent').innerHTML = '<p>' + s.desc + '</p><p>AI权重: ' + (s.weight * 100).toFixed(0) + '%</p>';

        // 高亮卡片
        document.querySelectorAll('.strategy-card').forEach(function(c) { c.classList.remove('active'); });
        document.querySelector('.strategy-card[data-strategy="' + id + '"]').classList.add('active');
    };

    // 评分对比图表
    Ajax.get('/api/api_predict.php?action=scoring', function(res) {
        if (res.code === 0 && res.data) {
            var chartDom = document.getElementById('strategyScoreChart');
            if (!chartDom) return;
            var myChart = echarts.init(chartDom, 'cyber');
            var names = res.data.map(function(d) { return d.name; });
            var scores = res.data.map(function(d) { return d.score; });
            myChart.setOption({
                tooltip: { trigger: 'axis' },
                grid: { top: 20, right: 30, bottom: 40, left: 50 },
                xAxis: { type: 'category', data: names, axisLabel: { color: '#00F5FF', rotate: 15 } },
                yAxis: { type: 'value', name: '评分', axisLabel: { color: '#00F5FF' } },
                series: [{
                    type: 'bar', data: scores,
                    itemStyle: {
                        color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [
                            { offset: 0, color: '#6E00FF' },
                            { offset: 1, color: '#00F5FF' }
                        ])
                    }
                }]
            });
        }
    });
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
