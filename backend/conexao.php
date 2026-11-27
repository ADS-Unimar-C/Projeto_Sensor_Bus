<?php
/**
 * conexao.php - Conexao com o banco (PDO / MySQL).
 * Configure por variaveis de ambiente ou altere os valores padrao abaixo.
 */

function getConexao(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $host = getenv('DB_HOST') ?: 'localhost';
    $porta = getenv('DB_PORT') ?: '3306';
    $nome = getenv('DB_NAME') ?: 'transporte_escolar';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';

    try {
        $pdo = new PDO(
            "mysql:host=$host;port=$porta;dbname=$nome;charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    } catch (PDOException $e) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['sucesso' => false, 'mensagem' => 'Falha na conexao com o banco de dados']);
        exit;
    }
    return $pdo;
}
