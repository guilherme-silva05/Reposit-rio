<h2>Cadastrar Novo Contato</h2>

<form method="POST" action="?acao=cadastrar">
    <div style="margin-bottom: 15px;">
        <label>Nome:</label><br>
        <input type="text" name="nome" required style="width: 100%; padding: 8px;">
    </div>
    <div style="margin-bottom: 15px;">
        <label>E-mail:</label><br>
        <input type="email" name="email" required style="width: 100%; padding: 8px;">
    </div>
    <div style="margin-bottom: 15px;">
        <label>Telefone:</label><br>
        <input type="text" name="telefone" style="width: 100%; padding: 8px;">
    </div>
    <button type="submit" style="background-color: #007BFF; color: white; padding: 10px 15px; border: none; cursor: pointer; font-weight:bold;">Salvar Contato</button>
    <a href="index.php" style="margin-left: 10px; color:#666;">Cancelar</a>
</form>