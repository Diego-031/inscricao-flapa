<?php
// Inicia a sessão
session_start();

// Verifica se o formulário foi enviado via método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta e sanitiza os dados do formulário
    $_SESSION['form_data']['email'] = htmlspecialchars($_POST['email']);
    $_SESSION['form_data']['nome-completo'] = htmlspecialchars($_POST['nome-completo']);
    
    // NOVO CAMPO DE TELEFONE SENDO GUARDADO
    $_SESSION['form_data']['telefone'] = htmlspecialchars($_POST['telefone']);

    $_SESSION['form_data']['horario-curso'] = htmlspecialchars($_POST['horario-curso']);

    // Redireciona para a próxima página do formulário
    header("Location: step-2.php");
    exit();

} else {
    // Redireciona de volta para o formulário se não for uma requisição POST
    header("Location: step-1.php");
    exit();
}
?>
