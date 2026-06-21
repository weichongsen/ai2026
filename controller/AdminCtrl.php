<?php
/**
 * 【文件名：controller/AdminCtrl.php】
 * 管理员后台控制器
 */

class AdminCtrl {
    private PDO $db;
    private User $userModel;
    private LotteryData $lotteryModel;
    private VipRecord $vipRecordModel;
    private Admin $adminModel;
    private SystemConfig $configModel;

    public function __construct(PDO $db) {
        $this->db = $db;
        $this->userModel       = new User($db);
        $this->lotteryModel    = new LotteryData($db);
        $this->vipRecordModel  = new VipRecord($db);
        $this->adminModel      = new Admin($db);
        $this->configModel     = new SystemConfig($db);
    }

    public function dashboard(): void {
        requireAdmin();
        $stats = $this->adminModel->getStats();
        $title = '管理员后台';
        require __DIR__ . '/../view/admin/admin_dash.php';
    }

    public function userManage(): void {
        requireAdmin();
        $title = '用户管理';
        require __DIR__ . '/../view/admin/user_manage.php';
    }

    public function lotteryDataMgr(): void {
        requireAdmin();
        $title = '开奖数据管理';
        require __DIR__ . '/../view/admin/lottery_data_mgr.php';
    }

    public function audioMgr(): void {
        requireAdmin();
        $title = '音效管理';
        require __DIR__ . '/../view/admin/audio_mgr.php';
    }

    public function dataExport(): void {
        requireAdmin();
        $title = '数据导出';
        require __DIR__ . '/../view/admin/data_export.php';
    }

    // ========== API ==========

    public function getStats(): void {
        header('Content-Type: application/json');
        requireAdmin();

        echo json_encode(['code' => 0, 'data' => $this->adminModel->getStats()]);
    }

    public function getUsers(): void {
        header('Content-Type: application/json');
        requireAdmin();

        $page   = max(1, (int)($_GET['page'] ?? 1));
        $limit  = 20;
        $offset = ($page - 1) * $limit;

        $users = $this->userModel->getAllUsers($limit, $offset);
        $total = $this->userModel->countUsers();

        echo json_encode([
            'code' => 0,
            'data' => ['list' => $users, 'total' => $total, 'page' => $page, 'pageSize' => $limit],
        ]);
    }

    public function updateUserVip(): void {
        header('Content-Type: application/json');
        requireAdmin();

        $userId   = (int)($_POST['user_id'] ?? 0);
        $isVip    = ($_POST['is_vip'] ?? 'false') === 'true';
        $planDays = (int)($_POST['plan_days'] ?? 30);

        if ($userId <= 0) {
            echo json_encode(['code' => 400, 'message' => '参数错误']);
            return;
        }

        $expireAt = $isVip ? date('Y-m-d H:i:s', strtotime("+{$planDays} days")) : null;
        $this->userModel->updateVipStatus($userId, $isVip, $expireAt);

        if ($isVip) {
            $this->vipRecordModel->create($userId, 'admin_activate', $planDays, 0, '管理员手动开通');
        } else {
            $this->vipRecordModel->create($userId, 'admin_cancel', 0, 0, '管理员取消VIP');
        }

        $this->adminModel->logAction(getCurrentUserId(), 'update_user_vip', 'user', $userId, "is_vip=$isVip");

        echo json_encode(['code' => 0, 'message' => '操作成功']);
    }

    public function addLotteryData(): void {
        header('Content-Type: application/json');
        requireAdmin();

        $type      = $_POST['lottery_type'] ?? 'ssq';
        $period    = $_POST['period']      ?? '';
        $drawDate  = $_POST['draw_date']   ?? '';
        $redBalls  = json_decode($_POST['red_balls'] ?? '[]', true);
        $blueBalls = json_decode($_POST['blue_balls'] ?? '[]', true);
        $poolAmount= (float)($_POST['pool_amount'] ?? 0);

        if (empty($period) || empty($drawDate) || empty($redBalls)) {
            echo json_encode(['code' => 400, 'message' => '参数不完整']);
            return;
        }

        try {
            $id = $this->lotteryModel->insert($type, $period, $drawDate, $redBalls, $blueBalls, $poolAmount);
            if ($id > 0) {
                $this->adminModel->logAction(getCurrentUserId(), 'add_lottery_data', 'lottery', $id, $period);
            }
            echo json_encode(['code' => 0, 'message' => $id > 0 ? '添加成功' : '已存在', 'data' => ['id' => $id]]);
        } catch (Exception $e) {
            echo json_encode(['code' => 500, 'message' => '添加失败']);
        }
    }

    public function updateLotteryData(): void {
        header('Content-Type: application/json');
        requireAdmin();

        $id        = (int)($_POST['id'] ?? 0);
        $period    = $_POST['period']      ?? '';
        $drawDate  = $_POST['draw_date']   ?? '';
        $redBalls  = json_decode($_POST['red_balls'] ?? '[]', true);
        $blueBalls = json_decode($_POST['blue_balls'] ?? '[]', true);
        $poolAmount= (float)($_POST['pool_amount'] ?? 0);

        if ($id <= 0) {
            echo json_encode(['code' => 400, 'message' => '参数错误']);
            return;
        }

        $success = $this->lotteryModel->update($id, $period, $drawDate, $redBalls, $blueBalls, $poolAmount);
        if ($success) {
            $this->adminModel->logAction(getCurrentUserId(), 'update_lottery_data', 'lottery', $id, $period);
        }
        echo json_encode(['code' => $success ? 0 : 500, 'message' => $success ? '更新成功' : '更新失败']);
    }

    public function deleteLotteryData(): void {
        header('Content-Type: application/json');
        requireAdmin();

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['code' => 400, 'message' => '参数错误']);
            return;
        }

        $success = $this->lotteryModel->delete($id);
        if ($success) {
            $this->adminModel->logAction(getCurrentUserId(), 'delete_lottery_data', 'lottery', $id);
        }
        echo json_encode(['code' => $success ? 0 : 500, 'message' => $success ? '删除成功' : '删除失败']);
    }

    public function bulkImportLottery(): void {
        header('Content-Type: application/json');
        requireAdmin();

        $records = json_decode($_POST['records'] ?? '[]', true);
        if (empty($records)) {
            echo json_encode(['code' => 400, 'message' => '数据为空']);
            return;
        }

        try {
            $count = $this->lotteryModel->bulkInsert($records);
            $this->adminModel->logAction(getCurrentUserId(), 'bulk_import', 'lottery', 0, "导入{$count}条");
            echo json_encode(['code' => 0, 'message' => "成功导入{$count}条"]);
        } catch (Exception $e) {
            echo json_encode(['code' => 500, 'message' => '导入失败']);
        }
    }

    public function getLotteryDataList(): void {
        header('Content-Type: application/json');
        requireAdmin();

        $type   = $_GET['lottery_type'] ?? 'ssq';
        $page   = max(1, (int)($_GET['page'] ?? 1));
        $limit  = 20;
        $offset = ($page - 1) * $limit;

        $rows  = $this->lotteryModel->getByType($type, $limit, $offset);
        $total = $this->lotteryModel->countByType($type);

        echo json_encode([
            'code' => 0,
            'data' => ['list' => $rows, 'total' => $total, 'page' => $page, 'pageSize' => $limit],
        ]);
    }

    public function getVipRecordsAll(): void {
        header('Content-Type: application/json');
        requireAdmin();

        $page   = max(1, (int)($_GET['page'] ?? 1));
        $limit  = 20;
        $offset = ($page - 1) * $limit;

        $rows  = $this->vipRecordModel->getAll($limit, $offset);
        $total = $this->vipRecordModel->countAll();

        echo json_encode([
            'code' => 0,
            'data' => ['list' => $rows, 'total' => $total],
        ]);
    }

    public function getAdminLogs(): void {
        header('Content-Type: application/json');
        requireAdmin();

        $page   = max(1, (int)($_GET['page'] ?? 1));
        $limit  = 20;
        $offset = ($page - 1) * $limit;

        $rows  = $this->adminModel->getLogs($limit, $offset);
        $total = $this->adminModel->countLogs();

        echo json_encode([
            'code' => 0,
            'data' => ['list' => $rows, 'total' => $total],
        ]);
    }
}
