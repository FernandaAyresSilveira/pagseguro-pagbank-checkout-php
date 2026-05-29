<?php
//Leitura de dados recebidos
$json_event = file_get_contents('php://input', true);
$event = json_decode($json_event);

//reponse completa obtida
{"id":"ORDE_04B76D4E-3273-4996-B556-83A93DB9D00E","reference_id":"58826","created_at":"2026-05-29T16:38:25.239-03:00","customer":{"name":"EDUARDO LEMOS SILVEIRA","email":"emaildocliente@gmail.com","tax_id":"1111111111","phones":[{"type":"MOBILE","country":"55","area":"xx","number":"xxxxxxxxx"}]},"items":[{"reference_id":"1","name":"Livro As crônicas de Nárnia","quantity":1,"unit_amount":1689},{"reference_id":"frete","name":"Frete Registrado econômico","quantity":1,"unit_amount":1889}],"charges":[{"id":"CHAR_E6BCFAE4-EF38-41DC-ACAE-AC647C35ACC7","reference_id":"58826","status":"PAID","created_at":"2026-05-29T16:38:25.879-03:00","paid_at":"2026-05-29T16:38:27.000-03:00","amount":{"value":3578,"currency":"BRL","summary":{"total":3578,"paid":3578,"refunded":0,"incremented":0}},"payment_response":{"code":"20000","message":"SUCESSO","reference":"032416400102","raw_data":{"authorization_code":"145803","nsu":"032416400102","reason_code":"00"}},"payment_method":{"type":"CREDIT_CARD","installments":1,"capture":true,"card":{"brand":"visa","first_digits":"453962","last_digits":"2097","exp_month":"12","exp_year":"2030","holder":{"name":"EDUARDO SILVEIRA","tax_id":"1111111111"},"country":"BRA"},"soft_descriptor":"PontodoGibi"},"links":[{"rel":"SELF","href":"https://internal.sandbox.api.pagseguro.com/charges/CHAR_E6BCFAE4-EF38-41DC-ACAE-AC647C35ACC7","media":"application/json","type":"GET"},{"rel":"CHARGE.CANCEL","href":"https://internal.sandbox.api.pagseguro.com/charges/CHAR_E6BCFAE4-EF38-41DC-ACAE-AC647C35ACC7/cancel","media":"application/json","type":"POST"}],"metadata":{"ps_order_id":"ORDE_04B76D4E-3273-4996-B556-83A93DB9D00E"}}],"notification_urls":["http://seusite.com.br/carrinho/retorno_pagseguro/58826"],"links":[{"rel":"SELF","href":"https://sandbox.api.pagseguro.com/orders/ORDE_04B76D4E-3273-4996-B556-83A93DB9D00E","media":"application/json","type":"GET"},{"rel":"PAY","href":"https://sandbox.api.pagseguro.com/orders/ORDE_04B76D4E-3273-4996-B556-83A93DB9D00E/pay","media":"application/json","type":"POST"}]}



//Dados a serem analisados no sistema
$mensagem_status = $event->charges[0]->payment_response->message;
$pagamento_status = $event->charges[0]->status;
$pedido_retorno_id =  intval($event->reference_id);				



?>