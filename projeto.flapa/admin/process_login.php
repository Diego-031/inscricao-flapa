<?php
// Arquivo: admin/process_login.php
session_start();

// --- Credenciais de Administrador ---

// IMPORTANTE: A palavra-passe 'admin123' está encriptada.
$admin_user = 'admin';
$admin_pass_hash = password_hash('admin123', PASSWORD_DEFAULT);

// Verifica se o formulário foi submetido.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Verifica se o utilizador está correto e se a palavra-passe corresponde à versão encriptada.
    if ($username === $admin_user && password_verify($password, $admin_pass_hash)) {
        // Sucesso no login.
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        
        // Limpa qualquer mensagem de erro antiga.
        unset($_SESSION['error_message']);

        // Redireciona para o painel principal.
        header('Location: painel.php');
        exit;
    } else {
        // Falha no login.
        $_SESSION['error_message'] = 'Utilizador ou palavra-passe inválidos.';
        header('Location: index.php');
        exit;
    }
} else {
    // Se alguém tentar aceder a este ficheiro diretamente, redireciona para a página de login.
    header('Location: index.php');
    exit;
}
?>
