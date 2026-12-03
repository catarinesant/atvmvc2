<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;
use InvalidArgumentException;
use Throwable;

class ChamadoController
{
    public function exibir(): void
    {
        try {
            $model = new Chamado();
            $this->responder($model->listarTodos());
        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);
            $this->responder(['erro' => 'Erro ao listar chamados.']);
        }
    }

    public function filtrar(string $status): void
    {
        try {
            $model = new Chamado();
            $this->responder($model->listarPorStatus($status));
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            $this->responder(['erro' => $e->getMessage()]);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);
            $this->responder(['erro' => 'Erro ao filtrar chamados.']);
        }
    }

    public function criar(): void
    {
        try {
            $dados = $this->entradaJson();
            $id = (new Chamado())->criar(
                (string)($dados['titulo'] ?? ''),
                (string)($dados['descricao'] ?? ''),
                (string)($dados['status'] ?? 'Aberto'),
                isset($dados['tecnico_id']) ? (int)$dados['tecnico_id'] : null
            );
            http_response_code(201);
            $this->responder(['mensagem' => 'Chamado criado.', 'id' => $id]);
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            $this->responder(['erro' => $e->getMessage()]);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);
            $this->responder(['erro' => 'Erro ao criar chamado.']);
        }
    }

    private function entradaJson(): array
    {
        $dados = json_decode(file_get_contents('php://input') ?: '', true);
        if (!is_array($dados)) {
            throw new InvalidArgumentException('Envie um JSON válido.');
        }
        return $dados;
    }

    private function responder(array $dados): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
