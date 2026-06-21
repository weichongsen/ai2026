<!-- VIP开通弹窗模板 -->
<div class="cyber-modal-overlay" id="vipModal" style="display:none;">
    <div class="cyber-modal vip-modal">
        <div class="modal-header">
            <h2 class="modal-title neon-text-blue">&#9813; VIP会员开通</h2>
            <button class="modal-close" onclick="closeVipModal()">&#10005;</button>
        </div>
        <div class="modal-body">
            <div class="vip-plans">
                <div class="vip-plan-card" data-plan="monthly">
                    <div class="plan-header">
                        <span class="plan-badge">月度会员</span>
                    </div>
                    <div class="plan-price">
                        <span class="price-symbol">&yen;</span>
                        <span class="price-value">29.90</span>
                        <span class="price-period">/月</span>
                    </div>
                    <ul class="plan-features">
                        <li>&#10003; 无限次AI预测</li>
                        <li>&#10003; 全部策略解锁</li>
                        <li>&#10003; 多组预测(1/5/10组)</li>
                        <li>&#10003; 高级AI实验室</li>
                    </ul>
                    <button class="plan-btn" onclick="activateVip('monthly')">立即开通</button>
                </div>
                <div class="vip-plan-card featured" data-plan="yearly">
                    <div class="plan-header">
                        <span class="plan-badge">年度会员</span>
                        <span class="plan-discount">省83%</span>
                    </div>
                    <div class="plan-price">
                        <span class="price-symbol">&yen;</span>
                        <span class="price-value">299.00</span>
                        <span class="price-period">/年</span>
                    </div>
                    <ul class="plan-features">
                        <li>&#10003; 全部月度权益</li>
                        <li>&#10003; 优先支持</li>
                        <li>&#10003; 专属数据导出</li>
                        <li>&#10003; 年度报告</li>
                    </ul>
                    <button class="plan-btn featured-btn" onclick="activateVip('yearly')">立即开通</button>
                </div>
            </div>
            <p class="vip-note">* 本系统为研究演示用途，VIP仅供体验全部功能</p>
        </div>
    </div>
</div>

<script>
function openVipModal() {
    document.getElementById('vipModal').style.display = 'flex';
}
function closeVipModal() {
    document.getElementById('vipModal').style.display = 'none';
}
function activateVip(plan) {
    Ajax.post('/api/api_predict.php?action=check_vip', {}, function() {}); // placeholder
    Ajax.post('/index.php?action=activate_vip', {plan: plan}, function(res) {
        if (res.code === 0) {
            alert('VIP开通成功!');
            document.getElementById('vipBadge').className = 'nav-vip-badge vip-active';
            document.getElementById('vipBadge').innerHTML = '&#9813; VIP';
            closeVipModal();
            location.reload();
        } else {
            alert(res.message || '开通失败');
        }
    });
}
document.getElementById('vipBadge')?.addEventListener('click', function() {
    if (!this.classList.contains('vip-active')) {
        openVipModal();
    }
});
</script>
