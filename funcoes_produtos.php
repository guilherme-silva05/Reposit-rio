<?php
// funcoes_produtos.php — Funções para o módulo de Produtos

// Busca todos os produtos ordenados por nome
function obterProdutos(PDO $pdo): array {
    $stmt = $pdo->query('SELECT * FROM produtos ORDER BY nome');
    return $stmt->fetchAll();
}

// Renderiza a tabela HTML com a lista de produtos
function exibirTabelaProdutos(array $produtos): void {
    if (empty($produtos)) {
        echo "<p>Nenhum produto cadastrado.</p>";
        return;
    }

    echo "<table>\n";
    echo "  <thead>\n";
    echo "    <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Preço</th>
                <th>Estoque</th>
              </tr>\n";
    echo "  </thead>\n";
    echo "  <tbody>\n";

    foreach ($produtos as $indice => $produto) {
        $num       = $indice + 1;
        $nome      = htmlspecialchars($produto['nome']);
        $descricao = htmlspecialchars($produto['descricao']);
        
        // TAREFA 34: Formata o preço para o padrão brasileiro (R$ X.XXX,XX)
        $precoFormatado = 'R$ ' . number_format($produto['preco'], 2, ',', '.');
        $estoque        = (int)$produto['estoque'];
        
        // TAREFA 34: Verifica se o produto tem imagem, senão coloca uma padrão vazia
        $imagemUrl = 'https://placehold.co/50x50?text=Sem+Foto';
        if (!empty($produto['imagem']) && file_exists('uploads/' . $produto['imagem'])) {
            $imagemUrl = 'uploads/' . $produto['imagem'];
        }

        echo "    <tr>\n";
        echo "      <td>{$num}</td>\n";
        // Miniatura da imagem ajustada para 50px de largura
        echo "      <td><img src='{$imagemUrl}' alt='{$nome}' style='width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc;'></td>\n";
        echo "      <td>{$nome}</td>\n";
        echo "      <td>{$descricao}</td>\n";
        echo "      <td>{$precoFormatado}</td>\n";
        echo "      <td>{$estoque} un</td>\n";
        echo "    </tr>\n";
    }

    echo "  </tbody>\n";
    echo "</table>\n";
}