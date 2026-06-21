<?php
/**
 * 【文件名：api/api_admin.php】
 * 管理员API - 统一返回JSON
 */

require_once __DIR__ . '/../config/db_supabase.php';
require_once __DIR__ . '/../config/constant.php';
require_once __DIR__ . '/../config/session_init.php';
require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/../model/LotteryData.php';
require_once __DIR__ . '/../model/VipRecord.php';
require_once __DIR__ . '/../model/Admin.php';
require_once __DIR__ . '/../model/SystemConfig.php';
require_once __DIR__ . '/../controller/AdminCtrl.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = getDbConnection();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['code' => 500, 'message' => '数据库连接失败']);
    exit;
}

$action = $_GET['action'] ?? '';
$ctrl = new AdminCtrl($db);

switch ($action) {
    case 'stats':
        $ctrl->getStats();
        break;

    case 'users':
        $ctrl->getUsers();
        break;

    case 'update_user_vip':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['code' => 405, 'message' => 'Method Not Allowed']); exit; }
        $ctrl->updateUserVip();
        break;

    case 'add_lottery_data':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['code' => 405, 'message' => 'Method Not Allowed']); exit; }
        $ctrl->addLotteryData();
        break;

    case 'update_lottery_data':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['code' => 405, 'message' => 'Method Not Allowed']); exit; }
        $ctrl->updateLotteryData();
        break;

    case 'delete_lottery_data':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['code' => 405, 'message' => 'Method Not Allowed']); exit; }
        $ctrl->deleteLotteryData();
        break;

    case 'lottery_list':
        $ctrl->getLotteryDataList();
        break;

    case 'bulk_import':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['code' => 405, 'message' => 'Method Not Allowed']); exit; }
        $ctrl->bulkImportLottery();
        break;

    case 'vip_records':
        $ctrl->getVipRecordsAll();
        break;

    case 'admin_logs':
        $ctrl->getAdminLogs();
        break;

    default:
        echo json_encode(['code' => 404, 'message' => 'API Action Not Found']);
}
