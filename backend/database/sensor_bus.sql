CREATE DATABASE IF NOT EXISTS transporte_escolar;
USE transporte_escolar;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    tipo_usuario ENUM('pai', 'motorista', 'admin') NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE escolas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    endereco VARCHAR(255) NOT NULL,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8)
);

CREATE TABLE criancas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    responsavel_id INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    data_nascimento DATE NOT NULL,
    escola_id INT NOT NULL,
    foto_facial_url VARCHAR(255),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (responsavel_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (escola_id) REFERENCES escolas(id)
);

CREATE TABLE pulseiras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    crianca_id INT UNIQUE,
    codigo_rfid_frente VARCHAR(50) UNIQUE NOT NULL,
    codigo_rfid_verso VARCHAR(50) UNIQUE NOT NULL,
    status ENUM('ativa', 'perdida', 'inativa') DEFAULT 'ativa',
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (crianca_id) REFERENCES criancas(id) ON DELETE SET NULL
);

CREATE TABLE veiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    motorista_id INT NOT NULL,
    placa VARCHAR(10) UNIQUE NOT NULL,
    modelo VARCHAR(50) NOT NULL,
    capacidade INT NOT NULL,
    FOREIGN KEY (motorista_id) REFERENCES usuarios(id)
);

CREATE TABLE historico_trajetos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    veiculo_id INT NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    velocidade DECIMAL(5, 2) DEFAULT 0.00,
    parado_desde TIMESTAMP NULL,
    registrado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (veiculo_id) REFERENCES veiculos(id) ON DELETE CASCADE
);

CREATE TABLE eventos_leituras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pulseira_id INT NOT NULL,
    veiculo_id INT NOT NULL,
    tipo_evento ENUM('embarque_frente', 'desembarque_verso') NOT NULL,
    status_validacao BOOLEAN DEFAULT TRUE,
    foto_capturada_url VARCHAR(255),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pulseira_id) REFERENCES pulseiras(id),
    FOREIGN KEY (veiculo_id) REFERENCES veiculos(id)
);