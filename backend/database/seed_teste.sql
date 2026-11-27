USE transporte_escolar;
-- Dados de TESTE. Senha de todos os usuarios: 123456
INSERT INTO escolas (nome, endereco, latitude, longitude) VALUES
 ('Escola Teste', 'Rua das Flores, 100', -22.21390000, -49.94580000);
INSERT INTO usuarios (nome, email, senha_hash, tipo_usuario, telefone) VALUES
 ('Responsavel Teste', 'pai@teste.com', '$2y$10$equ0MNr2BgQb/EktZidEAOghQum08H2QcdNl4hijZXTYP3clUop5u', 'pai', '14999990000'),
 ('Motorista Teste', 'motorista@teste.com', '$2y$10$equ0MNr2BgQb/EktZidEAOghQum08H2QcdNl4hijZXTYP3clUop5u', 'motorista', '14999991111'),
 ('Admin Teste', 'admin@teste.com', '$2y$10$equ0MNr2BgQb/EktZidEAOghQum08H2QcdNl4hijZXTYP3clUop5u', 'admin', '14999992222');
INSERT INTO criancas (responsavel_id, nome, data_nascimento, escola_id) VALUES
 (1, 'Ana Souza', '2016-03-10', 1),
 (1, 'Pedro Souza', '2018-07-21', 1);
INSERT INTO pulseiras (crianca_id, codigo_rfid_frente, codigo_rfid_verso, status) VALUES
 (1, 'PUL-001-F', 'PUL-001-V', 'ativa'),
 (2, 'PUL-002-F', 'PUL-002-V', 'inativa');
INSERT INTO veiculos (motorista_id, placa, modelo, capacidade) VALUES
 (2, 'ABC1D23', 'Van Escolar', 15);
INSERT INTO historico_trajetos (veiculo_id, latitude, longitude, velocidade) VALUES
 (1, -22.21500000, -49.94700000, 32.50);
