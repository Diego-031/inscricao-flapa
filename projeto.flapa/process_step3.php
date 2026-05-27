<?php
// Inicia a sessão
session_start();

// Verifica se o formulário foi enviado via método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta e sanitiza os dados do formulário
    $_SESSION['form_data']['cep'] = htmlspecialchars($_POST['cep']);
    $_SESSION['form_data']['endereco'] = htmlspecialchars($_POST['endereco']);
    $_SESSION['form_data']['numero'] = htmlspecialchars($_POST['numero']);
    $_SESSION['form_data']['complemento'] = htmlspecialchars($_POST['complemento']);
    $_SESSION['form_data']['bairro'] = htmlspecialchars($_POST['bairro']);
    $_SESSION['form_data']['cidade'] = htmlspecialchars($_POST['cidade']);
    $_SESSION['form_data']['estado'] = htmlspecialchars($_POST['estado']);

    // Redireciona para a próxima página do formulário
    // Substitua "step-4.php" pelo nome real da sua próxima página
    header("Location: step-4.php");
    exit();

} else {
    // Redireciona de volta para o formulário se não for uma requisição POST
    header("Location: step-3.php");
    exit();
}
?>
