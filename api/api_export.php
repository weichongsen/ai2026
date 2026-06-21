<?php
/**
 * 【文件名：api/api_export.php】
 * 数据导出API - 统一返回JSON
 */

require_once __DIR__ . '/../config/db_supabase.php';
require_once __DIR__ . '/../config/constant.php';
require_once __DIR__ . '/../config/session_init.php';
require_once __DIR__ . '/../model/LotteryData.php';
require_once __DIR__ . '/../model/Collect.php';
require_once __DIR__ . '/../model/PredictLog.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = getDbConnection();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['code' => 500, 'message' => '数据库连接失败']);
    exit;
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'collects':
        requireLogin();
        $collectModel = new Collect($db);
        $type = $_GET['lottery_type'] ?? null;
        $exports = $collectModel->getByUser(getCurrentUserId(), $type, 500, 0);
        echo json_encode(['code' => 0, 'data' => $exports]);
        break;

    case 'predict_logs':
        requireLogin();
        $logModel = new PredictLog($db);
        $type = $_GET['lottery_type'] ?? null;
        $exports = $logModel->getByUser(getCurrentUserId(), $type, 200, 0);
        echo json_encode(['code' => 0, 'data' => $exports]);
        break;

    case 'lottery_data':
        $lotteryModel = new LotteryData($db);
        $type = $_GET['lottery_type'] ?? 'ssq';
        $exports = $lotteryModel->getRecent($type, 500);
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="lottery_' . $type . '_' . date('Ymd') . '.json"');
        echo json_encode($exports, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        break;

    default:
        echo json_encode(['code' => 404, 'message' => 'API Action Not Found']);
}
