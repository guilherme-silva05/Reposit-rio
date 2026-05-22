<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Agenda</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; transition: background-color 0.3s, color 0.3s; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #eee; }

        /* Estilos do Navbar */
        .navbar { display: flex; justify-content: space-between; align-items: center; background-color: #007BFF; color: white; padding: 10px 20px; border-radius: 4px; }
        .navbar .logo { font-weight: bold; font-size: 1.2rem; text-decoration: none; color: white; }
        .navbar .menu-links a { color: white; text-decoration: none; margin-right: 15px; font-weight: bold; }
        .navbar .menu-links a:hover { text-decoration: underline; }
        .btn-theme { background-color: #fff; color: #333; border: none; padding: 8px 16px; cursor: pointer; border-radius: 4px; font-weight: bold; transition: background-color 0.2s; }
        .btn-theme:hover { background-color: #ddd; }

        /* Estilos do Modo Escuro (Dark Mode) */
        body.dark-mode { background-color: #121212; color:rgb(255, 255, 255); }
        body.dark-mode th { background-color: #333; color: #fff; border-color: #555; }
        body.dark-mode td { border-color: #555; }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="index.php" class="logo">📅 Agenda Master</a>
        
        <div class="menu-links">
            <a href="index.php">👤 Contatos</a>
            <a href="clientes.php">💼 Clientes</a>
            <a href="produtos.php">📦 Produtos</a> </div>

        <button class="btn-theme" id="toggle-theme">Modo Escuro</button>
    </div>