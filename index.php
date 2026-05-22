<?php
// index.php — página principal com Busca e Paginação

require_once "config.php";    
include      "cabecalho.php"; 
include_once "funcoes.php";   

// Captura os dados da URL (GET) com valores padrão caso estejam vazios
$busca  = $_GET['busca'] ?? '';
$pagina = filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT);
if (!$pagina || $pagina < 1) {
    $pagina = 1;
}

$porPagina = 5; // Definimos 5 para facilitar a visualização dos testes de paginação

// Puxa os dados filtrados e paginados
$contatos      = obterContatos($pdo, $busca, $pagina, $porPagina);
$totalContatos = contarContatos($pdo, $busca);

// Calcula a quantidade total de páginas necessárias (arredondado para cima)
$totalPaginas  = ceil($totalContatos / $porPagina);
if ($totalPaginas < 1) {
    $totalPaginas = 1;
}
?>

<h2>Lista de Contatos</h2>

<div style="margin-top: 15px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;">
    
    <form method="GET" action="" style="display: flex; gap: 10px; width: 60%;">
        <input type="text" name="busca" value="<?php echo htmlspecialchars($busca); ?>" placeholder="Pesquisar por nome ou e-mail..." style="padding: 8px; border: 1px solid #ccc; border-radius: 4px; flex-grow: 1;">
        <button type="submit" style="background-color: #007BFF; color: white; border: none; padding: 8px 15px; border-radius: 4px; font-weight: bold; cursor: pointer;">Buscar</button>
        <?php if (!empty($busca)): ?>
            <a href="index.php" style="background-color: #6C757D; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-weight: bold;">Limpar</a>
        <?php endif; ?>
    </form>

    <div>
        <a href="cadastro_contato.php" style="display: inline-block; background-color: #28A745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold;">+ Novo Contato</a>
    </div>
</div>

<?php
// Renderiza a tabela HTML com os contatos da página atual
exibirTabelaContatos($contatos);
?>

<div style="margin-top: 20px; text-align: center; font-family: Arial, sans-serif;">
    <div style="display: inline-block; gap: 5px;">
        
        <?php if ($pagina > 1): ?>
            <a href="?busca=<?php echo urlencode($busca); ?>&pagina=<?php echo $pagina - 1; ?>" style="padding: 6px 12px; border: 1px solid #ccc; text-decoration: none; color: #007BFF; border-radius: 4px; margin-right: 3px;">&laquo; Anterior</a>
        <?php else: ?>
            <span style="padding: 6px 12px; border: 1px solid #ddd; color: #ccc; border-radius: 4px; margin-right: 3px;">&laquo; Anterior</span>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
            <?php if ($i === $pagina): ?>
                <span style="padding: 6px 12px; border: 1px solid #007BFF; background-color: #007BFF; color: white; font-weight: bold; border-radius: 4px; margin-right: 3px;"><?php echo $i; ?></span>
            <?php else: ?>
                <a href="?busca=<?php echo urlencode($busca); ?>&pagina=<?php echo $i; ?>" style="padding: 6px 12px; border: 1px solid #ccc; text-decoration: none; color: #007BFF; border-radius: 4px; margin-right: 3px;"><?php echo $i; ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($pagina < $totalPaginas): ?>
            <a href="?busca=<?php echo urlencode($busca); ?>&pagina=<?php echo $pagina + 1; ?>" style="padding: 6px 12px; border: 1px solid #ccc; text-decoration: none; color: #007BFF; border-radius: 4px;">Próximo &raquo;</a>
        <?php else: ?>
            <span style="padding: 6px 12px; border: 1px solid #ddd; color: #ccc; border-radius: 4px;">Próximo &raquo;</span>
        <?php endif; ?>

    </div>
    <p style="font-size: 0.9rem; color: #666; margin-top: 10px;">Mostrando página <?php echo $pagina; ?> de <?php echo $totalPaginas; ?> (Total de registros encontrados: <?php echo $totalContatos; ?>)</p>
</div>

<?php
include "rodape.php";
?>