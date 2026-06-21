<?php
/**
 * 【文件名：controller/PreviewCtrl.php】
 * 全屏页面预览独立控制器
 */

class PreviewCtrl {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function fullPreview(): void {
        $title = '全屏预览 - AI彩票模拟预测系统';
        require __DIR__ . '/../view/preview/full_preview.php';
    }

    public function getPreviewPages(): void {
        header('Content-Type: application/json');

        $pages = [
            ['id' => 'login',       'name' => '登录页',       'url' => '/index.php?action=login'],
            ['id' => 'register',    'name' => '注册页',       'url' => '/index.php?action=register'],
            ['id' => 'dashboard',   'name' => 'AI控制中心',   'url' => '/index.php?action=dashboard'],
            ['id' => 'dlt',         'name' => '大乐透专区',   'url' => '/index.php?action=dlt'],
            ['id' => 'ssq',         'name' => '双色球专区',   'url' => '/index.php?action=ssq'],
            ['id' => 'ai_lab',      'name' => 'AI实验室',     'url' => '/index.php?action=ai_lab'],
            ['id' => 'chart_view',  'name' => '图表可视化',   'url' => '/index.php?action=chart_view'],
            ['id' => 'draw_sim',    'name' => '摇奖模拟',     'url' => '/index.php?action=draw_sim'],
            ['id' => 'collect',     'name' => '收藏中心',     'url' => '/index.php?action=collect'],
            ['id' => 'predict_history','name' => '预测历史',   'url' => '/index.php?action=predict_history'],
            ['id' => 'system_setting','name' => '系统设置',    'url' => '/index.php?action=system_setting'],
        ];

        if (isAdmin()) {
            $pages[] = ['id' => 'admin', 'name' => '管理员后台', 'url' => '/index.php?action=admin'];
        }

        echo json_encode(['code' => 0, 'data' => $pages]);
    }
}
