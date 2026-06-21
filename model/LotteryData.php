<?php
/**
 * 【文件名：model/LotteryData.php】
 * 开奖数据模型 - PDO封装CRUD
 */

class LotteryData {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function insert(string $type, string $period, string $drawDate, array $redBalls, array $blueBalls, float $poolAmount = 0): int {
        $stmt = $this->db->prepare(
            'INSERT INTO lottery_data (lottery_type, period, draw_date, red_balls, blue_balls, pool_amount)
             VALUES (:t, :p, :d, :r, :b, :pa)
             ON CONFLICT (lottery_type, period) DO NOTHING RETURNING id'
        );
        $stmt->execute([
            't'  => $type,
            'p'  => $period,
            'd'  => $drawDate,
            'r'  => json_encode($redBalls),
            'b'  => json_encode($blueBalls),
            'pa' => $poolAmount,
        ]);
        $row = $stmt->fetch();
        return $row ? (int)$row['id'] : 0;
    }

    public function getByType(string $type, int $limit = 200, int $offset = 0): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM lottery_data WHERE lottery_type = :t ORDER BY draw_date DESC, id DESC LIMIT :lim OFFSET :off'
        );
        $stmt->bindValue('t', $type);
        $stmt->bindValue('lim', $limit, PDO::PARAM_INT);
        $stmt->bindValue('off', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();
        foreach ($rows as &$r) {
            $r['red_balls']  = json_decode($r['red_balls'], true);
            $r['blue_balls'] = json_decode($r['blue_balls'], true);
        }
        return $rows;
    }

    public function getRecent(string $type, int $limit = 200): array {
        return $this->getByType($type, $limit, 0);
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM lottery_data WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            $row['red_balls']  = json_decode($row['red_balls'], true);
            $row['blue_balls'] = json_decode($row['blue_balls'], true);
        }
        return $row ?: null;
    }

    public function update(int $id, string $period, string $drawDate, array $redBalls, array $blueBalls, float $poolAmount = 0): bool {
        $stmt = $this->db->prepare(
            'UPDATE lottery_data SET period = :p, draw_date = :d, red_balls = :r, blue_balls = :b, pool_amount = :pa WHERE id = :id'
        );
        return $stmt->execute([
            'p'  => $period,
            'd'  => $drawDate,
            'r'  => json_encode($redBalls),
            'b'  => json_encode($blueBalls),
            'pa' => $poolAmount,
            'id' => $id,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM lottery_data WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function countByType(string $type): int {
        $stmt = $this->db->prepare('SELECT COUNT(*) AS cnt FROM lottery_data WHERE lottery_type = :t');
        $stmt->execute(['t' => $type]);
        return (int)$stmt->fetch()['cnt'];
    }

    public function getLatestPeriod(string $type): ?string {
        $stmt = $this->db->prepare(
            'SELECT period FROM lottery_data WHERE lottery_type = :t ORDER BY draw_date DESC LIMIT 1'
        );
        $stmt->execute(['t' => $type]);
        $row = $stmt->fetch();
        return $row ? $row['period'] : null;
    }

    public function bulkInsert(array $records): int {
        $count = 0;
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO lottery_data (lottery_type, period, draw_date, red_balls, blue_balls, pool_amount)
                 VALUES (:t, :p, :d, :r, :b, :pa)
                 ON CONFLICT (lottery_type, period) DO NOTHING'
            );
            foreach ($records as $rec) {
                $stmt->execute([
                    't'  => $rec['lottery_type'],
                    'p'  => $rec['period'],
                    'd'  => $rec['draw_date'],
                    'r'  => json_encode($rec['red_balls']),
                    'b'  => json_encode($rec['blue_balls']),
                    'pa' => $rec['pool_amount'] ?? 0,
                ]);
                if ($stmt->rowCount() > 0) $count++;
            }
            $this->db->commit();
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
        return $count;
    }
}
