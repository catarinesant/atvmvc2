<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Tecnico;
use InvalidArgumentException;
use Throwable;

class TecnicoController
{
    public function listarAtivos(): void
    {
        try {
            $this->responder((new Tecnico())->listarAtivos());
        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);
            $this->responder(['erro' => 'Erro ao listar técnicos ativos.']);
        }
    }

    public function listarTodos(): void
    {
        try {
            $this->responder((new Tecnico())->listarTodos());
        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);
            $this->responder(['erro' => 'Erro ao listar técnicos.']);
        }
    }

    public function criar(): void
    {
        try {
            $dados = json_decode(file_get_contents('php://input') ?: '', true);
            if (!is_array($dados)) {
                throw new InvalidArgumentException('Envie um JSON válido.');
            }
            $id = (new Tecnico())->criar(
                (string)($dados['nome'] ?? ''),
                (string)($dados['especialidade'] ?? '')
            );
            http_response_code(201);
            $this->responder(['mensagem' => 'Técnico criado.', 'id' => $id]);
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            $this->responder(['erro' => $e->getMessage()]);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);
            $this->responder(['erro' => 'Erro ao criar técnico.']);
        }
    }

    private function responder(array $dados): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}