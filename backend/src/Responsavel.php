<?php
/**
 * Classe Responsavel
 * Representa o responsavel (pai ou mae) que possui uma ou mais criancas.
 * Um responsavel pode ter varios filhos, cada um com a sua propria pulsera.
 */
class Responsavel {
    private $id;
    private $nome;
    private $email;
    private $senhaHash;
    private $criancas = [];

    public function __construct($id, $nome, $email, $senhaHash) {
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
        $this->senhaHash = $senhaHash;
        $this->criancas = [];
    }

    public function getId() {
        return $this->id;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getSenhaHash() {
        return $this->senhaHash;
    }

    public function getCriancas() {
        return $this->criancas;
    }

    public function adicionarCrianca(Crianca $crianca) {
        $this->criancas[] = $crianca;
    }
}
