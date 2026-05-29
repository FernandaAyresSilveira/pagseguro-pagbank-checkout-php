
# pagseguro-pagbank-checkout-php

Esta é um exemplo de uso da criação do Checkour do Pagbank/Pagseguro com a nova API Reference. 



## 1 - Criando o checkout
Momento das informações do cliente, com seus dados pessoais e sua compra e frete se houver.


## 2 - Recebendo os dados do checkout

Com a criação do checkout você receberá um array com dados que conterá o link para pagamento para o cliente ser direcionado.


## 3 - Após o pagamento, vem a notificação

Depois de realizado o pagamento, o cliente retorna ao seu site, lembre-se de colocar o retorno para que este vá a página que deseja. E, ao ser processado o pagamento a api envia um aviso com os dados da venda.

## Dicas importantes:

- Todo o teste acontece em Sandbox, crie seu token na área do desenvolvedor do Pagbank. O token de produção é criado dentro do seu Pagbank na área de Vendas/Integrações.

- Se estiver em testes use a url : https://sandbox.api.pagseguro.com/checkouts

- Se estive em produção use a url: https://api.pagseguro.com/checkouts

- Os valores aceitos são somente em centavos.