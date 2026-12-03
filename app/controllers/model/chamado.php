<?php
declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;
use InvalidArgumentException;

class Chamado extends BaseModel
{
    protected string $tabela = 'chamados';

    public function listarTodos(): array
    {
        $sql = "SELECT c.*, t.nome AS tecnico_nome
                FROM chamados c
                LEFT JOIN tecnicos t ON t.id = c.tecnico_id
                ORDER BY c.id DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function listarPorStatus(string $status): array
    {
        $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];
        if (!in_array($status, $statusPermitidos, true)) {
            throw new InvalidArgumentException('Status de chamado inválido.');
        }

        $sql = "SELECT c.*, t.nome AS tecnico_nome
                FROM chamados c
                LEFT JOIN tecnicos t ON t.id = c.tecnico_id
                WHERE c.status = :status
                ORDER BY c.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function criar(string $titulo, string $descricao, string $status = 'Aberto', ?int $tecnicoId = null): int
    {
        $titulo = trim($titulo);
        $descricao = trim($descricao);
        if ($titulo === '' || $descricao === '') {
            throw new InvalidArgumentException('Título e descrição são obrigatórios.');
        }
        if (!in_array($status, ['Aberto', 'Em Andamento', 'Concluido'], true)) {
            throw new InvalidArgumentException('Status inválido.');
        }

        $sql = "INSERT INTO chamados (titulo, descricao, status, tecnico_id)
                VALUES (:titulo, :descricao, :status, :tecnico_id)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':titulo', $titulo);
        $stmt->bindValue(':descricao', $descricao);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':tecnico_id', $tecnicoId, $tecnicoId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->execute();
        return (int) $this->pdo->lastInsertId();
    }

    public function atualizar(int $id, string $titulo, string $descricao, string $status, ?int $tecnicoId = null): bool
    {
        if ($id <= 0 || trim($titulo) === '' || trim($descricao) === '') {
            throw new InvalidArgumentException('Dados inválidos para atualização.');
        }
        if (!in_array($status, ['Aberto', 'Em Andamento', 'Concluido'], true)) {
            throw new InvalidArgumentException('Status inválido.');
        }

        $sql = "UPDATE chamados
                SET titulo = :titulo, descricao = :descricao, status = :status, tecnico_id = :tecnico_id
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':titulo', trim($titulo));
        $stmt->bindValue(':descricao', trim($descricao));
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':tecnico_id', $tecnicoId, $tecnicoId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute() && $stmt->rowCount() > 0;
    }
}