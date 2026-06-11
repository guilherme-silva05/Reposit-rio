<h1>Lista de Produtos</h1>
<div style="margin-bottom: 15px;">
    <a href="?modulo=produtos&acao=cadastrar" style="display: inline-block; background-color: #28A745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold;">+ Novo Produto</a>
</div>
<table>
    <thead>
        <tr><th>#</th><th>Imagem</th><th>Nome do Produto</th><th>Preço</th><th>Ações</th></tr>
    </thead>
    <tbody>
        <?php if (empty($produtos)): ?>
            <tr><td colspan="5">Nenhum produto cadastrado.</td></tr>
        <?php else: ?>
            <?php foreach ($produtos as $indice => $produto): ?>
                <tr>
                    <td><?php echo $indice + 1; ?></td>
                    <td>
                        <?php if (!empty($produto->getImagem())): ?>
                            <img src="uploads/<?php echo htmlspecialchars($produto->getImagem()); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        <?php else: ?>
                            <span style="color: #999;">Sem foto</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($produto->getNome()); ?></td>
                    <td>R$ <?php echo number_format($produto->getPreco(), 2, ',', '.'); ?></td>
                    <td>
                        <a href="?modulo=produtos&acao=excluir&id=<?php echo $produto->getId(); ?>" onclick="return confirm('Tem certeza que deseja excluir?')" style="color: red; text-decoration: none; font-weight: bold;">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>