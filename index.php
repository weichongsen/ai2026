<?php
/**
 * 【文件名：index.php】
 * 赛博朋克AI彩票预测专家 Pro Max - 主入口（单入口路由）
 * 部署：Railway PHP环境，通过 Procfile 启动
 */

// 基础配置加载
require_once __DIR__ . '/config/db_supabase.php';
require_once __DIR__ . '/config/constant.php';
require_once __DIR__ . '/config/session_init.php';

// 自动加载 Model 层
spl_autoload_register(function ($class) {
    $modelPath = __DIR__ . '/model/' . $class . '.php';
    if (file_exists($modelPath)) {
        require_once $modelPath;
    }
});

// 定义全局辅助函数
function getCurrentUserId(): int {
    return $_SESSION['user_id'] ?? 0;
}
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0;
}
function isAdmin(): bool {
    return ($_SESSION['user_role'] ?? '') === 'admin';
}
function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Content-Type: application/json');
        echo json_encode(['code' => 401, 'message' => '请先登录']);
        exit;
    }
}
function requireAdmin(): void {
    if (!isAdmin()) {
        header('Content-Type: application/json');
        echo json_encode(['code' => 403, 'message' => '无权限']);
        exit;
    }
}
function setLoginSession(array $user): void {
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['username']  = $user['username'];
    $_SESSION['user_role'] = $user['role'] ?? 'user';
    $_SESSION['is_vip']    = $user['is_vip'] ?? false;
}
function clearSession(): void {
    session_unset();
    session_destroy();
}

// 路由动作
$action = $_GET['action'] ?? (isLoggedIn() ? 'dashboard' : 'login');

try {
    $db = getDbConnection();
} catch (Exception $e) {
    http_response_code(500);
    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>系统错误</title></head><body style="background:#0B1020;color:#00F5FF;text-align:center;padding-top:100px;font-family:monospace;">';
    echo '<h1>&#9763; 系统离线</h1><p>数据库连接失败。请确认 Supabase 连接信息已正确配置到 Railway 环境变量。</p>';
    echo '</body></html>';
    exit;
}

// Controller 懒加载
$controllers = [];

function getController(string $name): object {
    global $controllers, $db;
    if (!isset($controllers[$name])) {
        $path = __DIR__ . '/controller/' . $name . '.php';
        if (file_exists($path)) require_once $path;
        $controllers[$name] = new $name($db);
    }
    return $controllers[$name];
}

// 路由映射
switch ($action) {
    // ========== 认证 ==========
    case 'login':
        include __DIR__ . '/view/auth/login.php';
        break;

    case 'register':
        include __DIR__ . '/view/auth/register.php';
        break;

    case 'logout':
        clearSession();
        header('Location: /index.php?action=login');
        exit;

    case 'activate_vip':
        getController('VipCtrl')->activateVip();
        break;

    // ========== 主页 ==========
    case 'dashboard':
        include __DIR__ . '/view/home/dashboard.php';
        break;

    case 'dlt':
        include __DIR__ . '/view/home/dlt.php';
        break;

    case 'ssq':
        include __DIR__ . '/view/home/ssq.php';
        break;

    case 'ai_lab':
        include __DIR__ . '/view/home/ai_lab.php';
        break;

    case 'chart_view':
        include __DIR__ . '/view/home/chart_view.php';
        break;

    case 'draw_sim':
        include __DIR__ . '/view/home/draw_sim.php';
        break;

    case 'collect':
        include __DIR__ . '/view/home/collect.php';
        break;

    case 'predict_history':
        include __DIR__ . '/view/home/predict_history.php';
        break;

    case 'system_setting':
        include __DIR__ . '/view/home/system_setting.php';
        break;

    // ========== 收藏API ==========
    case 'list_collect':
        getController('CollectCtrl')->listCollects();
        break;

    case 'add_collect':
        getController('CollectCtrl')->addCollect();
        break;

    case 'delete_collect':
        getController('CollectCtrl')->deleteCollect();
        break;

    case 'batch_delete_collect':
        getController('CollectCtrl')->batchDeleteCollect();
        break;

    case 'search_collect':
        getController('CollectCtrl')->searchCollect();
        break;

    // ========== 预测日志API ==========
    case 'list_predict_logs':
        getController('CollectCtrl')->listPredictLogs();
        break;

    case 'delete_predict_log':
        getController('CollectCtrl')->deletePredictLog();
        break;

    case 'batch_delete_predict_log':
        getController('CollectCtrl')->batchDeletePredictLog();
        break;

    // ========== 配置API ==========
    case 'get_configs':
        getController('SettingCtrl')->getConfigs();
        break;

    case 'update_config':
        getController('SettingCtrl')->updateConfig();
        break;

    case 'batch_update_configs':
        getController('SettingCtrl')->batchUpdateConfigs();
        break;

    case 'reset_configs':
        getController('SettingCtrl')->resetConfigs();
        break;

    case 'import_data':
        getController('SettingCtrl')->importData();
        break;

    // ========== 图表API ==========
    case 'chart_freq':
        getController('ChartCtrl')->freqChart();
        break;

    case 'chart_sum':
        getController('ChartCtrl')->sumChart();
        break;

    case 'chart_odd_even':
        getController('ChartCtrl')->oddEvenChart();
        break;

    case 'chart_hot_cold':
        getController('ChartCtrl')->hotColdChart();
        break;

    // ========== 预览 ==========
    case 'preview_pages':
        getController('PreviewCtrl')->getPreviewPages();
        break;

    case 'full_preview':
        getController('PreviewCtrl')->fullPreview();
        break;

    // ========== 管理员 ==========
    case 'admin':
        getController('AdminCtrl')->dashboard();
        break;

    case 'admin_user_manage':
        getController('AdminCtrl')->userManage();
        break;

    case 'admin_lottery_data_mgr':
        getController('AdminCtrl')->lotteryDataMgr();
        break;

    case 'admin_audio_mgr':
        getController('AdminCtrl')->audioMgr();
        break;

    case 'admin_data_export':
        getController('AdminCtrl')->dataExport();
        break;

    default:
        http_response_code(404);
        include __DIR__ . '/view/auth/login.php';
        break;
}
