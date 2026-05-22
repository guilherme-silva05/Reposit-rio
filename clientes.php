<?php
// clientes.php — Listagem Geral de Clientes

require_once "config.php";
include      "cabecalho.php";
require_once "funcoes_clientes.php";

echo '<h2>Gerenciamento de Clientes</h2>';

// Botão elegante para cadastrar novo cliente
echo '<div style="margin-top: 20px; margin-bottom: 10px;">';
echo '  <a href="cadastro_cliente.php" style="display: inline-block; background-color: #28A745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold;">+ Novo Cliente</a>';
echo '</div>';

// Puxa e exibe a tabela
$clientes = obterClientes($pdo);
exibirTabelaClientes($clientes);

include "rodape.php";
?>