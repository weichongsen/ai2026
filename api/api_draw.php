<?php
/**
 * 【文件名：api/api_draw.php】
 * 摇奖模拟API - 统一返回JSON
 */

require_once __DIR__ . '/../config/db_supabase.php';
require_once __DIR__ . '/../config/constant.php';
require_once __DIR__ . '/../config/session_init.php';
require_once __DIR__ . '/../model/LotteryData.php';
require_once __DIR__ . '/../controller/DrawSimCtrl.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = getDbConnection();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['code' => 500, 'message' => '数据库连接失败']);
    exit;
}

$action = $_GET['action'] ?? 'generate';
$ctrl = new DrawSimCtrl($db);

switch ($action) {
    case 'generate':
        $ctrl->generate();
        break;

    case 'weighted_generate':
        $ctrl->weightedGenerate();
        break;

    default:
        echo json_encode(['code' => 404, 'message' => 'API Action Not Found']);
}
