<?php
/**
 * Classe Pulsera
 * Responsavel por representar a pulseira da criança.
 * A pulsera possui um codigo unico e um status (Ativa / Bloqueada).
 */
class Pulsera {
    const ATIVA = 'Ativa';
    const BLOQUEADA = 'Bloqueada';

    private $codigo;
    private $status;

    public function __construct($codigo, $status = self::ATIVA) {
        $this->codigo = $codigo;
        $this->status = $status;
    }

    public static function paraBanco($status) {
        $status = strtolower(trim((string) $status));
        if ($status === 'ativa') return 'ativa';
        if ($status === 'bloqueada' || $status === 'inativa') return 'inativa';
        if ($status === 'perdida') return 'perdida';
        return null;
    }

    public function getCodigo() {
        return $this->codigo;
    }

    public function getStatus() {
        return $this->status;
    }

    public function isBloqueada() {
        return $this->status === self::BLOQUEADA;
    }

    public function bloquear() {
        $this->status = self::BLOQUEADA;
        return $this;
    }

    public function ativar() {
        $this->status = self::ATIVA;
        return $this;
    }
}
