<!-- Arquivo: process_step5.php -->
<?php
// Inicia a sessão
session_start();

// Verifica se o formulário foi enviado via método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta e sanitiza os novos dados do formulário
    $_SESSION['form_data']['projeto-social'] = htmlspecialchars($_POST['projeto-social']);
    $_SESSION['form_data']['recebe-pensao'] = htmlspecialchars($_POST['recebe-pensao']);
    $_SESSION['form_data']['valor-pensao'] = isset($_POST['valor-pensao']) ? htmlspecialchars($_POST['valor-pensao']) : null;
    $_SESSION['form_data']['renda-familiar'] = htmlspecialchars($_POST['renda-familiar']);
    $_SESSION['form_data']['trabalhando-atualmente'] = htmlspecialchars($_POST['trabalhando-atualmente']);

    // Redireciona para a próxima página do formulário
    header("Location: step-6.php");
    exit();

} else {
    // Redireciona de volta para o formulário se não for uma requisição POST
    header("Location: step-5.php");
    exit();
}
?>