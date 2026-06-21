<?php
/**
 * 【文件名：api/api_predict.php】
 * AI预测API - 统一返回JSON
 */

require_once __DIR__ . '/../config/db_supabase.php';
require_once __DIR__ . '/../config/constant.php';
require_once __DIR__ . '/../config/session_init.php';
require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/../model/LotteryData.php';
require_once __DIR__ . '/../model/PredictLog.php';
require_once __DIR__ . '/../controller/AiPredictCtrl.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = getDbConnection();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['code' => 500, 'message' => '数据库连接失败']);
    exit;
}

$action = $_GET['action'] ?? 'predict';
$method = $_SERVER['REQUEST_METHOD'];
$ctrl = new AiPredictCtrl($db);

switch ($action) {
    case 'predict':
        if ($method !== 'POST') { echo json_encode(['code' => 405, 'message' => 'Method Not Allowed']); exit; }
        $ctrl->predict();
        break;

    case 'analysis':
        $ctrl->fullAnalysis();
        break;

    case 'scoring':
        $ctrl->scoring();
        break;

    case 'random_pick':
        require_once __DIR__ . '/../controller/DrawSimCtrl.php';
        $drawCtrl = new DrawSimCtrl($db);
        $drawCtrl->generate();
        break;

    default:
        echo json_encode(['code' => 404, 'message' => 'API Action Not Found']);
}
