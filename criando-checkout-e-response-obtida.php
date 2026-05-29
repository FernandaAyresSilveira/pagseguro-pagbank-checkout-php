
<?php

/*Aqui cria o checkout e informa um array  com o link para pagamento

Avisos importantes: 
- Seu token de testes deve ser criado na plataforma do desenvolvedor
- Se estiver em testes use 'https://sandbox.api.pagseguro.com/checkouts', caso contrário 'https://api.pagseguro.com/checkouts'
- Primeiro é realizada a integração de testes em seu site, com este criando o checkout você pode então entrar em contato para homologação.
- No ambiente de testes, o Pagbank oferece cartões de testes para concluir e receber avisos como se a compra fosse realemte efetivada.

*/
curl_setopt_array($curl, [
  CURLOPT_URL => "https://sandbox.api.pagseguro.com/checkouts",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => json_encode([
    'customer' => [
        'phone' => [
                'country' => '+55',
                'area' =>XX,
                'number' => XXXXXXXXX
        ],
        'name' =>  'Nome do cliente',
        'email' =>  'emaildocliente@gmail.com',
        'tax_id' => 11111111111
    ],
    'reference_id' => 58826,
    'expiration_date' => '2030-08-14T19:09:10-03:00',
    'items' => [
        [
                'reference_id' => '1',
                'name' => 'Livro As crônicas de Nárnia',
                'description' => 'Livro As crônicas de Nárnia',
                'quantity' => 1,
                'unit_amount' => 1900,//valor em centaos
                'image_url' => 'http://seusite.com.br'
        ],
        [
                'reference_id' => 'frete',
                'name' => 'Frete Correios',
                'description' => 'Envio pelos Correios',
                'quantity' => 1,
                'unit_amount' => 1990,//valor em centavos
                'image_url' => 'http://seusite.com.br'
        ]
    ],
    'discount_amount' => 0,
    'soft_descriptor' => 'Nome da Minha Loja',
    'redirect_url' => 'http://seusite.com.br/pagamento/58826',
    'notification_urls' => [
        'http://seusite.com.br/notificacao_pagseguro/58826'
    ],
    'payment_notification_urls' => [
        'http://seusite.com.br/notificacao_pagseguro/58826'
    ],
    'return_url' => 'http://seusite.com.br/notificacao_pagseguro/58826'
  ]),
  CURLOPT_HTTPHEADER => [
    "Authorization: Bearer <seutoken>",
    "Content-type: application/json",
    "accept: application/json"
  ],
]);

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);




//response obtida
$response = json_decode($response);
$id_checkout = explode('CHEC_', $response->id);
$id_checkout[1]= strtolower($id_checkout[1]);
$codigo = $id_checkout[1];

for ($i=0; $i <=2 ; $i++) { 

	if ($response->links[$i]->rel=="PAY") {
		$link_redirecionar = $response->links[$i]->href;
	}
	// code...
}


echo "<a href='$link_redirecionar'>Para pagar clique aqui</a>";


// aqui response completa
{"id":"CHEC_13ED2F8D-5C55-47A5-B384-4862A4AE0327","reference_id":"59399","expiration_date":"2030-08-14T19:09:10-03:00","created_at":"2026-05-29T16:35:25-03:00","status":"ACTIVE","customer":{"name":"Nome do cliente","email":"emaildocliente@gmail.com","tax_id":"11111111111","phone":{"country":"+55","area":"53","number":"984093617"}},"customer_modifiable":true,"items":[{"reference_id":"1","name":"Livro as crônicas de Nárnia","quantity":1,"description":"Livro as crônicas de Nárnia","unit_amount":1689,"image_url":"http://seusite.com.br","image_status":"WAITING_ANALYSIS"},{"reference_id":"frete","name":"Frete Registrado econômico","quantity":1,"description":"Envio pelos Correios","unit_amount":1889,"image_url":"http://seusite.com.br","image_status":"WAITING_ANALYSIS"}],"additional_amount":0,"discount_amount":0,"soft_descriptor":"Nome da Minha Loja","redirect_url":"http://seusite.com.br/pagamento/59399","return_url":"http://seusite.com.br/notificacao_pagseguro/59399","notification_urls":["http://seusite.com.br/notificacao_pagseguro/59399"],"payment_notification_urls":["http://seusite.com.br/notificacao_pagseguro/59399"],"links":[{"rel":"SELF","href":"https://sandbox.api.pagseguro.com/checkouts/CHEC_13ED2F8D-5C55-47A5-B384-4862A4AE0327","method":"GET"},{"rel":"PAY","href":"https://pagamento.sandbox.pagbank.com.br/pagamento?code=13ed2f8d-5c55-47a5-b384-4862a4ae0327","method":"GET"},{"rel":"INACTIVATE","href":"https://sandbox.api.pagseguro.com/checkouts/CHEC_13ED2F8D-5C55-47A5-B384-4862A4AE0327/inactivate","method":"POST"}],"origin":"CHECKOUT_WEB"}






?>