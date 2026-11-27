<?php
/**
 * Classe Alerta
 * Representa um alerta emitido pelo motorista do onibus.
 * Tipos: atraso, parada, acidente, transito.
 */
class Alerta {
    private $idMotorista;
    private $codigoPulsera;
    private $tipo;
    private $motivo;
    private $dataHora;

    public function __construct($idMotorista, $codigoPulsera, $tipo, $motivo) {
        $this->idMotorista = $idMotorista;
        $this->codigoPulsera = $codigoPulsera;
        $this->tipo = $tipo;
        $this->motivo = $motivo;
        $this->dataHora = date('Y-m-d H:i:s');
    }

    public function getIdMotorista() {
        return $this->idMotorista;
    }

    public function getCodigoPulsera() {
        return $this->codigoPulsera;
    }

    public function getTipo() {
        return $this->tipo;
    }

    public function getMotivo() {
        return $this->motivo;
    }

    public function getDataHora() {
        return $this->dataHora;
    }
}
