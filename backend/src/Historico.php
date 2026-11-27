<?php
/**
 * Historico: representa e persiste uma leitura de embarque/desembarque.
 */
class Historico {
    const EMBARQUE = 'embarque';
    const DESEMBARQUE = 'desembarque';

    private $codigoPulsera;
    private $tipo;
    private $dataHora;

    public function __construct($codigoPulsera, $tipo) {
        $this->codigoPulsera = $codigoPulsera;
        $this->tipo = $tipo;
        $this->dataHora = date('Y-m-d H:i:s');
    }

    public function getCodigoPulsera() { return $this->codigoPulsera; }
    public function getTipo() { return $this->tipo; }
    public function getDataHora() { return $this->dataHora; }

    public static function tipoValido($tipo) {
        return in_array($tipo, [self::EMBARQUE, self::DESEMBARQUE], true);
    }

    public static function tipoParaBanco($tipo) {
        if ($tipo === self::EMBARQUE) return 'embarque_frente';
        if ($tipo === self::DESEMBARQUE) return 'desembarque_verso';
        throw new InvalidArgumentException('Tipo de evento invalido');
    }

    public function salvar(PDO $pdo, $idPulseira, $idVeiculo, $foto = null) {
        $stmt = $pdo->prepare(
            'INSERT INTO eventos_leituras
             (pulseira_id, veiculo_id, tipo_evento, status_validacao, foto_capturada_url)
             VALUES (:pulseira, :veiculo, :tipo, 1, :foto)'
        );
        $stmt->execute([
            ':pulseira' => (int) $idPulseira,
            ':veiculo' => (int) $idVeiculo,
            ':tipo' => self::tipoParaBanco($this->tipo),
            ':foto' => $foto,
        ]);
        return (int) $pdo->lastInsertId();
    }
}
