<?php
/**
 * ENDPOINT 5 - Registro de alerta do motorista
 * POST /alertar.php
 *   id_motorista  : motorista que esta dirigindo o onibus
 *   codigo_pulseira : codigo RFID da crianca no onibus
 *   tipo          : atraso | parada | acidente | transito
 *   motivo        : motivo do alerta (informado pelo motorista)
 */
require_once __DIR__ . '/helpers.php';
iniciarApi(['POST']);

$idMotorista = entrada('id_motorista');
$codigo = entrada('codigo_pulseira', entrada('codigoPulsera', ''));
$tipo = entrada('tipo', 'atraso');
$motivo = entrada('motivo', '');

if ($codigo === '') {
    responder(['sucesso' => false, 'mensagem' => 'Informe codigo_pulseira'], 400);
}
if ($idMotorista === null || $idMotorista === '') {
    responder(['sucesso' => false, 'mensagem' => 'Informe id_motorista'], 400);
}
if (!in_array($tipo, ['atraso', 'parada', 'acidente', 'transito'], true)) {
    responder(['sucesso' => false, 'mensagem' => "tipo invalido (use: atraso, parada, acidente, transito)"], 400);
}

$pdo = getConexao();

$stmt = $pdo->prepare(
    'SELECT p.id AS pulseira_id, p.crianca_id, c.nome AS crianca, c.responsavel_id
     FROM pulseiras p JOIN criancas c ON c.id = p.crianca_id
     WHERE p.codigo_rfid_frente = :c1 OR p.codigo_rfid_verso = :c2
     LIMIT 1'
);
$stmt->execute([':c1' => $codigo, ':c2' => $codigo]);
$p = $stmt->fetch();

if (!$p) {
    responder(['sucesso' => false, 'mensagem' => 'Pulseira nao encontrada'], 404);
}

// Notifica o responsavel com o motivo do alerta
(new NotificacaoApp())->enviar($p['responsavel_id'], "Alerta [$tipo] para a familia de {$p['crianca']}: {$motivo}");

responder([
    'sucesso' => true,
    'alerta' => [
        'id_motorista' => (int) $idMotorista,
        'codigo_pulseira' => $codigo,
        'tipo' => $tipo,
        'motivo' => $motivo,
    ],
]);
