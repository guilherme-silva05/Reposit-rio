<?php
// cadastro_cliente.php — Cadastro de Clientes
require_once "config.php";

$mensagem_erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome'] ?? '');
    $cpf      = trim($_POST['cpf'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');

    // Validação de obrigatoriedade
    if (empty($nome) || empty($cpf)) {
        $mensagem_erro = "Os campos Nome e CPF são obrigatórios!";
    } 
    // TAREFA 29: Validação simples de tamanho e formato do CPF (exatamente 14 caracteres)
    elseif (strlen($cpf) !== 14) {
        $mensagem_erro = "Formato de CPF inválido! Use a máscara: 000.000.000-00";
    } 
    else {
        try {
            // Prepared statements contra SQL Injection
            $stmt = $pdo->prepare('INSERT INTO clientes (nome, cpf, email, telephone, endereco) VALUES (?, ?, ?, ?, ?)');
            
            // ATENÇÃO: se no seu banco a coluna estiver em português como "telefone", mude abaixo:
            $stmt = $pdo->prepare('INSERT INTO clientes (nome, cpf, email, telefone, endereco) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$nome, $cpf, $email, $telefone, $endereco]);

            header('Location: clientes.php');
            exit;
        } catch (PDOException $e) {
            // Como o CPF é UNIQUE, se tentar cadastrar um repetido, cairá aqui
            if ($e->getCode() == 23000) {
                $mensagem_erro = "Erro: Este CPF já está cadastrado no sistema!";
            } else {
                $mensagem_erro = "Erro no banco de dados: " . $e->getMessage();
            }
        }
    }
}

include "cabecalho.php";
?>

<div style="max-width: 500px; margin: 20px auto; font-family: Arial, sans-serif;">
    <h2>Cadastrar Novo Cliente</h2>

    <?php if (!empty($mensagem_erro)): ?>
        <p style="color: red; font-weight: bold;"><?php echo $mensagem_erro; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div style="margin-bottom: 12px;">
            <label style="display: block; margin-bottom: 5px;">Nome Completo *</label>
            <input type="text" name="nome" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 12px;">
            <label style="display: block; margin-bottom: 5px;">CPF * (Formato: 000.000.000-00)</label>
            <input type="text" name="cpf" placeholder="000.000.000-00" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 12px;">
            <label style="display: block; margin-bottom: 5px;">E-mail</label>
            <input type="email" name="email" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 12px;">
            <label style="display: block; margin-bottom: 5px;">Telefone</label>
            <input type="text" name="telefone" placeholder="(00) 00000-0000" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Endereço Residencial</label>
            <input type="text" name="endereco" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <button type="submit" style="background-color: #28A745; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%;">
            Salvar Cliente
        </button>
    </form>
    <p style="text-align: center; margin-top: 15px;"><a href="clientes.php" style="color: #666; text-decoration: none;">← Voltar</a></p>
</div>

<?php include "rodape.php"; ?>