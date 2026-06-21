<?php $title = '图表可视化 - AI预测专家 Pro Max'; ?>
<?php require_once __DIR__ . '/../public/header.php'; ?>

<div class="chart-page">
    <h1 class="page-title neon-text-cyan">&#9776; 图表可视化中心</h1>

    <div class="chart-controls">
        <select id="chartLotteryType" class="cyber-select">
            <option value="ssq">双色球</option>
            <option value="dlt">大乐透</option>
        </select>
        <button class="cyber-btn primary-btn" onclick="refreshCharts()">&#8635; 刷新数据</button>
    </div>

    <div class="chart-grid">
        <div class="cyber-card chart-card">
            <h2>号码频率分布</h2>
            <div id="freqChart" style="width:100%;height:350px;"></div>
        </div>
        <div class="cyber-card chart-card">
            <h2>和值走势</h2>
            <div id="sumChart" style="width:100%;height:350px;"></div>
        </div>
        <div class="cyber-card chart-card">
            <h2>奇偶比分布</h2>
            <div id="oddEvenChart" style="width:100%;height:350px;"></div>
        </div>
        <div class="cyber-card chart-card">
            <h2>冷热号分布</h2>
            <div id="hotColdChart" style="width:100%;height:350px;"></div>
        </div>
    </div>
</div>

<script src="/static/js/echarts_render.js"></script>
<script>
(function() {
    function loadChart(endpoint, domId, optionBuilder) {
        Ajax.get(endpoint, function(res) {
            if (res.code === 0 && res.data) {
                var dom = document.getElementById(domId);
                if (!dom) return;
                var chart = echarts.init(dom, 'cyber');
                chart.setOption(optionBuilder(res.data));
            }
        });
    }

    window.refreshCharts = function() {
        var type = document.getElementById('chartLotteryType').value;
        loadChart('/index.php?action=chart_freq&lottery_type=' + type, 'freqChart', function(data) {
            return {
                tooltip: { trigger: 'axis' },
                grid: { top: 10, right: 20, bottom: 30, left: 40 },
                xAxis: { type: 'category', data: data.labels, axisLabel: { color: '#00F5FF', fontSize: 10 } },
                yAxis: { type: 'value', axisLabel: { color: '#00F5FF' } },
                series: [{ type: 'bar', data: data.values, itemStyle: { color: '#6E00FF' } }]
            };
        });
        loadChart('/index.php?action=chart_sum&lottery_type=' + type, 'sumChart', function(data) {
            return {
                tooltip: { trigger: 'axis' },
                grid: { top: 10, right: 20, bottom: 30, left: 40 },
                xAxis: { type: 'category', data: data.labels, axisLabel: { show: false } },
                yAxis: { type: 'value', axisLabel: { color: '#00F5FF' } },
                series: [{ type: 'line', data: data.values, smooth: true, lineStyle: { color: '#00FF9D' }, areaStyle: { color: 'rgba(0,255,157,0.1)' } }]
            };
        });
        loadChart('/index.php?action=chart_odd_even&lottery_type=' + type, 'oddEvenChart', function(data) {
            return {
                tooltip: { trigger: 'item' },
                series: [{
                    type: 'pie',
                    radius: ['40%', '70%'],
                    data: [
                        { value: data.odd, name: '奇数', itemStyle: { color: '#6E00FF' } },
                        { value: data.even, name: '偶数', itemStyle: { color: '#00F5FF' } }
                    ],
                    label: { color: '#B0C4DE' }
                }]
            };
        });
        loadChart('/index.php?action=chart_hot_cold&lottery_type=' + type, 'hotColdChart', function(data) {
            return {
                tooltip: { trigger: 'axis' },
                grid: { top: 10, right: 20, bottom: 30, left: 40 },
                xAxis: { type: 'category', data: data.labels, axisLabel: { color: '#00F5FF', fontSize: 10 } },
                yAxis: { type: 'value', axisLabel: { color: '#00F5FF' } },
                series: [
                    { type: 'bar', data: data.hot, name: '热号', itemStyle: { color: '#FF4D6D' } },
                    { type: 'bar', data: data.cold, name: '冷号', itemStyle: { color: '#00F5FF' } }
                ]
            };
        });
    };

    // 初始化
    refreshCharts();
})();
</script>

<?php require_once __DIR__ . '/../public/footer.php'; ?>
