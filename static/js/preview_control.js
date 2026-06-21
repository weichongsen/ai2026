/**
 * 【文件名：static/js/preview_control.js】
 * 全屏预览控制 - 页面缩略图加载、鼠标悬浮吸附效果
 */
(function() {
    'use strict';

    // 预览弹窗打开/关闭已在 preview_modal.php 中定义
    // 这里补充鼠标吸附效果

    function initMagneticEffect() {
        var cards = document.querySelectorAll('.preview-card, .quick-card, .strategy-card');
        cards.forEach(function(card) {
            card.addEventListener('mousemove', function(e) {
                var rect = this.getBoundingClientRect();
                var x = e.clientX - rect.left - rect.width / 2;
                var y = e.clientY - rect.top - rect.height / 2;
                var rotateX = (y / rect.height) * 8;
                var rotateY = -(x / rect.width) * 8;
                this.style.transform = 'scale(1.05) rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg)';
                this.style.transition = 'transform 0.1s ease-out';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1) rotateX(0) rotateY(0)';
                this.style.transition = 'transform 0.4s ease-out';
            });
        });
    }

    // HUD边框扫描线效果
    function initHudScanLines() {
        var cards = document.querySelectorAll('.cyber-card');
        cards.forEach(function(card) {
            card.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 0 20px rgba(0, 245, 255, 0.3), inset 0 0 20px rgba(0, 245, 255, 0.05)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.boxShadow = '0 0 10px rgba(0, 245, 255, 0.1), inset 0 0 10px rgba(0, 245, 255, 0.02)';
            });
        });
    }

    // 按钮霓虹跟踪
    function initNeonButtons() {
        var btns = document.querySelectorAll('.cyber-btn');
        btns.forEach(function(btn) {
            btn.addEventListener('mousemove', function(e) {
                var rect = this.getBoundingClientRect();
                var x = ((e.clientX - rect.left) / rect.width) * 100;
                var y = ((e.clientY - rect.top) / rect.height) * 100;
                this.style.setProperty('--mouse-x', x + '%');
                this.style.setProperty('--mouse-y', y + '%');
            });
        });
    }

    // DOM加载后初始化
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            initMagneticEffect();
            initHudScanLines();
            initNeonButtons();
        });
    } else {
        initMagneticEffect();
        initHudScanLines();
        initNeonButtons();
    }

    // MutationObserver 监听动态元素
    var observer = new MutationObserver(function() {
        initMagneticEffect();
        initHudScanLines();
        initNeonButtons();
    });
    observer.observe(document.body, { childList: true, subtree: true });
})();
