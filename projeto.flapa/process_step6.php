<?php
// Inicia a sessão
session_start();

// Habilita a exibição de erros para depuração
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Verifica se o formulário foi enviado via método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta e sanitiza os dados do formulário da última etapa
    $_SESSION['form_data']['interesse-mecanica'] = htmlspecialchars($_POST['interesse-mecanica']);
    $_SESSION['form_data']['motivo-interesse'] = isset($_POST['motivo-interesse']) ? htmlspecialchars($_POST['motivo-interesse']) : null;
    $_SESSION['form_data']['gosta-matematica'] = htmlspecialchars($_POST['gosta-matematica']);
    $_SESSION['form_data']['conhece-flapa'] = isset($_POST['conhece-flapa']) ? htmlspecialchars($_POST['conhece-flapa']) : null;
    $_SESSION['form_data']['como-soube'] = htmlspecialchars($_POST['como-soube']);
    $_SESSION['form_data']['porque-participar'] = htmlspecialchars($_POST['porque-participar']);

    // Inclui o arquivo de conexão com o banco de dados
    require_once 'conexao.php';

    // Obtém o CPF da sessão
    $cpf = $_SESSION['form_data']['cpf'];

    // Prepara a consulta SQL para verificar se o CPF já existe
    $stmt = $conn->prepare("SELECT id FROM inscricoes WHERE cpf = ?");
    $stmt->bind_param("s", $cpf);
    $stmt->execute();
    $stmt->store_result();

    // Se o CPF já existe, redireciona com uma mensagem de erro
    if ($stmt->num_rows > 0) {
        $_SESSION['error_message'] = 'Este CPF já está cadastrado em nosso sistema. Por favor, utilize outro CPF.';
        $stmt->close();
        $conn->close();
        header("Location: step-6.php");
        exit();
    }
    $stmt->close();
    $conn->close();

    // Se o CPF não existe, redireciona para a página de sucesso
    // onde a inserção no banco de dados será realizada.
    header("Location: success.php");
    exit();

} else {
    // Redireciona de volta para o formulário se não for uma requisição POST
    header("Location: step-6.php");
    exit();
}
?>
