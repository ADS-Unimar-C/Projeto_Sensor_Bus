<?php
/**
 * ENDPOINT 6 - Registro de localizacao do veiculo (tempo real)
 * POST /localizacao.php
 *   id_veiculo : veiculo que esta sendo dirigido
 *   latitude   : latitude atual
 *   longitude  : longitude atual
 *   velocidade : velocidade atual (0 = parado)
 */
require_once __DIR__ . '/helpers.php';
iniciarApi(['POST']);

$idVeiculo = entrada('id_veiculo');
$latitude = entrada('latitude');
$longitude = entrada('longitude');
$velocidade = (float) entrada('velocidade', 0);

if ($idVeiculo === null || $idVeiculo === '' || !ctype_digit((string) $idVeiculo)) {
    responder(['sucesso' => false, 'mensagem' => 'Informe id_veiculo'], 400);
}
if ($latitude === null || $longitude === null) {
    responder(['sucesso' => false, 'mensagem' => 'Informe latitude e longitude'], 400);
}

$pdo = getConexao();

$parado = (float) $velocidade <= 0;
$paradoDesde = $parado ? date('Y-m-d H:i:s') : null;

$ins = $pdo->prepare(
    'INSERT INTO historico_trajetos (veiculo_id, latitude, longitude, velocidade, parado_desde)
     VALUES (:v, :lat, :lon, :vel, :p)'
);
$ins->execute([
    ':v' => (int) $idVeiculo,
    ':lat' => (float) $latitude,
    ':lon' => (float) $longitude,
    ':vel' => (float) $velocidade,
    ':p' => $paradoDesde,
]);

$q = $pdo->prepare(
    'SELECT id, veiculo_id, latitude, longitude, velocidade, parado_desde, registrado_em
     FROM historico_trajetos WHERE veiculo_id = :v ORDER BY registrado_em DESC, id DESC LIMIT 1'
);
$q->execute([':v' => (int) $idVeiculo]);
$t = $q->fetch();

$localizacao = [
    'id' => $t ? (int) $t['id'] : null,
    'veiculo_id' => (int) $idVeiculo,
    'latitude' => $t ? (float) $t['latitude'] : null,
    'longitude' => $t ? (float) $t['longitude'] : null,
    'velocidade' => $t ? (float) $t['velocidade'] : null,
    'parado_desde' => $t ? $t['parado_desde'] : null,
    'registrado_em' => $t ? $t['registrado_em'] : null,
];

// Se o veiculo esta parado e passou de 30 minutos, gera alerta para os responsaveis
$alerta = null;
if ($t && $t['parado_desde']) {
    $inicio = new DateTime($t['parado_desde']);
    $agora = new DateTime();
    $minutosParados = (int) floor(($agora->getTimestamp() - $inicio->getTimestamp()) / 60);
    if ($minutosParados > 30) {
        $c = $pdo->prepare(
            'SELECT DISTINCT c.id AS id_crianca, c.nome AS nome, c.responsavel_id, p.id AS pulseira_id
             FROM criancas c
             JOIN pulseiras p ON p.crianca_id = c.id
             JOIN eventos_leituras e ON e.pulseira_id = p.id AND e.tipo_evento = \'embarque_frente\'
             WHERE e.veiculo_id = :v
             ORDER BY c.id'
        );
        $c->execute([':v' => (int) $idVeiculo]);
        $criancas = $c->fetchAll();
        foreach ($criancas as $cr) {
            (new NotificacaoApp())->enviar($cr['responsavel_id'], 'Alerta: o onibus esta parado ha mais de 30 minutos');
        }
        $alerta = [
            'tipo' => 'parada',
            'mensagem' => 'O onibus esta parado ha mais de 30 minutos',
        ];
    }
}

responder([
    'sucesso' => true,
    'localizacao' => $localizacao,
    'alerta' => $alerta,
]);
