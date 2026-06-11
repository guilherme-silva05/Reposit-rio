<h1>Cadastrar Novo Produto</h1>

<form method="POST" action="?modulo=produtos&acao=cadastrar" enctype="multipart/form-data" style="max-width: 500px; margin-top: 20px;">
    <div style="margin-bottom: 12px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Nome do Produto *</label>
        <input type="text" name="nome" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 12px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Preço (R$) *</label>
        <input type="number" step="0.01" name="preco" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 20px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Imagem do Produto</label>
        <input type="file" name="imagem" accept="image/*" style="width: 100%; padding: 8px;">
    </div>

    <button type="submit" style="background-color: #007BFF; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-weight: bold;">Salvar Produto</button>
    <a href="?modulo=produtos&acao=listar" style="margin-left: 15px; color: #666; text-decoration: none;">Voltar</a>
</form>