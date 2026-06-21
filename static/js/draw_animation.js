/**
 * 【文件名：static/js/draw_animation.js】
 * 摇奖机滚筒动画：3秒旋转 + 4秒定格揭示
 * Web Audio API 音效 + Canvas 滚筒动画
 */
var DrawAnimation = (function() {
    'use strict';

    var animating = false;
    var audioCtx = null;

    function getAudioCtx() {
        if (!audioCtx) {
            audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        }
        return audioCtx;
    }

    /**
     * 播放音效
     */
    function playSound(type, duration) {
        var ctx = getAudioCtx();
        var osc, gain;
        duration = duration || 0.3;

        switch (type) {
            case 'rotate':
                osc = ctx.createOscillator();
                gain = ctx.createGain();
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(120, ctx.currentTime);
                osc.frequency.linearRampToValueAtTime(200, ctx.currentTime + duration / 2);
                osc.frequency.linearRampToValueAtTime(80, ctx.currentTime + duration);
                gain.gain.setValueAtTime(0.04, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + duration);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + duration);
                break;

            case 'pop':
                osc = ctx.createOscillator();
                gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(600, ctx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(80, ctx.currentTime + 0.08);
                gain.gain.setValueAtTime(0.15, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.12);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + 0.12);
                break;

            case 'reveal':
                osc = ctx.createOscillator();
                gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(300, ctx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(1200, ctx.currentTime + 0.4);
                gain.gain.setValueAtTime(0.08, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.5);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + 0.5);
                break;
        }
    }

    /**
     * 启动摇奖动画
     * @param {string} containerSelector - 滚筒容器选择器
     * @param {Array} finalNumbers - 最终号码 [{type:'front'|'back', value:Number}, ...]
     * @param {Function} onComplete - 动画完成回调
     */
    function startDraw(containerSelector, finalNumbers, onComplete) {
        if (animating) return false;
        animating = true;

        var container = document.querySelector(containerSelector);
        if (!container) {
            animating = false;
            return false;
        }

        // 清空
        container.innerHTML = '';

        // 创建占位球
        var totalBalls = finalNumbers.length;
        var ballElements = [];

        for (var i = 0; i < totalBalls; i++) {
            var ball = document.createElement('div');
            ball.className = 'draw-ball ' + finalNumbers[i].type;
            ball.textContent = '--';
            ball.style.animationDelay = '0s';
            container.appendChild(ball);
            ballElements.push(ball);
        }

        // 旋转阶段：3秒内数字快速变化
        var rotateStart = Date.now();
        var rotateDuration = 3000;

        function rotatePhase() {
            var elapsed = Date.now() - rotateStart;
            if (elapsed >= rotateDuration) {
                // 进入定格揭示阶段
                playSound('reveal', 0.5);
                revealPhase();
                return;
            }

            // 随机显示数字
            ballElements.forEach(function(ball, idx) {
                var max = finalNumbers[idx].type === 'front' ? 35 : 12;
                ball.textContent = String(Math.floor(Math.random() * max) + 1).padStart(2, '0');
            });

            // 播放旋转音效（间隔播放）
            if (elapsed % 400 < 20) {
                playSound('rotate', 0.2);
            }

            requestAnimationFrame(rotatePhase);
        }

        // 定格揭示阶段：4秒逐个揭示最终号码
        function revealPhase() {
            var revealIndex = 0;
            var interval = Math.min(4000 / totalBalls, 600);

            function nextBall() {
                if (revealIndex >= totalBalls) {
                    // 全部揭示完成
                    animating = false;
                    playSound('pop', 0.12);
                    if (onComplete) onComplete(finalNumbers);
                    return;
                }

                var ball = ballElements[revealIndex];
                ball.textContent = String(finalNumbers[revealIndex].value).padStart(2, '0');
                ball.style.animation = 'none';
                ball.offsetHeight; // 强制回流
                ball.style.animation = 'roll-ball 0.6s ease-out';

                playSound('pop', 0.12);

                revealIndex++;
                setTimeout(nextBall, interval);
            }

            nextBall();
        }

        requestAnimationFrame(rotatePhase);
        return true;
    }

    return {
        start: startDraw,
        isAnimating: function() { return animating; }
    };
})();
