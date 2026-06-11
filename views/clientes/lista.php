<h1>Lista de Clientes</h1>
<div style="margin-bottom: 15px;">
    <a href="?modulo=clientes&acao=cadastrar" style="display: inline-block; background-color: #28A745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold;">+ Novo Cliente</a>
</div>
<table>
    <thead>
        <tr><th>#</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Ações</th></tr>
    </thead>
    <tbody>
        <?php if (empty($clientes)): ?>
            <tr><td colspan="5">Nenhum cliente cadastrado.</td></tr>
        <?php else: ?>
            <?php foreach ($clientes as $indice => $cliente): ?>
                <tr>
                    <td><?php echo $indice + 1; ?></td>
                    <td><?php echo htmlspecialchars($cliente->getNome()); ?></td>
                    <td><?php echo htmlspecialchars($cliente->getEmail()); ?></td>
                    <td><?php echo htmlspecialchars($cliente->getTelefone()); ?></td>
                    <td>
                        <a href="?modulo=clientes&acao=excluir&id=<?php echo $cliente->getId(); ?>" onclick="return confirm('Tem certeza que deseja excluir?')" style="color: red; text-decoration: none; font-weight: bold;">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>