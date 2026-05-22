<?php
// 1. Importa as configurações do banco de dados
require_once "config.php";

// Criamos uma variável vazia para guardar mensagens de erro, se houver
$mensagem_erro = "";

// 2. Verifica se o usuário apertou o botão de enviar (método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // O trim() limpa espaços em branco inúteis no começo e no fim do texto
    $nome     = trim($_POST['nome'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    // TAREFA 20: Validação básica (Nome e E-mail são obrigatórios)
    if (empty($nome) || empty($email)) {
        $mensagem_erro = "Por favor, preencha os campos obrigatórios: Nome e E-mail!";
    } else {
        // TAREFA 19: Prepared Statement contra hackers (SQL Injection)
        // Primeiro, enviamos a estrutura do comando com pontos de interrogação (?)
        $stmt = $pdo->prepare('INSERT INTO contatos (nome, email, telefone) VALUES (?, ?, ?)');
        
        // Depois, enviamos os dados reais separados. O banco sabe que isso é só texto seguro!
        $stmt->execute([$nome, $email, $telefone]);

        // Se deu tudo certo, joga o usuário de volta para a página inicial
        header('Location: index.php');
        exit;
    }
}

// 3. Importa o cabeçalho visual da página
include "cabecalho.php";
?>

<div style="max-width: 400px; margin: 20px auto; font-family: Arial, sans-serif;">
    <h2>Cadastrar Novo Contato</h2>

    <?php if (!empty($mensagem_erro)): ?>
        <p style="color: red; font-weight: bold;"><?php echo $mensagem_erro; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Nome *</label>
            <input type="text" name="nome" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">E-mail *</label>
            <input type="email" name="email" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Telefone</label>
            <input type="text" name="telefone" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" placeholder="(00) 00000-0000">
        </div>

        <button type="submit" style="background-color: #007BFF; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%;">
            Salvar Contato
        </button>
    </form>

    <p style="margin-top: 20px; text-align: center;">
        <a href="index.php" style="color: #666; text-decoration: none;">← Voltar para a lista</a>
    </p>
</div>

<?php 
// 4. Importa o rodapé do sistema
include "rodape.php"; 
?>