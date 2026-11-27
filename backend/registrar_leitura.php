<?php
/**
 * ENDPOINT 2 - Registro de leitura da pulseira
 * POST /registrar_leitura.php
 *   codigo_pulseira : codigo RFID lido (frente OU verso)
 *   tipo_evento     : 'embarque' | 'desembarque'  (opcional: se omitido, e deduzido pelo lado lido)
 *   id_veiculo      : veiculo que fez a leitura   (ou id_motorista, que resolve o veiculo)
 *   foto_capturada_url : opcional
 */
require_once __DIR__ . '/helpers.php';
iniciarApi(['POST']);

$codigo = entrada('codigo_pulseira', entrada('codigoPulsera', ''));
$tipo = entrada('tipo_evento', entrada('tipo', ''));
$idVeiculo = entrada('id_veiculo');
$idMotorista = entrada('id_motorista');
$foto = entrada('foto_capturada_url');

// Compatibilidade com os nomes antigos
$tipo = ['entrada' => Historico::EMBARQUE, 'saida' => Historico::DESEMBARQUE][$tipo] ?? $tipo;

if ($codigo === '') {
    responder(['sucesso' => false, 'mensagem' => 'Informe codigo_pulseira'], 400);
}
if ($tipo !== '' && !Historico::tipoValido($tipo)) {
    responder(['sucesso' => false, 'mensagem' => "tipo_evento invalido (use 'embarque' ou 'desembarque')"], 400);
}
if (($idVeiculo === null || $idVeiculo === '') && ($idMotorista === null || $idMotorista === '')) {
    responder(['sucesso' => false, 'mensagem' => 'Informe id_veiculo (ou id_motorista)'], 400);
}

$pdo = getConexao();

// 1) Localiza a pulseira (codigo da frente ou do verso) e a crianca vinculada
$stmt = $pdo->prepare(
    'SELECT p.id AS pulseira_id, p.status, p.codigo_rfid_frente, p.crianca_id,
            c.nome AS crianca, c.responsavel_id
     FROM pulseiras p
     LEFT JOIN criancas c ON c.id = p.crianca_id
     WHERE p.codigo_rfid_frente = :c1 OR p.codigo_rfid_verso = :c2
     LIMIT 1'
);
$stmt->execute([':c1' => $codigo, ':c2' => $codigo]);
$p = $stmt->fetch();

if (!$p) {
    responder(['sucesso' => false, 'mensagem' => 'Pulseira nao cadastrada'], 404);
}
if ($p['crianca_id'] === null) {
    responder(['sucesso' => false, 'mensagem' => 'Pulseira nao vinculada a nenhuma crianca'], 422);
}

// 2) Barra pulseira que nao esteja ativa (bloqueada/inativa/perdida)
$pulsera = new Pulsera($codigo, $p['status']);
if ($pulsera->isBloqueada()) {
    responder([
        'sucesso' => false,
        'mensagem' => 'Pulseira bloqueada. Leitura nao registrada',
        'status_pulseira' => $p['status'],
    ], 403);
}

// 3) Lado lido define o evento: frente = embarque, verso = desembarque
$tipoDoLado = ($codigo === $p['codigo_rfid_frente']) ? Historico::EMBARQUE : Historico::DESEMBARQUE;
if ($tipo === '') {
    $tipo = $tipoDoLado;
} elseif ($tipo !== $tipoDoLado) {
    responder([
        'sucesso' => false,
        'mensagem' => "O codigo lido e do lado '" . ($tipoDoLado === Historico::EMBARQUE ? 'frente' : 'verso')
            . "' e nao corresponde a '$tipo'",
    ], 422);
}

// 4) Resolve o veiculo
if ($idVeiculo !== null && $idVeiculo !== '') {
    $v = $pdo->prepare('SELECT id FROM veiculos WHERE id = :id');
    $v->execute([':id' => $idVeiculo]);
} else {
    $v = $pdo->prepare('SELECT id FROM veiculos WHERE motorista_id = :m ORDER BY id LIMIT 1');
    $v->execute([':m' => $idMotorista]);
}
$veiculoId = $v->fetchColumn();
if ($veiculoId === false) {
    responder(['sucesso' => false, 'mensagem' => 'Veiculo nao encontrado'], 404);
}

// 5) Grava em eventos_leituras
$historico = new Historico($codigo, $tipo);
$idEvento = $historico->salvar($pdo, $p['pulseira_id'], $veiculoId, $foto);

// 6) Notifica o responsavel
(new NotificacaoApp())->enviar(
    $p['responsavel_id'],
    $tipo === Historico::EMBARQUE
        ? "{$p['crianca']} embarcou no onibus"
        : "{$p['crianca']} desembarcou do onibus"
);

responder([
    'sucesso' => true,
    'mensagem' => 'Leitura registrada com sucesso',
    'leitura' => [
        'id' => $idEvento,
        'id_aluno' => (int) $p['crianca_id'],
        'aluno' => $p['crianca'],
        'id_veiculo' => (int) $veiculoId,
        'tipo_evento' => $tipo,
        'tipo_evento_banco' => Historico::tipoParaBanco($tipo),
        'data_hora' => $historico->getDataHora(),
    ],
], 201);
