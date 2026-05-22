<?php
// produtos.php — Listagem de Produtos
require_once "config.php";
include      "cabecalho.php";
require_once "funcoes_produtos.php";

echo '<h2>Gerenciamento de Produtos</h2>';

echo '<div style="margin-top: 20px; margin-bottom: 10px;">';
echo '  <a href="cadastro_produto.php" style="display: inline-block; background-color: #007BFF; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold;">+ Novo Produto</a>';
echo '</div>';

$produtos = obterProdutos($pdo);
exibirTabelaProdutos($produtos);

include "rodape.php";
?>