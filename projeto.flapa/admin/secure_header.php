<?php
// Arquivo: admin/secure_header.php
// Este cabeçalho verifica se o utilizador está logado antes de carregar a página.

session_start();

// Se o utilizador não estiver logado, redireciona para a página de login.
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    $_SESSION['error_message'] = 'Por favor, faça login para aceder ao painel.';
    header('Location: index.php');
    exit;
}

// Inclui a conexão com a base de dados para ser usada pela página que incluir este header.
require_once '../conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- O título será definido pela página que inclui este ficheiro -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CORREÇÃO: A linha abaixo garante que o ficheiro de estilos correto seja carregado. -->
    <link rel="stylesheet" href="admin_style.css">

    <!-- Tabler Icons para ícones -->
    <script src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/dist/tabler-icons.min.js"></script>
</head>
<body class="admin-panel-body">
    <header class="admin-header">
        <div class="header-content">
            <h1 class="header-title">Painel de Administração</h1>
            <span class="header-welcome">Bem-vindo, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</span>
        </div>
        <a href="logout.php" class="logout-button">
            <i data-tabler-icon="logout" class="icon"></i>
            Sair
        </a>
    </header>
    <main class="admin-main-content">
