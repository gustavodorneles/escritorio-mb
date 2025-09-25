<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Obvialuma Juris</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/responsive.css">
    <script src="/assets/js/script.js" defer></script>
</head>
<body>
<header class="main-header">
    <div class="logo">Obvialuma Juris</div>
    <nav class="main-nav">
        <ul id="menu">
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <li><a href="/home">Início</a></li>
                <?php if (in_array($_SESSION['nivel_acesso'], ['ADMIN', 'ADVOGADO'])): ?>
                    <li><a href="/clientes">Clientes</a></li>
                    <li><a href="/processos">Processos</a></li>
                <?php endif; ?>
                <?php if ($_SESSION['nivel_acesso'] === 'ADMIN'): ?>
                    <li><a href="/escritorio/editar">Editar Escritório</a></li>
                    <li><a href="/usuarios">Gerenciar Usuários</a></li>
                <?php endif; ?>
                <li><a href="/logout">Sair</a></li>
            <?php endif; ?>
        </ul>
        <button class="menu-toggle" onclick="toggleMenu()">☰</button>
    </nav>
</header>
<main class="container">