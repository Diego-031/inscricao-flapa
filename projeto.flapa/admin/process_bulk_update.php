<?php
// Arquivo: admin/process_bulk_update.php
require_once 'secure_header.php'; // Usa o cabeçalho para segurança e conexão

// Verifica se o formulário foi submetido via método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Validação dos dados recebidos
    $candidate_ids = $_POST['candidate_ids'] ?? [];
    $bulk_action = $_POST['bulk_action'] ?? '';
    $allowed_statuses = ['pendente', 'aprovado', 'rejeitado'];

    if (empty($candidate_ids)) {
        $_SESSION['bulk_message'] = 'Nenhum candidato foi selecionado.';
        $_SESSION['bulk_message_type'] = 'error';
        header('Location: painel.php');
        exit;
    }

    if (empty($bulk_action) || !in_array($bulk_action, $allowed_statuses)) {
        $_SESSION['bulk_message'] = 'Nenhuma ação válida foi selecionada.';
        $_SESSION['bulk_message_type'] = 'error';
        header('Location: painel.php');
        exit;
    }

    // 2. Prepara a consulta SQL para evitar injeção de SQL
    // Cria uma string de placeholders (?, ?, ?) para a cláusula IN
    $placeholders = implode(',', array_fill(0, count($candidate_ids), '?'));
    $sql = "UPDATE inscricoes SET status = ? WHERE id IN ($placeholders)";
    
    // Prepara os tipos de parâmetros: 's' para o status, e 'i' para cada ID
    $types = 's' . str_repeat('i', count($candidate_ids));
    
    // Prepara os parâmetros: o status primeiro, depois todos os IDs
    $params = array_merge([$bulk_action], $candidate_ids);

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);

    // 3. Executa a atualização
    if ($stmt->execute()) {
        $count = $stmt->affected_rows;
        $_SESSION['bulk_message'] = "$count candidato(s) atualizado(s) com sucesso!";
        $_SESSION['bulk_message_type'] = 'success';
    } else {
        $_SESSION['bulk_message'] = 'Erro ao atualizar os candidatos: ' . $stmt->error;
        $_SESSION['bulk_message_type'] = 'error';
    }
    
    $stmt->close();
    $conn->close();

} else {
    // Se alguém tentar aceder a este ficheiro diretamente, redireciona para o painel.
    $_SESSION['bulk_message'] = 'Ação inválida.';
    $_SESSION['bulk_message_type'] = 'error';
}

// Redireciona de volta para o painel
header('Location: painel.php');
exit;
?>
