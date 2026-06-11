<h1>Lista de Contatos</h1>
<div style="margin-bottom: 15px;">
    <a href="?modulo=contatos&&acao=cadastrar" style="display: inline-block; background-color: #28A745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold;">+ Novo Contato</a>
</div>
<table>
    <thead>
        <tr><th>#</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Ações</th></tr>
    </thead>
    <tbody>
        <?php if (empty($contatos)): ?>
            <tr><td colspan="5">Nenhum contato cadastrado.</td></tr>
        <?php else: ?>
            <?php foreach ($contatos as $indice => $contato): ?>
                <tr>
                    <td><?php echo $indice + 1; ?></td>
                    <td><?php echo htmlspecialchars($contato->getNome()); ?></td>
                    <td><?php echo htmlspecialchars($contato->getEmail()); ?></td>
                    <td><?php echo htmlspecialchars($contato->getTelefone()); ?></td>
                    <td>
                        <a href="?modulo=contatos&acao=excluir&id=<?php echo $contato->getId(); ?>" onclick="return confirm('Tem certeza que deseja excluir?')" style="color: red; text-decoration: none; font-weight: bold;">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>