<?php
// funcoes_clientes.php — Funções para o módulo de Clientes

// Busca todos os clientes ordenados por nome
function obterClientes(PDO $pdo): array {
    $stmt = $pdo->query('SELECT * FROM clientes ORDER BY nome');
    return $stmt->fetchAll();
}

// Renderiza a tabela HTML com a lista de clientes e botões de ação
function exibirTabelaClientes(array $clientes): void {
    if (empty($clientes)) {
        echo "<p>Nenhum cliente cadastrado.</p>";
        return;
    }

    echo "<table>\n";
    echo "  <thead>\n";
    echo "    <tr>
                <th>#</th>
                <th>Nome</th>
                <th>CPF</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Endereço</th>
                <th style='text-align: center;'>Ações</th>
              </tr>\n";
    echo "  </thead>\n";
    echo "  <tbody>\n";

    foreach ($clientes as $indice => $cliente) {
        $num      = $indice + 1;
        $id       = $cliente['id'];
        $nome     = htmlspecialchars($cliente['nome']);
        $cpf      = htmlspecialchars($cliente['cpf']);
        $email    = htmlspecialchars($cliente['email']);
        $fone     = htmlspecialchars($cliente['telefone']);
        $endereco = htmlspecialchars($cliente['endereco']);

        echo "    <tr>\n";
        echo "      <td>{$num}</td>\n";
        echo "      <td>{$nome}</td>\n";
        echo "      <td>{$cpf}</td>\n";
        echo "      <td>{$email}</td>\n";
        echo "      <td>{$fone}</td>\n";
        echo "      <td>{$endereco}</td>\n";
        echo "      <td style='text-align: center;'>\n";
        echo "        <a href='editar_cliente.php?id={$id}' style='background-color: #FFC107; color: black; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-weight: bold; margin-right: 5px;'>Editar</a>\n";
        echo "        <a href='excluir_cliente.php?id={$id}' style='background-color: #DC3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-weight: bold;'>Excluir</a>\n";
        echo "      </td>\n";
        echo "    </tr>\n";
    }

    echo "  </tbody>\n";
    echo "</table>\n";
}