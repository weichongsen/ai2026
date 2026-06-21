<?php
/**
 * 【文件名：model/PredictLog.php】
 * 预测日志模型 - PDO封装CRUD
 */

class PredictLog {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function create(int $userId, string $lotteryType, string $strategy, string $modelType, int $simCount, ?array $customWeights, array $predictResult): int {
        $stmt = $this->db->prepare(
            'INSERT INTO predict_logs (user_id, lottery_type, strategy, model_type, sim_count, custom_weights, predict_result)
             VALUES (:uid, :lt, :s, :mt, :sc, :cw, :pr) RETURNING id'
        );
        $stmt->execute([
            'uid' => $userId,
            'lt'  => $lotteryType,
            's'   => $strategy,
            'mt'  => $modelType,
            'sc'  => $simCount,
            'cw'  => $customWeights ? json_encode($customWeights) : null,
            'pr'  => json_encode($predictResult),
        ]);
        return (int)$stmt->fetch()['id'];
    }

    public function getByUser(int $userId, ?string $lotteryType = null, int $limit = 50, int $offset = 0): array {
        $sql = 'SELECT * FROM predict_logs WHERE user_id = :uid';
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
            $r['predict_result']  = json_decode($r['predict_result'], true);
            $r['custom_weights']  = $r['custom_weights'] ? json_decode($r['custom_weights'], true) : null;
        }
        return $rows;
    }

    public function countByUser(int $userId, ?string $lotteryType = null): int {
        $sql = 'SELECT COUNT(*) AS cnt FROM predict_logs WHERE user_id = :uid';
        $params = ['uid' => $userId];
        if ($lotteryType !== null) {
            $sql .= ' AND lottery_type = :lt';
            $params['lt'] = $lotteryType;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetch()['cnt'];
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM predict_logs WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            $row['predict_result']  = json_decode($row['predict_result'], true);
            $row['custom_weights']  = $row['custom_weights'] ? json_decode($row['custom_weights'], true) : null;
        }
        return $row ?: null;
    }

    public function delete(int $id, int $userId): bool {
        $stmt = $this->db->prepare('DELETE FROM predict_logs WHERE id = :id AND user_id = :uid');
        $stmt->execute(['id' => $id, 'uid' => $userId]);
        return $stmt->rowCount() > 0;
    }

    public function batchDelete(array $ids, int $userId): int {
        if (empty($ids)) return 0;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $params = $ids;
        $params[] = $userId;
        $stmt = $this->db->prepare(
            "DELETE FROM predict_logs WHERE id IN ($placeholders) AND user_id = ?"
        );
        $stmt->execute($params);
        return $stmt->rowCount();
    }
}
