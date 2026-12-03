<?php
declare(strict_types=1);

namespace Config;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private static ?PDO $conexao = null;

    private function __construct() {}

    public static function getConexao(): PDO
    {
        if (self::$conexao === null) {
            $host = getenv('DB_HOST') ?: '127.0.0.1';
            $dbname = getenv('DB_NAME') ?: 'logitech';
            $user = getenv('DB_USER') ?: 'root';
            $password = getenv('DB_PASSWORD') ?: '';

            $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
            try {
                self::$conexao = new PDO($dsn, $user, $password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                error_log('Falha na conexão PDO: ' . $e->getMessage());
                throw new RuntimeException('Não foi possível conectar ao banco de dados.');
            }
        }
        return self::$conexao;
    }
}