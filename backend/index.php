<?php
/**
 * Roteador de compatibilidade: index.php?acao=...
 * Direciona para os endpoints definitivos.
 */
$rotas = [
    'login' => 'login.php',
    'registro_leitura' => 'registrar_leitura.php',
    'consulta' => 'status_aluno.php',
    'bloqueio' => 'bloquear_pulseira.php',
    'alerta' => 'alertar.php',
];

$acao = $_GET['acao'] ?? $_POST['acao'] ?? '';

if (isset($rotas[$acao])) {
    require __DIR__ . '/' . $rotas[$acao];
    exit;
}

header('Content-Type: application/json; charset=utf-8');
http_response_code(404);
echo json_encode(['sucesso' => false, 'mensagem' => 'Acao nao encontrada']);
