<?php

echo "Iniciando processamento do webhook...\n";
echo "--------------------------------------\n";

$arquivo_json = file_get_contents('pedido.json');
$dados_pedido = json_decode($arquivo_json, true);

if (!$dados_pedido) {
    die("Erro: Payload inválido ou vazio.\n");
}

$id = $dados_pedido['id_pedido'];
$cliente = $dados_pedido['cliente']['nome'];
$total = $dados_pedido['total'];

echo "Novo pedido recebido: #$id\n";
echo "Cliente: $cliente\n";
echo "Valor Total: R$ " . number_format($total, 2, ',', '.') . "\n";
echo "--------------------------------------\n";
echo "Validando itens para integração com ERP...\n";

$total_itens = 0;
foreach ($dados_pedido['itens'] as $item) {
    echo "- Processando SKU: " . $item['sku'] . " (" . $item['nome'] . ")\n";
    $total_itens += $item['quantidade'];
}

echo "--------------------------------------\n";
echo "Sucesso: $total_itens item(ns) validados e prontos para envio ao ERP.\n";

?>