<?php
// editar_cliente.php — Edição de Cliente
require_once "config.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { die("ID inválido."); }

// Busca os dados do cliente para pré-preenchimento
$stmt = $pdo->prepare('SELECT * FROM clientes WHERE id = ?');
$stmt->execute([$id]);
$cliente = $stmt->fetch();

if (!$cliente) { die("Cliente não encontrado."); }

$mensagem_erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome'] ?? '');
    $cpf      = trim($_POST['cpf'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');

    if (empty($nome) || empty($cpf)) {
        $mensagem_erro = "Nome e CPF são campos obrigatórios.";
    } elseif (strlen($cpf) !== 14) {
        $mensagem_erro = "O CPF precisa conter exatamente 14 caracteres.";
    } else {
        try {
            $stmt_up = $pdo->prepare('UPDATE clientes SET nome = ?, cpf = ?, email = ?, telefone = ?, endereco = ? WHERE id = ?');
            $stmt_up->execute([$nome, $cpf, $email, $telefone, $endereco, $id]);

            header('Location: clientes.php');
            exit;
        } catch (PDOException $e) {
            $mensagem_erro = "Erro ao atualizar dados: " . $e->getMessage();
        }
    }
}

include "cabecalho.php";
?>

<div style="max-width: 500px; margin: 20px auto; font-family: Arial, sans-serif;">
    <h2>Editar Cliente</h2>

    <?php if (!empty($mensagem_erro)): ?>
        <p style="color: red; font-weight: bold;"><?php echo $mensagem_erro; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div style="margin-bottom: 12px;">
            <label style="display: block; margin-bottom: 5px;">Nome Completo *</label>
            <input type="text" name="nome" value="<?php echo htmlspecialchars($cliente['nome']); ?>" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 12px;">
            <label style="display: block; margin-bottom: 5px;">CPF *</label>
            <input type="text" name="cpf" value="<?php echo htmlspecialchars($cliente['cpf']); ?>" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 12px;">
            <label style="display: block; margin-bottom: 5px;">E-mail</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($cliente['email']); ?>" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 12px;">
            <label style="display: block; margin-bottom: 5px;">Telefone</label>
            <input type="text" name="telefone" value="<?php echo htmlspecialchars($cliente['telefone']); ?>" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Endereço</label>
            <input type="text" name="endereco" value="<?php echo htmlspecialchars($cliente['endereco']); ?>" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <button type="submit" style="background-color: #FFC107; color: black; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%;">
            Salvar Alterações
        </button>
    </form>
    <p style="text-align: center; margin-top: 15px;"><a href="clientes.php" style="color: #666; text-decoration: none;">← Cancelar</a></p>
</div>

<?php include "rodape.php"; ?>