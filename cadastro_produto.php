<?php
// cadastro_produto.php — Cadastro de Produtos com upload
require_once "config.php";

$mensagem_erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome      = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    
    // Substitui a vírgula por ponto caso o usuário digite no padrão brasileiro (ex: 29,90 -> 29.90)
    $preco     = str_replace(',', '.', trim($_POST['preco'] ?? ''));
    $estoque   = trim($_POST['estoque'] ?? '');
    $nomeArquivoSalvo = null; // Começa vazio se não enviarem foto

    // TAREFA 38: Validações numéricas e de campos obrigatórios
    if (empty($nome) || $preco === '' || $estoque === '') {
        $mensagem_erro = "Por favor, preencha o Nome, Preço e Estoque!";
    } elseif (!is_numeric($preco) || $preco < 0) {
        $mensagem_erro = "O preço deve ser um número positivo!";
    } elseif (!filter_var($estoque, FILTER_VALIDATE_INT) && $estoque !== '0' || $estoque < 0) {
        $mensagem_erro = "O estoque deve ser um número inteiro não negativo (0, 1, 2...)!";
    } else {
        // TAREFA 36: Processamento do upload da imagem
        if (!empty($_FILES['imagem']['name']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $extensao   = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $permitidos = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array(strtolower($extensao), $permitidos)) {
                $mensagem_erro = 'Tipo de imagem não permitido! Use apenas: JPG, JPEG, PNG ou WEBP.';
            } else {
                // Segurança: Gera um nome único aleatório para evitar conflito ou códigos maliciosos
                $nomeArquivoSalvo = uniqid('prod_') . '.' . $extensao;
                
                // Move o arquivo temporário para a nossa pasta real 'uploads/'
                move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeArquivoSalvo);
            }
        }

        // Se não houver erro de validação ou de imagem até aqui, grava no banco
        if (empty($mensagem_erro)) {
            $stmt = $pdo->prepare('INSERT INTO produtos (nome, descricao, preco, estoque, imagem) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$nome, $descricao, $preco, $estoque, $nomeArquivoSalvo]);

            header('Location: produtos.php');
            exit;
        }
    }
}

include "cabecalho.php";
?>

<div style="max-width: 500px; margin: 20px auto; font-family: Arial, sans-serif;">
    <h2>Cadastrar Novo Produto</h2>

    <?php if (!empty($mensagem_erro)): ?>
        <p style="color: red; font-weight: bold;"><?php echo $mensagem_erro; ?></p>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">
        <div style="margin-bottom: 12px;">
            <label style="display: block; margin-bottom: 5px;">Nome do Produto *</label>
            <input type="text" name="nome" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 12px;">
            <label style="display: block; margin-bottom: 5px;">Descrição</label>
            <textarea name="descricao" rows="3" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
        </div>

        <div style="margin-bottom: 12px;">
            <label style="display: block; margin-bottom: 5px;">Preço (R$) *</label>
            <input type="text" name="preco" placeholder="0.00" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 12px;">
            <label style="display: block; margin-bottom: 5px;">Quantidade em Estoque *</label>
            <input type="number" name="estoque" placeholder="0" min="0" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px;">Imagem do Produto (Opcional)</label>
            <input type="file" name="imagem" accept="image/*" style="width: 100%; padding: 5px;">
        </div>

        <button type="submit" style="background-color: #007BFF; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%;">
            Salvar Produto
        </button>
    </form>
    <p style="text-align: center; margin-top: 15px;"><a href="produtos.php" style="color: #666; text-decoration: none;">← Voltar para lista</a></p>
</div>

<?php include "rodape.php"; ?>