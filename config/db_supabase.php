<?php
/**
 * 【文件名：config/db_supabase.php】
 * Supabase PostgreSQL PDO 连接配置
 * 所有密钥通过 Railway 环境变量读取，禁止硬编码
 */

function getDbConnection(): PDO {
    $host     = getenv('SUPABASE_DB_HOST')     ?: 'localhost';
    $port     = getenv('SUPABASE_DB_PORT')     ?: '5432';
    $dbname   = getenv('SUPABASE_DB_NAME')     ?: 'postgres';
    $user     = getenv('SUPABASE_DB_USER')     ?: 'postgres';
    $password = getenv('SUPABASE_DB_PASSWORD') ?: '';
    $sslMode  = getenv('SUPABASE_DB_SSLMODE')  ?: 'require';

    $dsn = sprintf(
        'pgsql:host=%s;port=%s;dbname=%s;sslmode=%s',
        $host, $port, $dbname, $sslMode
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    return new PDO($dsn, $user, $password, $options);
}
