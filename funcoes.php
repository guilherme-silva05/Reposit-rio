<?php
// funcoes.php — funções reutilizáveis

/**
 * Retorna o array de contatos vindo do banco de dados.
 */
// Altere a função obterContatos para que ela fique exatamente assim:
// TAREFA 40: Modificada para aceitar busca, página e quantidade por página
function obterContatos(PDO $pdo, string $busca = '', int $pagina = 1, int $porPagina = 5): array {
    // Cálculo do OFFSET (quantos contatos pular)
    // Ex: Página 1: (1 - 1) * 5 = 0 (não pula nenhum)
    // Ex: Página 2: (2 - 1) * 5 = 5 (pula os 5 primeiros e mostra do 6 ao 10)
    $offset = ($pagina - 1) * $porPagina;
    
    // O sinal de % serve para o LIKE achar correspondências no início, meio ou fim do texto
    $termo  = '%' . $busca . '%';
    
    $sql = 'SELECT * FROM contatos 
            WHERE nome LIKE ? OR email LIKE ? 
            ORDER BY nome 
            LIMIT ? OFFSET ?';
            
    $stmt = $pdo->prepare($sql);
    
    // Como ATTR_EMULATE_PREPARES está desativado (false) no config.php, 
    // precisamos passar os números do LIMIT e OFFSET explicitamente como inteiros (PARAM_INT)
    $stmt->bindValue(1, $termo, PDO::PARAM_STR);
    $stmt->bindValue(2, $termo, PDO::PARAM_STR);
    $stmt->bindValue(3, $porPagina, PDO::PARAM_INT);
    $stmt->bindValue(4, $offset, PDO::PARAM_INT);
    
    $stmt->execute();
    return $stmt->fetchAll();
}

// TAREFA 41: Conta o total de contatos que batem com a pesquisa (necessário para o cálculo das páginas)
function contarContatos(PDO $pdo, string $busca = Silber): int {
    $termo = '%' . $busca . '%';
    
    $sql = 'SELECT COUNT(*) FROM contatos WHERE nome LIKE ? OR email LIKE ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$termo, $termo]);
    
    // fetchColumn() pega diretamente o número resultante do COUNT(*)
    return (int) $stmt->fetchColumn();
}

/**
 * Renderiza a tabela HTML com a lista de contatos.
 */
function exibirTabelaContatos(array $contatos): void {
    if (empty($contatos)) {
        echo "<p>Nenhum contato encontrado.</p>";
        return;
    }

    echo "<table>\n";
    echo "  <thead>\n";
    // TAREFA 22: Adicionamos a coluna "Ações" no cabeçalho
    echo "    <tr><th>#</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th style='text-align: center;'>Ações</th></tr>\n";
    echo "  </thead>\n";
    echo "  <tbody>\n";

    foreach ($contatos as $indice => $contato) {
        $num   = $indice + 1;
        $id    = $contato['id']; // Puxa o ID real do banco de dados
        $nome  = htmlspecialchars($contato['nome']);
        $email = htmlspecialchars($contato['email']);
        $fone  = htmlspecialchars($contato['telefone']);

        echo "    <tr>\n";
        echo "      <td>{$num}</td>\n";
        echo "      <td>{$nome}</td>\n";
        echo "      <td>{$email}</td>\n";
        echo "      <td>{$fone}</td>\n";
        // TAREFA 22: Links apontando para as páginas passando o ?id=X correspondente
        echo "      <td style='text-align: center;'>\n";
        echo "        <a href='editar_contato.php?id={$id}' style='background-color: #FFC107; color: black; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-weight: bold; margin-right: 5px;'>Editar</a>\n";
        echo "        <a href='excluir_contato.php?id={$id}' style='background-color: #DC3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-weight: bold;'>Excluir</a>\n";
        echo "      </td>\n";
        echo "    </tr>\n";
    }

    echo "  </tbody>\n";
    echo "</table>\n";
}