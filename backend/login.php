<?php
/**
 * ENDPOINT 1 - Login
 * POST /login.php   { "email": "...", "senha": "..." }
 * Tabela: usuarios (tipo_usuario: pai | motorista | admin)
 */
require_once __DIR__ . '/helpers.php';
iniciarApi(['POST']);
session_start();

$email = entrada('email', '');
$senha = entrada('senha', '');

if ($email === '' || $senha === '') {
    responder(['sucesso' => false, 'mensagem' => 'Informe email e senha'], 400);
}

$pdo = getConexao();
$stmt = $pdo->prepare(
    'SELECT id, nome, email, senha_hash, tipo_usuario, telefone FROM usuarios WHERE email = :email LIMIT 1'
);
$stmt->execute([':email' => $email]);
$u = $stmt->fetch();

if (!$u || !password_verify($senha, $u['senha_hash'])) {
    responder(['sucesso' => false, 'mensagem' => 'Email ou senha invalidos'], 401);
}

$dados = [
    'id' => (int) $u['id'],
    'nome' => $u['nome'],
    'email' => $u['email'],
    'telefone' => $u['telefone'],
    'tipo' => $u['tipo_usuario'],
];

// Motorista: devolve o veiculo para o app usar em registrar_leitura
if ($u['tipo_usuario'] === 'motorista') {
    $v = $pdo->prepare('SELECT id FROM veiculos WHERE motorista_id = :m ORDER BY id LIMIT 1');
    $v->execute([':m' => $u['id']]);
    $veiculo = $v->fetchColumn();
    $dados['id_veiculo'] = $veiculo !== false ? (int) $veiculo : null;
}

session_regenerate_id(true);
$_SESSION['usuario'] = $dados;
responder(['sucesso' => true, 'usuario' => $dados]);
