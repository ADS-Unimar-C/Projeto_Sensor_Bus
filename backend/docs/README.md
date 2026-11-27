# Pulsar API - Documentacao dos Endpoints

Base URL (local): `http://localhost/pulsar-api`
Respostas sempre em JSON com `sucesso` (true/false); em erro vem `mensagem`.
Parametros podem ir em JSON (`Content-Type: application/json`) ou form-data.
Banco: `transporte_escolar` (arquivo `database/sensor_bus.sql`).

## Instalacao
1. Copie a pasta para `htdocs/pulsar-api`.
2. Rode `database/sensor_bus.sql` no MySQL (o banco do projeto).
3. (Opcional, so para teste) rode `database/seed_teste.sql`: cria usuarios, crianca, pulseiras, veiculo e uma posicao GPS.
4. Ajuste usuario/senha em `conexao.php` (ou variaveis `DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS`).
5. Usuarios de teste (senha `123456`): `pai@teste.com`, `motorista@teste.com`, `admin@teste.com`.

## Convencoes
- `id_aluno` = `criancas.id`; `id_responsavel` = `usuarios.id` do pai.
- Pulseira tem 2 codigos RFID: **frente = embarque**, **verso = desembarque**.
- Status da pulseira no banco: `ativa`, `inativa`, `perdida`. A API chama o bloqueio de `bloqueada` (grava `inativa`).
  Qualquer status diferente de `ativa` impede o registro de leituras.

## 1. Login - `POST /login.php`
Entrada: `{ "email": "pai@teste.com", "senha": "123456" }`
Sucesso (200): `{ "sucesso": true, "usuario": { "id", "nome", "email", "telefone", "tipo": "pai|motorista|admin", "id_veiculo" (so motorista) } }`
Erros: 400 campos faltando | 401 credenciais invalidas | 405 metodo.

## 2. Registrar leitura - `POST /registrar_leitura.php`
Entrada:
```json
{ "codigo_pulseira": "PUL-001-F", "tipo_evento": "embarque", "id_veiculo": 1 }
```
- `codigo_pulseira`: codigo RFID lido (frente ou verso).
- `tipo_evento`: `embarque` | `desembarque`. Opcional: se omitido, e deduzido pelo lado lido. Se vier e divergir do lado (ex.: verso + embarque) -> 422.
- `id_veiculo` (ou `id_motorista`, que resolve o veiculo do motorista). Obrigatorio um dos dois.
- `foto_capturada_url`: opcional.
Sucesso (201): `{ "sucesso": true, "leitura": { "id", "id_aluno", "aluno", "id_veiculo", "tipo_evento", "tipo_evento_banco", "data_hora" } }`
Erros: 400 parametro invalido/faltando | 403 pulseira bloqueada (nada e gravado) | 404 pulseira ou veiculo nao encontrado | 422 pulseira sem crianca / lado diverge do tipo.

## 3. Status do aluno - `GET /status_aluno.php?id_aluno=1` ou `?id_responsavel=1`
```json
{ "sucesso": true, "alunos": [ {
  "id_aluno": 1, "nome": "Ana Souza", "status_pulseira": "ativa",
  "ultimo_evento": "embarque_frente", "status": "no_onibus",
  "horario": "2026-11-22 18:15:46", "placa_veiculo": "ABC1D23",
  "localizacao": { "latitude": -22.215, "longitude": -49.947, "velocidade": 32.5, "atualizado_em": "..." } } ] }
```
`status`: `no_onibus` | `fora_do_onibus` | `sem_registro`.
`localizacao` (ultima posicao do veiculo em `historico_trajetos`) vem preenchida apenas quando a crianca esta no onibus; senao `null`.
Erros: 400 sem id | 404 nenhum aluno.

## 4. Bloqueio remoto - `POST /bloquear_pulseira.php`
Entrada: `{ "id_aluno": 2, "status": "bloqueada" }` (`bloqueada` ou `ativa`; tambem aceita `inativa` e `perdida`)
Sucesso (200): `{ "sucesso": true, "mensagem": "...", "aluno": { "id_aluno", "nome", "status_pulseira": "inativa", "bloqueada": true } }`
Erros: 400 parametro invalido | 404 aluno nao encontrado ou sem pulseira.

## 5. Alerta - `POST /alertar.php`

Entrada:
```json
{
  "id_motorista": 2,
  "codigo_pulseira": "PUL-001-F",
  "tipo": "atraso",
  "motivo": "Atraso na rota para a escola"
}
```

- `id_motorista`: motorista que esta dirigindo o onibus.
- `codigo_pulseira`: codigo RFID (frente ou verso) da crianca no onibus.
- `tipo`: `atraso` | `parada` | `acidente` | `transito`.
- `motivo`: motivo do alerta (informado pelo motorista).

Sucesso (200): `{ "sucesso": true, "alerta": { "id_motorista", "codigo_pulseira", "tipo", "motivo" } }`

Erros: 400 parametros invalidos/faltando | 404 pulseira nao encontrada.

A notificacao e enviada ao responsavel da crianca com o motivo do alerta.

## Compatibilidade
`index.php?acao=login|registro_leitura|consulta|bloqueio` continua funcionando e aponta para os endpoints acima.
