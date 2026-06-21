<?php
/**
 * 【文件名：controller/CollectCtrl.php】
 * 收藏&预测历史控制器
 */

class CollectCtrl {
    private PDO $db;
    private Collect $collectModel;
    private PredictLog $predictLogModel;

    public function __construct(PDO $db) {
        $this->db = $db;
        $this->collectModel    = new Collect($db);
        $this->predictLogModel = new PredictLog($db);
    }

    public function listCollects(): void {
        header('Content-Type: application/json');
        requireLogin();

        $userId      = getCurrentUserId();
        $lotteryType = $_GET['lottery_type'] ?? null;
        $page        = max(1, (int)($_GET['page'] ?? 1));
        $limit       = 20;
        $offset      = ($page - 1) * $limit;

        $rows   = $this->collectModel->getByUser($userId, $lotteryType, $limit, $offset);
        $total  = $this->collectModel->countByUser($userId, $lotteryType);

        echo json_encode([
            'code' => 0,
            'data' => [
                'list'     => $rows,
                'total'    => $total,
                'page'     => $page,
                'pageSize' => $limit,
            ],
        ]);
    }

    public function addCollect(): void {
        header('Content-Type: application/json');
        requireLogin();

        $userId      = getCurrentUserId();
        $lotteryType = $_POST['lottery_type'] ?? 'ssq';
        $numbers     = json_decode($_POST['numbers'] ?? '[]', true);
        $source      = $_POST['source'] ?? 'manual';
        $predictId   = $_POST['predict_id'] ? (int)$_POST['predict_id'] : null;
        $notes       = trim($_POST['notes'] ?? '');

        if (empty($numbers)) {
            echo json_encode(['code' => 400, 'message' => '号码不能为空']);
            return;
        }

        try {
            $id = $this->collectModel->add($userId, $lotteryType, $numbers, $source, $predictId, $notes);
            echo json_encode(['code' => 0, 'message' => '收藏成功', 'data' => ['id' => $id]]);
        } catch (Exception $e) {
            echo json_encode(['code' => 500, 'message' => '收藏失败']);
        }
    }

    public function deleteCollect(): void {
        header('Content-Type: application/json');
        requireLogin();

        $userId = getCurrentUserId();
        $id     = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {
            echo json_encode(['code' => 400, 'message' => '参数错误']);
            return;
        }

        $success = $this->collectModel->delete($id, $userId);
        echo json_encode([
            'code'    => $success ? 0 : 404,
            'message' => $success ? '删除成功' : '记录不存在',
        ]);
    }

    public function batchDeleteCollect(): void {
        header('Content-Type: application/json');
        requireLogin();

        $userId = getCurrentUserId();
        $ids    = json_decode($_POST['ids'] ?? '[]', true);

        if (empty($ids)) {
            echo json_encode(['code' => 400, 'message' => '参数错误']);
            return;
        }

        $count = $this->collectModel->batchDelete($ids, $userId);
        echo json_encode(['code' => 0, 'message' => "已删除{$count}条", 'data' => ['count' => $count]]);
    }

    public function searchCollect(): void {
        header('Content-Type: application/json');
        requireLogin();

        $userId      = getCurrentUserId();
        $keyword     = trim($_GET['keyword'] ?? '');
        $lotteryType = $_GET['lottery_type'] ?? null;
        $page        = max(1, (int)($_GET['page'] ?? 1));
        $limit       = 20;
        $offset      = ($page - 1) * $limit;

        if (empty($keyword)) {
            echo json_encode(['code' => 400, 'message' => '关键词不能为空']);
            return;
        }

        $rows = $this->collectModel->search($userId, $keyword, $lotteryType, $limit, $offset);

        echo json_encode(['code' => 0, 'data' => ['list' => $rows]]);
    }

    public function listPredictLogs(): void {
        header('Content-Type: application/json');
        requireLogin();

        $userId      = getCurrentUserId();
        $lotteryType = $_GET['lottery_type'] ?? null;
        $page        = max(1, (int)($_GET['page'] ?? 1));
        $limit       = 20;
        $offset      = ($page - 1) * $limit;

        $rows  = $this->predictLogModel->getByUser($userId, $lotteryType, $limit, $offset);
        $total = $this->predictLogModel->countByUser($userId, $lotteryType);

        echo json_encode([
            'code' => 0,
            'data' => [
                'list'     => $rows,
                'total'    => $total,
                'page'     => $page,
                'pageSize' => $limit,
            ],
        ]);
    }

    public function deletePredictLog(): void {
        header('Content-Type: application/json');
        requireLogin();

        $userId = getCurrentUserId();
        $id     = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {
            echo json_encode(['code' => 400, 'message' => '参数错误']);
            return;
        }

        $success = $this->predictLogModel->delete($id, $userId);
        echo json_encode([
            'code'    => $success ? 0 : 404,
            'message' => $success ? '删除成功' : '记录不存在',
        ]);
    }

    public function batchDeletePredictLog(): void {
        header('Content-Type: application/json');
        requireLogin();

        $userId = getCurrentUserId();
        $ids    = json_decode($_POST['ids'] ?? '[]', true);

        if (empty($ids)) {
            echo json_encode(['code' => 400, 'message' => '参数错误']);
            return;
        }

        $count = $this->predictLogModel->batchDelete($ids, $userId);
        echo json_encode(['code' => 0, 'message' => "已删除{$count}条", 'data' => ['count' => $count]]);
    }
}
