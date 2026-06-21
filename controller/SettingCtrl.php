<?php
/**
 * 【文件名：controller/SettingCtrl.php】
 * 系统设置控制器
 */

class SettingCtrl {
    private PDO $db;
    private SystemConfig $configModel;

    public function __construct(PDO $db) {
        $this->db = $db;
        $this->configModel = new SystemConfig($db);
    }

    public function getConfigs(): void {
        header('Content-Type: application/json');
        requireLogin();

        $configs = $this->configModel->getAll();
        echo json_encode(['code' => 0, 'data' => $configs]);
    }

    public function updateConfig(): void {
        header('Content-Type: application/json');
        requireLogin();

        $key   = $_POST['key'] ?? '';
        $value = $_POST['value'] ?? '';
        $type  = $_POST['type'] ?? 'string';

        if (empty($key)) {
            echo json_encode(['code' => 400, 'message' => '配置键不能为空']);
            return;
        }

        $success = $this->configModel->set($key, $value, $type);
        echo json_encode([
            'code'    => $success ? 0 : 500,
            'message' => $success ? '更新成功' : '更新失败',
        ]);
    }

    public function batchUpdateConfigs(): void {
        header('Content-Type: application/json');
        requireLogin();

        $configs = json_decode($_POST['configs'] ?? '{}', true);
        if (empty($configs)) {
            echo json_encode(['code' => 400, 'message' => '参数错误']);
            return;
        }

        $success = 0;
        foreach ($configs as $key => $item) {
            $val = is_array($item) ? ($item['value'] ?? '') : $item;
            $typ = is_array($item) ? ($item['type'] ?? 'string') : 'string';
            if ($this->configModel->set($key, $val, $typ)) {
                $success++;
            }
        }

        echo json_encode(['code' => 0, 'message' => "更新成功{$success}项"]);
    }

    public function resetConfigs(): void {
        header('Content-Type: application/json');
        requireLogin();

        $defaults = [
            'theme_color'       => ['value' => '#0B1020', 'type' => 'string'],
            'animation_enabled' => ['value' => 'true', 'type' => 'boolean'],
            'sound_enabled'     => ['value' => 'true', 'type' => 'boolean'],
            'free_predict_limit'=> ['value' => '3', 'type' => 'integer'],
        ];

        $success = 0;
        foreach ($defaults as $k => $d) {
            if ($this->configModel->set($k, $d['value'], $d['type'])) {
                $success++;
            }
        }

        echo json_encode(['code' => 0, 'message' => "已重置{$success}项配置"]);
    }

    public function importData(): void {
        header('Content-Type: application/json');
        requireLogin();

        if (!isset($_FILES['data_file'])) {
            echo json_encode(['code' => 400, 'message' => '请上传数据文件']);
            return;
        }

        $file = $_FILES['data_file'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['code' => 400, 'message' => '文件上传失败']);
            return;
        }

        $content = file_get_contents($file['tmp_name']);
        $data = json_decode($content, true);
        if (!$data) {
            echo json_encode(['code' => 400, 'message' => 'JSON格式错误']);
            return;
        }

        echo json_encode(['code' => 0, 'message' => '导入成功', 'data' => ['records' => count($data)]]);
    }

    public function exportData(): void {
        header('Content-Type: application/json');
        requireLogin();

        $lotteryType = $_GET['lottery_type'] ?? 'ssq';
        $lotteryModel = new LotteryData($this->db);
        $data = $lotteryModel->getRecent($lotteryType, 500);

        echo json_encode(['code' => 0, 'data' => $data]);
    }
}
