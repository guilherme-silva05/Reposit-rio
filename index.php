<?php

$pdo = require_once 'config/database.php';

$modulo = $_GET['modulo'] ?? 'contatos';
$acao   = $_GET['acao'] ?? 'listar';

if ($acao === 'excluir') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        switch ($modulo) {
            case 'contatos':
                require_once 'models/contato.php';
                require_once 'models/ContatoDAO.php';
                (new ContatoDAO($pdo))->excluir($id);
                header('Location: index.php?modulo=contatos');
                exit;
            case 'clientes':
                require_once 'models/Clientes.php';
                require_once 'models/ClientesDAO.php';
                (new ClientesDAO($pdo))->excluir($id);
                header('Location: index.php?modulo=clientes');
                exit;
            case 'produtos':
                require_once 'models/Produtos.php';
                require_once 'models/ProdutosDAO.php';
                (new ProdutosDAO($pdo))->excluir($id);
                header('Location: index.php?modulo=produtos');
                exit;
        }
    }
}

include 'views/cabecalho.php';

switch ($modulo) {
    
    case 'contatos':
        require_once 'models/contato.php';
        require_once 'models/ContatoDAO.php';
        $dao = new ContatoDAO($pdo);

        if ($acao === 'cadastrar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $novo = new Contato(trim($_POST['nome']), trim($_POST['email']), trim($_POST['telefone']));
            $dao->inserir($novo);
            header('Location: index.php?modulo=contatos');
            exit;
        }
        
        $contatos = $dao->listarTodos();
        include ($acao === 'cadastrar') ? 'views/contatos/form.php' : 'views/contatos/lista.php';
        break;

    case 'clientes':
        require_once 'models/Clientes.php';
        require_once 'models/ClientesDAO.php';
        $dao = new ClientesDAO($pdo);

        if ($acao === 'cadastrar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $novo = new Cliente(trim($_POST['nome']), trim($_POST['email']), trim($_POST['telefone']));
            $dao->inserir($novo);
            header('Location: index.php?modulo=clientes');
            exit;
        }

        $clientes = $dao->listarTodos();
        include ($acao === 'cadastrar') ? 'views/clientes/form.php' : 'views/clientes/lista.php';
        break;

    case 'produtos':
        require_once 'models/Produtos.php';
        require_once 'models/ProdutosDAO.php';
        $dao = new ProdutosDAO($pdo);

        if ($acao === 'cadastrar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $nomeImagem = '';
            
            if (!empty($_FILES['imagem']['name'])) {
                $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
                $nomeImagem = uniqid() . '.' . $extensao;
                
                if (!is_dir('uploads')) {
                    mkdir('uploads', 0777, true);
                }
                move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeImagem);
            }

            $novo = new Produto(trim($_POST['nome']), (float)$_POST['preco'], $nomeImagem);
            $dao->inserir($novo);
            header('Location: index.php?modulo=produtos');
            exit;
        }

        $produtos = $dao->listarTodos();
        include ($acao === 'cadastrar') ? 'views/produtos/form.php' : 'views/produtos/lista.php';
        break;
}

include 'views/rodape.php';