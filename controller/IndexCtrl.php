<?php
/**
 * 【文件名：controller/IndexCtrl.php】
 * 首页、双色球、大乐透页面控制器
 */

class IndexCtrl {
    private PDO $db;
    private SystemConfig $configModel;
    private LotteryData $lotteryModel;

    public function __construct(PDO $db) {
        $this->db = $db;
        $this->configModel = new SystemConfig($db);
        $this->lotteryModel = new LotteryData($db);
    }

    public function dashboard(): void {
        $title = 'AI控制中心';
        $disclaimer = $this->configModel->get('disclaimer', '本系统仅用于历史开奖数据统计分析、数据可视化、模拟摇奖娱乐。');
        require __DIR__ . '/../view/home/dashboard.php';
    }

    public function dlt(): void {
        $title = '大乐透专区';
        $lotteryType = 'dlt';
        $disclaimer = $this->configModel->get('disclaimer');
        require __DIR__ . '/../view/home/dlt.php';
    }

    public function ssq(): void {
        $title = '双色球专区';
        $lotteryType = 'ssq';
        $disclaimer = $this->configModel->get('disclaimer');
        require __DIR__ . '/../view/home/ssq.php';
    }

    public function aiLab(): void {
        $title = '高级AI实验室';
        require __DIR__ . '/../view/home/ai_lab.php';
    }

    public function chartView(): void {
        $title = 'ECharts图表可视化中心';
        require __DIR__ . '/../view/home/chart_view.php';
    }

    public function drawSim(): void {
        $title = '摇奖模拟中心';
        require __DIR__ . '/../view/home/draw_sim.php';
    }

    public function collect(): void {
        $title = '收藏中心';
        require __DIR__ . '/../view/home/collect.php';
    }

    public function predictHistory(): void {
        $title = '预测历史';
        require __DIR__ . '/../view/home/predict_history.php';
    }

    public function systemSetting(): void {
        $title = '系统设置';
        $configs = $this->configModel->getAll();
        require __DIR__ . '/../view/home/system_setting.php';
    }
}
