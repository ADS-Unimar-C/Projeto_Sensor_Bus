<?php
/**
 * ENDPOINT 3 - Consulta de status
 * GET /status_aluno.php?id_aluno=1          (id_aluno = criancas.id)
 * GET /status_aluno.php?id_responsavel=1    (todos os filhos do responsavel)
 */
require_once __DIR__ . '/helpers.php';
iniciarApi(['GET']);

$idAluno = entrada('id_aluno');
$idResp = entrada('id_responsavel', entrada('idResponsavel'));
$temAluno = $idAluno !== null && $idAluno !== '';
$temResp = $idResp !== null && $idResp !== '';

if (!$temAluno && !$temResp) {
    responder(['sucesso' => false, 'mensagem' => 'Informe id_aluno ou id_responsavel'], 400);
}
if (($temAluno && !ctype_digit((string) $idAluno)) || ($temResp && !ctype_digit((string) $idResp))) {
    responder(['sucesso' => false, 'mensagem' => 'IDs devem ser numericos'], 400);
}

$sql = 'SELECT c.id, c.nome, p.status AS status_pulseira,
               e.tipo_evento, e.criado_em AS horario, e.veiculo_id, v.placa
        FROM criancas c
        LEFT JOIN pulseiras p ON p.crianca_id = c.id
        LEFT JOIN eventos_leituras e
          ON e.id = (SELECT id FROM eventos_leituras
                     WHERE pulseira_id = p.id AND status_validacao = 1
                     ORDER BY criado_em DESC, id DESC LIMIT 1)
        LEFT JOIN veiculos v ON v.id = e.veiculo_id
        WHERE ' . ($temAluno ? 'c.id = :id' : 'c.responsavel_id = :id') . '
        ORDER BY c.nome';

$pdo = getConexao();
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $temAluno ? $idAluno : $idResp]);
$linhas = $stmt->fetchAll();

if (!$linhas) {
    responder(['sucesso' => false, 'mensagem' => 'Nenhum aluno encontrado'], 404);
}

$pos = $pdo->prepare(
    'SELECT latitude, longitude, velocidade, registrado_em
     FROM historico_trajetos WHERE veiculo_id = :v
     ORDER BY registrado_em DESC, id DESC LIMIT 1'
);

$alunos = [];
foreach ($linhas as $l) {
    $status = 'sem_registro';
    $localizacao = null;

    if ($l['tipo_evento'] === 'embarque_frente') {
        $status = 'no_onibus';
        // Crianca dentro do onibus: devolve a ultima posicao do veiculo
        $pos->execute([':v' => $l['veiculo_id']]);
        $t = $pos->fetch();
        if ($t) {
            $localizacao = [
                'latitude' => (float) $t['latitude'],
                'longitude' => (float) $t['longitude'],
                'velocidade' => (float) $t['velocidade'],
                'atualizado_em' => $t['registrado_em'],
            ];
        }
    } elseif ($l['tipo_evento'] === 'desembarque_verso') {
        $status = 'fora_do_onibus';
    }

    $alunos[] = [
        'id_aluno' => (int) $l['id'],
        'nome' => $l['nome'],
        'status_pulseira' => $l['status_pulseira'],
        'ultimo_evento' => $l['tipo_evento'],
        'status' => $status,
        'horario' => $l['horario'],
        'placa_veiculo' => $l['placa'],
        'localizacao' => $localizacao,
    ];
}

responder(['sucesso' => true, 'alunos' => $alunos]);
