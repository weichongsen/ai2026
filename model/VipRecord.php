<?php
/**
 * 【文件名：model/VipRecord.php】
 * VIP记录模型 - PDO封装CRUD
 */

class VipRecord {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function create(int $userId, string $action, int $planDays = 0, float $amount = 0, string $remark = ''): int {
        $stmt = $this->db->prepare(
            'INSERT INTO vip_records (user_id, action, plan_days, amount, remark)
             VALUES (:uid, :a, :pd, :am, :r) RETURNING id'
        );
        $stmt->execute([
            'uid' => $userId, 'a' => $action, 'pd' => $planDays,
            'am'  => $amount,  'r' => $remark,
        ]);
        return (int)$stmt->fetch()['id'];
    }

    public function getByUser(int $userId, int $limit = 50, int $offset = 0): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM vip_records WHERE user_id = :uid ORDER BY id DESC LIMIT :lim OFFSET :off'
        );
        $stmt->bindValue('uid', $userId, PDO::PARAM_INT);
        $stmt->bindValue('lim', $limit, PDO::PARAM_INT);
        $stmt->bindValue('off', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countByUser(int $userId): int {
        $stmt = $this->db->prepare('SELECT COUNT(*) AS cnt FROM vip_records WHERE user_id = :uid');
        $stmt->execute(['uid' => $userId]);
        return (int)$stmt->fetch()['cnt'];
    }

    public function getAll(int $limit = 50, int $offset = 0): array {
        $stmt = $this->db->prepare(
            'SELECT vr.*, u.username FROM vip_records vr LEFT JOIN users u ON vr.user_id = u.id ORDER BY vr.id DESC LIMIT :lim OFFSET :off'
        );
        $stmt->bindValue('lim', $limit, PDO::PARAM_INT);
        $stmt->bindValue('off', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll(): int {
        $stmt = $this->db->query('SELECT COUNT(*) AS cnt FROM vip_records');
        return (int)$stmt->fetch()['cnt'];
    }
}
