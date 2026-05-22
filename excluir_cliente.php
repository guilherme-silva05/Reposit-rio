<?php
// excluir_cliente.php — Exclusão Segura de Cliente
require_once "config.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { die("ID inválido."); }

$stmt = $pdo->prepare('SELECT * FROM clientes WHERE id = ?');
$stmt->execute([$id]);
$cliente = $stmt->fetch();

if (!$cliente) { die("Cliente não encontrado."); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt_del = $pdo->prepare('DELETE FROM clientes WHERE id = ?');
    $stmt_del->execute([$id]);

    header('Location: clientes.php');
    exit;
}

include "cabecalho.php";
?>

<div style="max-width: 500px; margin: 40px auto; font-family: Arial, sans-serif; border: 1px solid #DC3545; padding: 20px; border-radius: 8px; background-color: #FFF5F5;">
    <h2 style="color: #DC3545; margin-top: 0;">⚠️ Confirmar Exclusão de Cliente</h2>
    <p>Tem certeza de que deseja excluir permanentemente o cliente abaixo?</p>
    
    <div style="background-color: white; padding: 15px; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 20px;">
        <strong>Nome:</strong> <?php echo htmlspecialchars($cliente['nome']); ?><br>
        <strong>CPF:</strong> <?php echo htmlspecialchars($cliente['cpf']); ?><br>
        <strong>E-mail:</strong> <?php echo htmlspecialchars($cliente['email']); ?>
    </div>

    <form method="POST" action="">
        <button type="submit" style="background-color: #DC3545; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold; margin-right: 10px;">
            Sim, Excluir Cliente
        </button>
        <a href="clientes.php" style="display: inline-block; background-color: #6C757D; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-weight: bold;">
            Não, Cancelar
        </a>
    </form>
</div>

<?php include "rodape.php"; ?>