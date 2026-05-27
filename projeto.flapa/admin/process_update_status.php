<?php
// Arquivo: admin/process_update_status.php
require_once 'secure_header.php'; // Usa o cabeçalho para segurança e conexão

// Verifica se o formulário foi submetido via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Validação dos dados recebidos
    if (!isset($_POST['candidate_id']) || !is_numeric($_POST['candidate_id']) || !isset($_POST['new_status'])) {
        $_SESSION['error_message'] = 'Dados inválidos para atualização.';
        header('Location: painel.php');
        exit;
    }

    $candidate_id = intval($_POST['candidate_id']);
    $new_status = $_POST['new_status'];
    $allowed_statuses = ['pendente', 'aprovado', 'rejeitado'];

    // Verifica se o status enviado é um dos valores permitidos
    if (!in_array($new_status, $allowed_statuses)) {
        $_SESSION['error_message'] = 'Status inválido selecionado.';
        header('Location: ver_candidato.php?id=' . $candidate_id);
        exit;
    }

    // 2. Prepara e executa a atualização no banco de dados
    $stmt = $conn->prepare("UPDATE inscricoes SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $candidate_id);

    if ($stmt->execute()) {
        // Sucesso
        $_SESSION['success_message'] = 'Status do candidato atualizado com sucesso!';
    } else {
        // Falha
        $_SESSION['error_message'] = 'Erro ao atualizar o status: ' . $stmt->error;
    }
    
    $stmt->close();
    $conn->close();

    // 3. Redireciona de volta para a página de detalhes
    header('Location: ver_candidato.php?id=' . $candidate_id);
    exit;

} else {
    // Se o acesso não for via POST, redireciona para o painel principal
    header('Location: painel.php');
    exit;
}
?>
