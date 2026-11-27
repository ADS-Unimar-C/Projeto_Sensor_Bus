<?php
/**
 * Interface Notificacao
 * Define o contrato para as estrategias de notificacao.
 * (Padrao Strategy - conforme aula 7)
 */
interface Notificacao {
    public function enviar($destinatario, $mensagem);
}
