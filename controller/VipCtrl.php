<?php
/**
 * 【文件名：controller/VipCtrl.php】
 * VIP开通、权限校验控制器
 */

class VipCtrl {
    private PDO $db;
    private User $userModel;
    private VipRecord $vipRecordModel;

    public function __construct(PDO $db) {
        $this->db = $db;
        $this->userModel      = new User($db);
        $this->vipRecordModel = new VipRecord($db);
    }

    public function checkVipStatus(): void {
        header('Content-Type: application/json');
        requireLogin();

        $userId = getCurrentUserId();
        $isVip  = $this->userModel->checkVipValid($userId);
        $freeCount = $this->userModel->getFreePredictCount($userId);

        echo json_encode([
            'code' => 0,
            'data' => [
                'is_vip'         => $isVip,
                'free_count'     => $freeCount,
                'free_limit'     => FREE_PREDICT_LIMIT,
            ],
        ]);
    }

    public function getVipInfo(): void {
        header('Content-Type: application/json');
        requireLogin();

        echo json_encode([
            'code' => 0,
            'data' => [
                'monthly_price' => VIP_MONTHLY_PRICE,
                'yearly_price'  => VIP_YEARLY_PRICE,
                'free_limit'    => FREE_PREDICT_LIMIT,
            ],
        ]);
    }

    public function activateVip(): void {
        header('Content-Type: application/json');
        requireLogin();

        $userId = getCurrentUserId();
        $plan   = $_POST['plan'] ?? 'monthly';

        $days = $plan === 'yearly' ? 365 : 30;
        $amount = $plan === 'yearly' ? VIP_YEARLY_PRICE : VIP_MONTHLY_PRICE;
        $expireAt = date('Y-m-d H:i:s', strtotime("+{$days} days"));

        // 如果已有VIP且未过期，累加天数
        $user = $this->userModel->findById($userId);
        if ($user['is_vip'] && $user['vip_expire_at'] && strtotime($user['vip_expire_at']) > time()) {
            $expireAt = date('Y-m-d H:i:s', strtotime($user['vip_expire_at']) + ($days * 86400));
        }

        try {
            $this->db->beginTransaction();
            $this->userModel->updateVipStatus($userId, true, $expireAt);
            $this->vipRecordModel->create($userId, 'activate', $days, $amount, "开通{$plan}会员");
            $this->db->commit();

            $_SESSION['is_vip'] = true;

            echo json_encode([
                'code'    => 0,
                'message' => 'VIP开通成功',
                'data'    => ['expire_at' => $expireAt],
            ]);
        } catch (Exception $e) {
            $this->db->rollBack();
            echo json_encode(['code' => 500, 'message' => '开通失败，请重试']);
        }
    }

    public function getVipRecords(): void {
        header('Content-Type: application/json');
        requireLogin();

        $userId = getCurrentUserId();
        $records = $this->vipRecordModel->getByUser($userId);

        echo json_encode(['code' => 0, 'data' => $records]);
    }
}
