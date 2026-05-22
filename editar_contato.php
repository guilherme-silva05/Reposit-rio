<?php
require_once "config.php";

// (a) Recebe o ID via GET enviado pela URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("ID de contato inválido.");
}

// (b) Busca os dados atuais do contato no banco para pré-preencher o formulário
$stmt = $pdo->prepare('SELECT * FROM contatos WHERE id = ?');
$stmt->execute([$id]);
$contato = $stmt->fetch();

if (!$contato) {
    die("Contato não encontrado.");
}

$mensagem_erro = "";

// (d) Processa o formulário de atualização quando enviado por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    if (empty($nome) || empty($email)) {
        $mensagem_erro = "Por favor, preencha os campos obrigatórios: Nome e E-mail!";
    } else {
        // Executa o UPDATE de forma segura usando prepared statements
        $stmt_update = $pdo->prepare('UPDATE contatos SET nome = ?, email = ?, telefone = ? WHERE id = ?');
        $stmt_update->execute([$nome, $email, $telefone, $id]);

        header('Location: index.php');
        exit;
    }
}

include "cabecalho.php";
?>

<div style="max-width: 400px; margin: 20px auto; font-family: Arial, sans-serif;">
    <h2>Editar Contato</h2>

    <?php if (!empty($mensagem_erro)): ?>
        <p style="color: red; font-weight: bold;"><?php echo $mensagem_erro; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Nome *</label>
            <input type="text" name="nome" value="<?php echo htmlspecialchars($contato['nome']); ?>" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">E-mail *</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($contato['email']); ?>" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Telefone</label>
            <input type="text" name="telefone" value="<?php echo htmlspecialchars($contato['telefone']); ?>" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <button type="submit" style="background-color: #28A745; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%;">
            Salvar Alterações
        </button>
    </form>

    <p style="margin-top: 20px; text-align: center;">
        <a href="index.php" style="color: #666; text-decoration: none;">← Cancelar e Voltar</a>
    </p>
</div>

<?php include "rodape.php"; ?>