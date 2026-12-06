# Simulador de webhook de pedidos → ERP

Script em PHP que simula o recebimento de um webhook de pedido de e-commerce e valida os itens antes do envio para o ERP.

## O que faz

- Lê o payload do pedido (`pedido.json`, com dados fictícios)
- Valida se o JSON está correto
- Mostra cliente, total e cada SKU processado
- Soma os itens e confirma que estão prontos para integração

```bash
php index.php
```

## Stack

PHP · JSON
