<?php
/**
 * 【文件名：model/Admin.php】
 * 管理员模型 - PDO封装
 */

class Admin {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function logAction(int $adminId, string $action, string $targetType = '', int $targetId = 0, string $detail = ''): int {
        $stmt = $this->db->prepare(
            'INSERT INTO admin_logs (admin_id, action, target_type, target_id, detail)
             VALUES (:aid, :a, :tt, :tid, :d) RETURNING id'
        );
        $stmt->execute([
            'aid' => $adminId, 'a' => $action, 'tt' => $targetType,
            'tid' => $targetId, 'd' => $detail,
        ]);
        return (int)$stmt->fetch()['id'];
    }

    public function getLogs(int $limit = 50, int $offset = 0): array {
        $stmt = $this->db->prepare(
            'SELECT al.*, u.username FROM admin_logs al LEFT JOIN users u ON al.admin_id = u.id ORDER BY al.id DESC LIMIT :lim OFFSET :off'
        );
        $stmt->bindValue('lim', $limit, PDO::PARAM_INT);
        $stmt->bindValue('off', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countLogs(): int {
        $stmt = $this->db->query('SELECT COUNT(*) AS cnt FROM admin_logs');
        return (int)$stmt->fetch()['cnt'];
    }

    public function getStats(): array {
        return [
            'total_users'     => $this->db->query('SELECT COUNT(*) AS cnt FROM users')->fetch()['cnt'],
            'vip_users'       => $this->db->query("SELECT COUNT(*) AS cnt FROM users WHERE is_vip = true")->fetch()['cnt'],
            'total_predicts'  => $this->db->query('SELECT COUNT(*) AS cnt FROM predict_logs')->fetch()['cnt'],
            'total_collects'  => $this->db->query('SELECT COUNT(*) AS cnt FROM collects')->fetch()['cnt'],
            'dlt_data_count'  => $this->db->query("SELECT COUNT(*) AS cnt FROM lottery_data WHERE lottery_type = 'dlt'")->fetch()['cnt'],
            'ssq_data_count'  => $this->db->query("SELECT COUNT(*) AS cnt FROM lottery_data WHERE lottery_type = 'ssq'")->fetch()['cnt'],
        ];
    }
}
