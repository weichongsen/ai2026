<?php
/**
 * 【文件名：controller/AuthCtrl.php】
 * 登录注册控制器
 */

class AuthCtrl {
    private PDO $db;
    private User $userModel;

    public function __construct(PDO $db) {
        $this->db = $db;
        $this->userModel = new User($db);
    }

    public function showLogin(): void {
        $csrfToken = getCsrfToken();
        require __DIR__ . '/../view/auth/login.php';
    }

    public function showRegister(): void {
        $csrfToken = getCsrfToken();
        require __DIR__ . '/../view/auth/register.php';
    }

    public function login(): void {
        header('Content-Type: application/json');

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            echo json_encode(['code' => 400, 'message' => '用户名和密码不能为空']);
            return;
        }

        $user = $this->userModel->findByUsername($username);
        if (!$user) {
            $user = $this->userModel->findByEmail($username);
        }

        if (!$user || !password_verify($password, $user['password_hash'])) {
            echo json_encode(['code' => 401, 'message' => '用户名或密码错误']);
            return;
        }

        // 检查VIP过期
        if ($user['is_vip'] && $user['vip_expire_at'] && strtotime($user['vip_expire_at']) <= time()) {
            $this->userModel->updateVipStatus($user['id'], false, null);
            $user['is_vip'] = false;
        }

        setLoginSession($user);

        echo json_encode([
            'code'    => 0,
            'message' => '登录成功',
            'data'    => [
                'id'       => $user['id'],
                'username' => $user['username'],
                'role'     => $user['role'],
                'is_vip'   => $user['is_vip'],
            ],
        ]);
    }

    public function register(): void {
        header('Content-Type: application/json');

        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            echo json_encode(['code' => 400, 'message' => '所有字段必须填写']);
            return;
        }

        if (strlen($username) < 3 || strlen($username) > 50) {
            echo json_encode(['code' => 400, 'message' => '用户名长度3-50个字符']);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['code' => 400, 'message' => '邮箱格式不正确']);
            return;
        }

        if (strlen($password) < 6) {
            echo json_encode(['code' => 400, 'message' => '密码至少6位']);
            return;
        }

        if ($password !== $confirm) {
            echo json_encode(['code' => 400, 'message' => '两次密码不一致']);
            return;
        }

        if ($this->userModel->findByUsername($username)) {
            echo json_encode(['code' => 409, 'message' => '用户名已被注册']);
            return;
        }

        if ($this->userModel->findByEmail($email)) {
            echo json_encode(['code' => 409, 'message' => '邮箱已被注册']);
            return;
        }

        try {
            $userId = $this->userModel->create($username, $email, password_hash($password, PASSWORD_BCRYPT));
            $user = $this->userModel->findById($userId);
            setLoginSession($user);

            echo json_encode([
                'code'    => 0,
                'message' => '注册成功',
                'data'    => [
                    'id'       => $user['id'],
                    'username' => $user['username'],
                    'role'     => $user['role'],
                ],
            ]);
        } catch (Exception $e) {
            echo json_encode(['code' => 500, 'message' => '注册失败，请重试']);
        }
    }

    public function logout(): void {
        clearSession();
        header('Location: /index.php?action=login');
        exit;
    }

    public function checkAuth(): void {
        header('Content-Type: application/json');
        if (isLoggedIn()) {
            $user = $this->userModel->findById(getCurrentUserId());
            echo json_encode([
                'code' => 0,
                'data' => [
                    'logged_in' => true,
                    'id'        => $_SESSION['user_id'],
                    'username'  => $_SESSION['username'],
                    'role'      => $_SESSION['user_role'],
                    'is_vip'    => $_SESSION['is_vip'],
                ],
            ]);
        } else {
            echo json_encode(['code' => 0, 'data' => ['logged_in' => false]]);
        }
    }
}
