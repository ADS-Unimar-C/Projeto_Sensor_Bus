<?php
/**
 * Classe NotificacaoApp
 * Estrategia de notificacao que simula o envio
 * feito pelo app do responsavel (push).
 */
class NotificacaoApp implements Notificacao {
    public function enviar($destinatario, $mensagem) {
        // TODO: integrar com o servico de push (Firebase/APNs) ou WhatsApp/SMS
        return true;
    }
}
