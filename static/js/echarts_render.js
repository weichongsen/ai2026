/**
 * 【文件名：static/js/echarts_render.js】
 * ECharts 赛博朋克主题渲染工具
 * 统一图表初始化、主题色设置、响应式处理
 */
var EChartsRender = (function() {
    'use strict';

    var instances = {};
    var CYBER_THEME = {
        textColor: '#8899aa',
        axisLineColor: 'rgba(0, 245, 255, 0.15)',
        splitLineColor: 'rgba(0, 245, 255, 0.06)',
        colors: ['#00F5FF', '#6E00FF', '#00FF9D', '#FF4D6D', '#FFD700', '#FF8C00', '#00CED1', '#BA55D3'],
        fontSize: 11
    };

    function initChart(domId, options) {
        var dom = typeof domId === 'string' ? document.getElementById(domId) : domId;
        if (!dom) return null;

        if (instances[domId]) {
            instances[domId].dispose();
        }

        var chart = echarts.init(dom, 'dark');
        instances[domId] = chart;

        // 应用赛博主题
        var opt = applyCyberTheme(options || {});
        chart.setOption(opt);

        // 响应式
        var resizeHandler = function() {
            chart.resize();
        };
        window.addEventListener('resize', resizeHandler);

        // 存储清理函数
        chart._resizeHandler = resizeHandler;

        return chart;
    }

    function applyCyberTheme(options) {
        var theme = CYBER_THEME;

        // 全局颜色
        if (!options.color) options.color = theme.colors;

        // 文本样式
        if (!options.textStyle) options.textStyle = {};
        options.textStyle.color = options.textStyle.color || theme.textColor;

        return options;
    }

    /**
     * 创建频率折线图
     */
    function freqChart(domId, data) {
        return initChart(domId, {
            tooltip: {
                trigger: 'axis',
                backgroundColor: 'rgba(10, 20, 40, 0.92)',
                borderColor: 'rgba(0, 245, 255, 0.3)',
                textStyle: { color: '#c0d0e0', fontSize: 12 }
            },
            grid: { left: '3%', right: '4%', bottom: '3%', top: '8%', containLabel: true },
            xAxis: {
                type: 'category',
                data: data.xAxis || [],
                axisLabel: { color: '#8899aa', fontSize: 11 },
                axisLine: { lineStyle: { color: 'rgba(0, 245, 255, 0.2)' } }
            },
            yAxis: {
                type: 'value',
                axisLabel: { color: '#8899aa', fontSize: 11 },
                splitLine: { lineStyle: { color: 'rgba(0, 245, 255, 0.06)' } }
            },
            series: [{
                type: 'line',
                data: data.series || [],
                smooth: true,
                lineStyle: { width: 2, color: '#00F5FF' },
                areaStyle: { color: { type: 'linear', x: 0, y: 0, x2: 0, y2: 1, colorStops: [{ offset: 0, color: 'rgba(0, 245, 255, 0.25)' }, { offset: 1, color: 'rgba(0, 245, 255, 0.02)' }] } },
                itemStyle: { color: '#00F5FF' }
            }]
        });
    }

    /**
     * 创建和值柱状图
     */
    function sumChart(domId, data) {
        return initChart(domId, {
            tooltip: {
                trigger: 'axis',
                backgroundColor: 'rgba(10, 20, 40, 0.92)',
                borderColor: 'rgba(0, 245, 255, 0.3)',
                textStyle: { color: '#c0d0e0', fontSize: 12 }
            },
            grid: { left: '3%', right: '4%', bottom: '3%', top: '8%', containLabel: true },
            xAxis: {
                type: 'category',
                data: data.xAxis || [],
                axisLabel: { color: '#8899aa', fontSize: 11 }
            },
            yAxis: {
                type: 'value',
                axisLabel: { color: '#8899aa', fontSize: 11 }
            },
            series: [{
                type: 'bar',
                data: data.series || [],
                itemStyle: {
                    color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [
                        { offset: 0, color: '#00F5FF' },
                        { offset: 1, color: 'rgba(0, 245, 255, 0.1)' }
                    ]),
                    borderRadius: [4, 4, 0, 0]
                }
            }]
        });
    }

    /**
     * 创建奇偶分布饼图
     */
    function oddEvenChart(domId, data) {
        return initChart(domId, {
            tooltip: {
                trigger: 'item',
                backgroundColor: 'rgba(10, 20, 40, 0.92)',
                borderColor: 'rgba(0, 245, 255, 0.3)',
                textStyle: { color: '#c0d0e0' }
            },
            series: [{
                type: 'pie',
                radius: ['40%', '70%'],
                center: ['50%', '50%'],
                roseType: false,
                itemStyle: { borderRadius: 4, borderColor: '#0B1020', borderWidth: 2 },
                label: { color: '#8899aa' },
                data: data.series || [
                    { value: 0, name: '奇数', itemStyle: { color: '#6E00FF' } },
                    { value: 0, name: '偶数', itemStyle: { color: '#00FF9D' } }
                ],
                emphasis: {
                    label: { fontSize: 16, fontWeight: 'bold' },
                    itemStyle: { shadowBlur: 20, shadowColor: 'rgba(0, 245, 255, 0.5)' }
                }
            }]
        });
    }

    /**
     * 创建冷热号柱状图
     */
    function hotColdChart(domId, data) {
        return initChart(domId, {
            tooltip: {
                trigger: 'axis',
                backgroundColor: 'rgba(10, 20, 40, 0.92)',
                borderColor: 'rgba(0, 245, 255, 0.3)',
                textStyle: { color: '#c0d0e0' }
            },
            grid: { left: '3%', right: '4%', bottom: '3%', top: '8%', containLabel: true },
            xAxis: {
                type: 'category',
                data: data.xAxis || [],
                axisLabel: { color: '#8899aa', fontSize: 11 }
            },
            yAxis: {
                type: 'value',
                axisLabel: { color: '#8899aa', fontSize: 11 }
            },
            series: [{
                type: 'bar',
                data: (data.series || []).map(function(v) {
                    return {
                        value: v,
                        itemStyle: {
                            color: v >= (data.hotThreshold || 15) ? '#FF4D6D' : '#00FF9D'
                        }
                    };
                }),
                barWidth: '60%'
            }]
        });
    }

    /**
     * 销毁图表实例
     */
    function dispose(domId) {
        if (instances[domId]) {
            if (instances[domId]._resizeHandler) {
                window.removeEventListener('resize', instances[domId]._resizeHandler);
            }
            instances[domId].dispose();
            delete instances[domId];
        }
    }

    /**
     * 销毁所有
     */
    function disposeAll() {
        for (var key in instances) {
            if (instances.hasOwnProperty(key)) {
                dispose(key);
            }
        }
    }

    return {
        init: initChart,
        freqChart: freqChart,
        sumChart: sumChart,
        oddEvenChart: oddEvenChart,
        hotColdChart: hotColdChart,
        dispose: dispose,
        disposeAll: disposeAll
    };
})();
