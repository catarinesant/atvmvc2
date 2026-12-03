<?php
declare(strict_types=1);

namespace App\Models;

use PDO;
use InvalidArgumentException;
use PDOException;

class Tecnico extends BaseModel
{
    protected string $tabela = 'tecnicos';

    public function listarAtivos(): array
    {
        $sql = "SELECT id, nome, especialidade, ativo
                FROM tecnicos
                WHERE ativo = 1
                ORDER BY nome ASC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function listarTodos(): array
    {
        return $this->pdo->query("SELECT id, nome, especialidade, ativo FROM tecnicos ORDER BY nome ASC")->fetchAll();
    }

    public function criar(string $nome, string $especialidade): int
    {
        $nome = trim($nome);
        $especialidade = trim($especialidade);
        if ($nome === '' || $especialidade === '') {
            throw new InvalidArgumentException('Nome e especialidade são obrigatórios.');
        }

        $stmt = $this->pdo->prepare(
            "INSERT INTO tecnicos (nome, especialidade, ativo) VALUES (:nome, :especialidade, 1)"
        );
        $stmt->bindValue(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindValue(':especialidade', $especialidade, PDO::PARAM_STR);
        $stmt->execute();
        return (int) $this->pdo->lastInsertId();
    }

    public function alterarAtivo(int $id, bool $ativo): bool
    {
        if ($id <= 0) {
            return false;
        }
        $stmt = $this->pdo->prepare("UPDATE tecnicos SET ativo = :ativo WHERE id = :id");
        $stmt->bindValue(':ativo', $ativo ? 1 : 0, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute() && $stmt->rowCount() > 0;
    }
}
