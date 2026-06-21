<?php
/**
 * 【文件名：api/api_user.php】
 * 用户相关API - 统一返回JSON
 */

require_once __DIR__ . '/../config/db_supabase.php';
require_once __DIR__ . '/../config/constant.php';
require_once __DIR__ . '/../config/session_init.php';
require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/../model/VipRecord.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    $db = getDbConnection();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['code' => 500, 'message' => '数据库连接失败']);
    exit;
}

$userModel = new User($db);
$vipRecordModel = new VipRecord($db);

switch ($action) {
    case 'login':
        if ($method !== 'POST') { echo json_encode(['code' => 405, 'message' => 'Method Not Allowed']); exit; }
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        if (empty($username) || empty($password)) {
            echo json_encode(['code' => 400, 'message' => '用户名和密码不能为空']);
            exit;
        }
        $user = $userModel->findByUsername($username);
        if (!$user) $user = $userModel->findByEmail($username);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            echo json_encode(['code' => 401, 'message' => '用户名或密码错误']);
            exit;
        }
        if ($user['is_vip'] && $user['vip_expire_at'] && strtotime($user['vip_expire_at']) <= time()) {
            $userModel->updateVipStatus($user['id'], false, null);
            $user['is_vip'] = false;
        }
        setLoginSession($user);
        echo json_encode([
            'code' => 0, 'message' => '登录成功',
            'data' => ['id' => $user['id'], 'username' => $user['username'], 'role' => $user['role'], 'is_vip' => $user['is_vip']],
        ]);
        break;

    case 'register':
        if ($method !== 'POST') { echo json_encode(['code' => 405, 'message' => 'Method Not Allowed']); exit; }
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        if (empty($username) || empty($email) || empty($password)) {
            echo json_encode(['code' => 400, 'message' => '所有字段必须填写']); exit;
        }
        if (strlen($username) < 3 || strlen($username) > 50) {
            echo json_encode(['code' => 400, 'message' => '用户名长度3-50个字符']); exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['code' => 400, 'message' => '邮箱格式不正确']); exit;
        }
        if (strlen($password) < 6) {
            echo json_encode(['code' => 400, 'message' => '密码至少6位']); exit;
        }
        if ($password !== $confirm) {
            echo json_encode(['code' => 400, 'message' => '两次密码不一致']); exit;
        }
        if ($userModel->findByUsername($username)) {
            echo json_encode(['code' => 409, 'message' => '用户名已被注册']); exit;
        }
        if ($userModel->findByEmail($email)) {
            echo json_encode(['code' => 409, 'message' => '邮箱已被注册']); exit;
        }
        $userId = $userModel->create($username, $email, password_hash($password, PASSWORD_BCRYPT));
        $newUser = $userModel->findById($userId);
        setLoginSession($newUser);
        echo json_encode([
            'code' => 0, 'message' => '注册成功',
            'data' => ['id' => $newUser['id'], 'username' => $newUser['username'], 'role' => $newUser['role']],
        ]);
        break;

    case 'logout':
        clearSession();
        echo json_encode(['code' => 0, 'message' => '已退出']);
        break;

    case 'check_auth':
        if (isLoggedIn()) {
            $u = $userModel->findById(getCurrentUserId());
            echo json_encode(['code' => 0, 'data' => [
                'logged_in' => true, 'id' => $_SESSION['user_id'], 'username' => $_SESSION['username'],
                'role' => $_SESSION['user_role'], 'is_vip' => $_SESSION['is_vip'],
            ]]);
        } else {
            echo json_encode(['code' => 0, 'data' => ['logged_in' => false]]);
        }
        break;

    case 'profile':
        requireLogin();
        $u = $userModel->findById(getCurrentUserId());
        echo json_encode(['code' => 0, 'data' => [
            'id' => $u['id'], 'username' => $u['username'], 'email' => $u['email'],
            'is_vip' => $u['is_vip'], 'role' => $u['role'], 'avatar_url' => $u['avatar_url'],
            'created_at' => $u['created_at'],
        ]]);
        break;

    case 'update_profile':
        requireLogin();
        if ($method !== 'POST') { echo json_encode(['code' => 405, 'message' => 'Method Not Allowed']); exit; }
        $data = [];
        if (isset($_POST['username'])) $data['username'] = trim($_POST['username']);
        if (isset($_POST['email'])) $data['email'] = trim($_POST['email']);
        if (isset($_POST['avatar_url'])) $data['avatar_url'] = trim($_POST['avatar_url']);
        if (empty($data)) { echo json_encode(['code' => 400, 'message' => '无更新数据']); exit; }
        $success = $userModel->updateProfile(getCurrentUserId(), $data);
        echo json_encode(['code' => $success ? 0 : 500, 'message' => $success ? '更新成功' : '更新失败']);
        break;

    default:
        echo json_encode(['code' => 404, 'message' => 'API Action Not Found']);
}
