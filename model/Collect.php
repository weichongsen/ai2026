<?php
/**
 * 【文件名：model/Collect.php】
 * 收藏模型 - PDO封装CRUD
 */

class Collect {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function add(int $userId, string $lotteryType, array $numbers, string $source = 'ai_predict', ?int $predictId = null, string $notes = ''): int {
        $stmt = $this->db->prepare(
            'INSERT INTO collects (user_id, lottery_type, numbers, source, predict_id, notes)
             VALUES (:uid, :lt, :n, :s, :pid, :notes) RETURNING id'
        );
        $stmt->execute([
            'uid'   => $userId,
            'lt'    => $lotteryType,
            'n'     => json_encode($numbers),
            's'     => $source,
            'pid'   => $predictId,
            'notes' => $notes,
        ]);
        return (int)$stmt->fetch()['id'];
    }

    public function getByUser(int $userId, ?string $lotteryType = null, int $limit = 50, int $offset = 0): array {
        $sql = 'SELECT * FROM collects WHERE user_id = :uid';
        $params = ['uid' => $userId];
        if ($lotteryType !== null) {
            $sql .= ' AND lottery_type = :lt';
            $params['lt'] = $lotteryType;
        }
        $sql .= ' ORDER BY id DESC LIMIT :lim OFFSET :off';
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue('lim', $limit, PDO::PARAM_INT);
        $stmt->bindValue('off', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();
        foreach ($rows as &$r) {
            $r['numbers'] = json_decode($r['numbers'], true);
        }
        return $rows;
    }

    public function countByUser(int $userId, ?string $lotteryType = null): int {
        $sql = 'SELECT COUNT(*) AS cnt FROM collects WHERE user_id = :uid';
        $params = ['uid' => $userId];
        if ($lotteryType !== null) {
            $sql .= ' AND lottery_type = :lt';
            $params['lt'] = $lotteryType;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetch()['cnt'];
    }

    public function delete(int $id, int $userId): bool {
        $stmt = $this->db->prepare('DELETE FROM collects WHERE id = :id AND user_id = :uid');
        $stmt->execute(['id' => $id, 'uid' => $userId]);
        return $stmt->rowCount() > 0;
    }

    public function batchDelete(array $ids, int $userId): int {
        if (empty($ids)) return 0;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $params = $ids;
        $params[] = $userId;
        $stmt = $this->db->prepare(
            "DELETE FROM collects WHERE id IN ($placeholders) AND user_id = ?"
        );
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    public function search(int $userId, string $keyword, ?string $lotteryType = null, int $limit = 50, int $offset = 0): array {
        $sql = "SELECT * FROM collects WHERE user_id = :uid AND (notes ILIKE :kw OR lottery_type ILIKE :kw2)";
        $params = ['uid' => $userId, 'kw' => "%$keyword%", 'kw2' => "%$keyword%"];
        if ($lotteryType !== null) {
            $sql .= ' AND lottery_type = :lt';
            $params['lt'] = $lotteryType;
        }
        $sql .= ' ORDER BY id DESC LIMIT :lim OFFSET :off';
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue('lim', $limit, PDO::PARAM_INT);
        $stmt->bindValue('off', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();
        foreach ($rows as &$r) {
            $r['numbers'] = json_decode($r['numbers'], true);
        }
        return $rows;
    }
}
