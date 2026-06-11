<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; transition: background-color 0.3s, color 0.3s; padding-bottom: 60px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #eee; }

        /* Estilos do Navbar */
        .navbar { display: flex; justify-content: space-between; align-items: center; background-color: #007BFF; color: white; padding: 10px 20px; border-radius: 4px; }
        .navbar .logo { font-weight: bold; font-size: 1.2rem; }
        .navbar .menu-links a { color: white; text-decoration: none; margin-right: 15px; font-weight: bold; }
        .navbar .menu-links a:hover { text-decoration: underline; }
        
        .btn-theme { background-color: #fff; color: #333; border: none; padding: 8px 16px; cursor: pointer; border-radius: 4px; font-weight: bold; transition: background-color 0.2s; }
        .btn-theme:hover { background-color: #ddd; }

        /* Estilos do Modo Escuro (Dark Mode) */
        body.dark-mode { background-color: #121212; color:rgb(255, 255, 255); }
        body.dark-mode th { background-color: #333; color: #fff; border-color: #555; }
        body.dark-mode td { border-color: #444; }
        body.dark-mode .navbar { background-color: #222; }
        body.dark-mode .btn-theme { background-color: #333; color: #fff; }
        body.dark-mode .btn-theme:hover { background-color: #444; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div style="display: flex; align-items: center;">
            <div class="logo" style="margin-right: 30px;">Painel MVC</div>
            <div class="menu-links">
                <a href="index.php?modulo=contatos">Contatos</a>
                <a href="index.php?modulo=clientes">Clientes</a>
                <a href="index.php?modulo=produtos">Produtos</a>
            </div>
        </div>
        <button id="toggle-theme" class="btn-theme">Modo Escuro</button>
    </nav>