<?php
// Inicia a sessão
session_start();

// Verifica se o formulário foi enviado via método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta e sanitiza os dados do formulário
    $_SESSION['form_data']['data-nascimento'] = htmlspecialchars($_POST['data-nascimento']);
    $_SESSION['form_data']['sexo'] = htmlspecialchars($_POST['sexo']);
    $_SESSION['form_data']['estado-civil'] = htmlspecialchars($_POST['estado-civil']);
    $_SESSION['form_data']['nacionalidade'] = htmlspecialchars($_POST['nacionalidade']);
    $_SESSION['form_data']['filhos'] = htmlspecialchars($_POST['filhos']);
    $_SESSION['form_data']['cpf'] = htmlspecialchars($_POST['cpf']);
    $_SESSION['form_data']['rg'] = htmlspecialchars($_POST['rg']);
    $_SESSION['form_data']['titulo-eleitor'] = htmlspecialchars($_POST['titulo-eleitor']);
    $_SESSION['form_data']['carteira-trabalho'] = htmlspecialchars($_POST['carteira-trabalho']);
    $_SESSION['form_data']['cnh'] = htmlspecialchars($_POST['cnh']);
    $_SESSION['form_data']['nome-pai'] = htmlspecialchars($_POST['nome-pai']);
    $_SESSION['form_data']['nome-mae'] = htmlspecialchars($_POST['nome-mae']);

    // Redireciona para a próxima página do formulário
    // Substitua "step-3.php" pelo nome real da sua próxima página
    header("Location: step-3.php");
    exit();

} else {
    // Redireciona de volta para o formulário se não for uma requisição POST
    header("Location: step-2.php");
    exit();
}
?>
