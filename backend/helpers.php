<?php
/**
 * helpers.php - Funcoes comuns a todos os endpoints.
 */

spl_autoload_register(function ($classe) {
    $arquivo = __DIR__ . '/src/' . $classe . '.php';
    if (file_exists($arquivo)) {
        require_once $arquivo;
    }
});

require_once __DIR__ . '/conexao.php';

function iniciarApi(array $metodosPermitidos): void
{
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Headers: Content-Type');
    header('Access-Control-Allow-Methods: ' . implode(', ', $metodosPermitidos) . ', OPTIONS');

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
    if (!in_array($_SERVER['REQUEST_METHOD'], $metodosPermitidos, true)) {
        responder(['sucesso' => false, 'mensagem' => 'Metodo nao permitido'], 405);
    }
}

function responder(array $dados, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

/** Le um parametro vindo de JSON no corpo, POST/form ou GET. */
function entrada(string $campo, $padrao = null)
{
    static $json = null;
    if ($json === null) {
        $bruto = file_get_contents('php://input');
        $json = json_decode($bruto ?: '', true);
        if (!is_array($json)) {
            $json = [];
        }
    }
    $valor = $json[$campo] ?? $_POST[$campo] ?? $_GET[$campo] ?? $padrao;
    return is_string($valor) ? trim($valor) : $valor;
}
