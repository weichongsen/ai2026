<?php
/**
 * 【文件名：model/User.php】
 * 用户模型 - PDO封装CRUD
 */

class User {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function findByUsername(string $username): ?array {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = :u LIMIT 1');
        $stmt->execute(['u' => $username]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :e LIMIT 1');
        $stmt->execute(['e' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $username, string $email, string $passwordHash): int {
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password_hash) VALUES (:u, :e, :p) RETURNING id'
        );
        $stmt->execute(['u' => $username, 'e' => $email, 'p' => $passwordHash]);
        $row = $stmt->fetch();
        return (int)$row['id'];
    }

    public function updateVipStatus(int $userId, bool $isVip, ?string $expireAt = null): bool {
        $sql = 'UPDATE users SET is_vip = :v, vip_expire_at = :e, updated_at = NOW() WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['v' => $isVip ? 't' : 'f', 'e' => $expireAt, 'id' => $userId]);
    }

    public function decrementFreePredict(int $userId): bool {
        $stmt = $this->db->prepare(
            'UPDATE users SET free_predict_count = free_predict_count - 1 WHERE id = :id AND free_predict_count > 0'
        );
        $stmt->execute(['id' => $userId]);
        return $stmt->rowCount() > 0;
    }

    public function getFreePredictCount(int $userId): int {
        $stmt = $this->db->prepare('SELECT free_predict_count FROM users WHERE id = :id');
        $stmt->execute(['id' => $userId]);
        $row = $stmt->fetch();
        return $row ? (int)$row['free_predict_count'] : 0;
    }

    public function checkVipValid(int $userId): bool {
        $stmt = $this->db->prepare(
            'SELECT is_vip, vip_expire_at FROM users WHERE id = :id'
        );
        $stmt->execute(['id' => $userId]);
        $row = $stmt->fetch();
        if (!$row || !$row['is_vip']) return false;
        if ($row['vip_expire_at'] === null) return true;
        return strtotime($row['vip_expire_at']) > time();
    }

    public function updateProfile(int $userId, array $data): bool {
        $fields = [];
        $params = ['id' => $userId];
        foreach (['username', 'email', 'avatar_url'] as $key) {
            if (isset($data[$key])) {
                $fields[] = "$key = :$key";
                $params[$key] = $data[$key];
            }
        }
        if (empty($fields)) return false;
        $sql = 'UPDATE users SET ' . implode(', ', $fields) . ', updated_at = NOW() WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function updatePassword(int $userId, string $newHash): bool {
        $stmt = $this->db->prepare(
            'UPDATE users SET password_hash = :p, updated_at = NOW() WHERE id = :id'
        );
        return $stmt->execute(['p' => $newHash, 'id' => $userId]);
    }

    public function getAllUsers(int $limit = 50, int $offset = 0): array {
        $stmt = $this->db->prepare(
            'SELECT id, username, email, is_vip, vip_expire_at, free_predict_count, role, created_at FROM users ORDER BY id DESC LIMIT :lim OFFSET :off'
        );
        $stmt->bindValue('lim', $limit, PDO::PARAM_INT);
        $stmt->bindValue('off', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countUsers(): int {
        $stmt = $this->db->query('SELECT COUNT(*) AS cnt FROM users');
        return (int)$stmt->fetch()['cnt'];
    }

    public function deleteUser(int $userId): bool {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        return $stmt->execute(['id' => $userId]);
    }

    public function setRole(int $userId, string $role): bool {
        $stmt = $this->db->prepare('UPDATE users SET role = :r, updated_at = NOW() WHERE id = :id');
        return $stmt->execute(['r' => $role, 'id' => $userId]);
    }
}
