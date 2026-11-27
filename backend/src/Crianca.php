<?php
/**
 * Classe Criança
 * Representa a criança que vai na pulsera.
 */
class Crianca {
    private $codigoPulsera;
    private $nome;
    private $idResponsavel;

    public function __construct($codigoPulsera, $nome, $idResponsavel) {
        $this->codigoPulsera = $codigoPulsera;
        $this->nome = $nome;
        $this->idResponsavel = $idResponsavel;
    }

    public function getCodigoPulsera() {
        return $this->codigoPulsera;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getIdResponsavel() {
        return $this->idResponsavel;
    }
}
