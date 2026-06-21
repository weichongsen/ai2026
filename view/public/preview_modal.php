<!-- 全屏预览弹窗容器 -->
<div class="cyber-modal-overlay" id="previewModal" style="display:none;">
    <div class="cyber-modal preview-modal">
        <div class="modal-header">
            <h2 class="modal-title neon-text-blue">&#128065; 页面预览</h2>
            <button class="modal-close" onclick="closePreview()">&#10005;</button>
        </div>
        <div class="modal-body">
            <div class="preview-grid" id="previewGrid">
                <div class="preview-loading">加载预览中...</div>
            </div>
        </div>
    </div>
</div>

<script>
function openPreview() {
    document.getElementById('previewModal').style.display = 'flex';
    loadPreviewPages();
}
function closePreview() {
    document.getElementById('previewModal').style.display = 'none';
}
function loadPreviewPages() {
    Ajax.get('/index.php?action=preview_pages', function(res) {
        if (res.code === 0) {
            var grid = document.getElementById('previewGrid');
            var html = '';
            res.data.forEach(function(page) {
                html += '<div class="preview-card" onclick="navigateTo(\'' + page.url + '\')">';
                html += '<div class="preview-frame">';
                html += '<iframe src="' + page.url + '" sandbox="allow-scripts allow-same-origin" loading="lazy"></iframe>';
                html += '</div>';
                html += '<div class="preview-label">' + page.name + '</div>';
                html += '</div>';
            });
            grid.innerHTML = html;
        }
    });
}
function navigateTo(url) {
    window.location.href = url;
}
document.getElementById('btnPreview')?.addEventListener('click', openPreview);
</script>
