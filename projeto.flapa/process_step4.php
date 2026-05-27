<!-- Arquivo: process_step4.php -->
<?php
// Inicia a sessão
session_start();

// Verifica se o formulário foi enviado via método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta e sanitiza os dados do formulário
    $_SESSION['form_data']['estudando-atualmente'] = htmlspecialchars($_POST['estudando-atualmente']);
    $_SESSION['form_data']['horario-estudo'] = isset($_POST['horario-estudo']) ? htmlspecialchars($_POST['horario-estudo']) : null;
    $_SESSION['form_data']['curso-estudando'] = isset($_POST['curso-estudando']) ? htmlspecialchars($_POST['curso-estudando']) : null;
    $_SESSION['form_data']['jovem-aprendiz-anterior'] = isset($_POST['jovem-aprendiz-anterior']) ? htmlspecialchars($_POST['jovem-aprendiz-anterior']) : null;

    // Redireciona para a próxima página do formulário
    header("Location: step-5.php");
    exit();

} else {
    // Redireciona de volta para o formulário se não for uma requisição POST
    header("Location: step-4.php");
    exit();
}
?>