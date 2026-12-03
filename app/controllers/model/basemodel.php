<?php
declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;
use PDOException;

abstract class BaseModel
{
    protected PDO $pdo;
    protected string $tabela;

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }

    public function buscarPorId(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }
        $sql = "SELECT * FROM {$this->tabela} WHERE id = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $registro = $stmt->fetch();
        return $registro === false ? null : $registro;
    }

    public function excluir(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }
        try {
            $stmt = $this->pdo->prepare("DELETE FROM {$this->tabela} WHERE id = :id");
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            return $stmt->execute() && $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erro ao excluir registro de {$this->tabela}: " . $e->getMessage());
            return false;
        }
    }
}
