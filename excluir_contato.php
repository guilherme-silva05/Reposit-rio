<?php
require_once "config.php";

// (a) Recebe o ID do contato vindo da URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("ID de contato inválido.");
}

// TAREFA 25: Busca os dados do contato para mostrar na tela de confirmação
$stmt = $pdo->prepare('SELECT * FROM contatos WHERE id = ?');
$stmt->execute([$id]);
$contato = $stmt->fetch();

if (!$contato) {
    die("Contato não encontrado.");
}

// (b) Executa a exclusão REAL apenas se o formulário de confirmação foi submetido via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt_delete = $pdo->prepare('DELETE FROM contatos WHERE id = ?');
    $stmt_delete->execute([$id]);

    // (c) Redireciona de volta para a index
    header('Location: index.php');
    exit;
}

include "cabecalho.php";
?>

<div style="max-width: 500px; margin: 40px auto; font-family: Arial, sans-serif; border: 1px solid #DC3545; padding: 20px; border-radius: 8px; background-color: #FFF5F5;">
    <h2 style="color: #DC3545; margin-top: 0;">⚠️ Confirmar Exclusão</h2>
    <p>Tem certeza de que deseja excluir permanentemente o contato abaixo?</p>
    
    <div style="background-color: white; padding: 15px; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 20px;">
        <strong>Nome:</strong> <?php echo htmlspecialchars($contato['nome']); ?><br>
        <strong>E-mail:</strong> <?php echo htmlspecialchars($contato['email']); ?><br>
        <strong>Telefone:</strong> <?php echo htmlspecialchars($contato['telefone']); ?>
    </div>

    <form method="POST" action="">
        <button type="submit" style="background-color: #DC3545; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold; margin-right: 10px;">
            Sim, Excluir Contato
        </button>
        <a href="index.php" style="display: inline-block; background-color: #6C757D; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-weight: bold;">
            Não, Cancelar
        </a>
    </form>
</div>

<?php include "rodape.php"; ?>