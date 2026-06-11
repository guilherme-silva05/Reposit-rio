<h1>Cadastrar Novo Cliente</h1>

<form method="POST" action="?modulo=clientes&acao=cadastrar" style="max-width: 500px; margin-top: 20px;">
    <div style="margin-bottom: 12px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Nome do Cliente *</label>
        <input type="text" name="nome" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 12px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">E-mail *</label>
        <input type="email" name="email" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 20px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Telefone</label>
        <input type="text" name="telefone" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <button type="submit" style="background-color: #007BFF; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-weight: bold;">Salvar Cliente</button>
    <a href="?modulo=clientes&acao=listar" style="margin-left: 15px; color: #666; text-decoration: none;">Voltar</a>
</form>