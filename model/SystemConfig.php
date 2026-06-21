<?php
/**
 * 【文件名：model/SystemConfig.php】
 * 系统配置模型 - PDO封装
 */

class SystemConfig {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function get(string $key, string $default = ''): string {
        $stmt = $this->db->prepare('SELECT config_value FROM system_configs WHERE config_key = :k LIMIT 1');
        $stmt->execute(['k' => $key]);
        $row = $stmt->fetch();
        return $row ? $row['config_value'] : $default;
    }

    public function getAll(): array {
        $stmt = $this->db->query('SELECT config_key, config_value, config_type, description FROM system_configs ORDER BY id');
        $rows = $stmt->fetchAll();
        $result = [];
        foreach ($rows as $r) {
            $result[$r['config_key']] = [
                'value'       => $r['config_value'],
                'type'        => $r['config_type'],
                'description' => $r['description'],
            ];
        }
        return $result;
    }

    public function set(string $key, string $value, string $type = 'string'): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO system_configs (config_key, config_value, config_type, updated_at)
             VALUES (:k, :v, :t, NOW())
             ON CONFLICT (config_key) DO UPDATE SET config_value = :v2, config_type = :t2, updated_at = NOW()'
        );
        return $stmt->execute([
            'k'  => $key, 'v' => $value, 't' => $type,
            'v2' => $value, 't2' => $type,
        ]);
    }

    public function delete(string $key): bool {
        $stmt = $this->db->prepare('DELETE FROM system_configs WHERE config_key = :k');
        $stmt->execute(['k' => $key]);
        return $stmt->rowCount() > 0;
    }
}
