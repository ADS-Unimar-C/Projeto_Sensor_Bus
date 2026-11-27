<?php
/**
 * ENDPOINT 4 - Bloqueio remoto da pulseira
 * POST /bloquear_pulseira.php   { "id_aluno": 1, "status": "bloqueada|ativa" }
 * id_aluno = criancas.id. Na tabela pulseiras: bloqueada -> 'inativa' (tambem aceita 'perdida').
 */
require_once __DIR__ . '/helpers.php';
iniciarApi(['POST']);

$idAluno = entrada('id_aluno', entrada('id_crianca'));
$status = strtolower((string) entrada('status', ''));

if ($idAluno === null || $idAluno === '' || !ctype_digit((string) $idAluno)) {
    responder(['sucesso' => false, 'mensagem' => 'Informe um id_aluno numerico'], 400);
}
$statusBanco = Pulsera::paraBanco($status);
if ($statusBanco === null) {
    responder(['sucesso' => false, 'mensagem' => "status invalido (use 'ativa' ou 'bloqueada'; tambem 'perdida')"], 400);
}

$pdo = getConexao();
$stmt = $pdo->prepare(
    'SELECT p.id AS pulseira_id, c.id, c.nome
     FROM criancas c JOIN pulseiras p ON p.crianca_id = c.id
     WHERE c.id = :id LIMIT 1'
);
$stmt->execute([':id' => $idAluno]);
$r = $stmt->fetch();
if (!$r) {
    responder(['sucesso' => false, 'mensagem' => 'Aluno nao encontrado ou sem pulseira vinculada'], 404);
}

$up = $pdo->prepare('UPDATE pulseiras SET status = :s WHERE id = :id');
$up->execute([':s' => $statusBanco, ':id' => $r['pulseira_id']]);

responder([
    'sucesso' => true,
    'mensagem' => $statusBanco === Pulsera::ATIVA ? 'Pulseira ativada com sucesso' : 'Pulseira bloqueada com sucesso',
    'aluno' => [
        'id_aluno' => (int) $r['id'],
        'nome' => $r['nome'],
        'status_pulseira' => $statusBanco,
        'bloqueada' => $statusBanco !== Pulsera::ATIVA,
    ],
]);
