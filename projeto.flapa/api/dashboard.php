<?php
// Arquivo: api/dashboard.php
// CORREÇÃO: Todas as referências à tabela foram alteradas para 'inscricoes'.
// CORREÇÃO: O caminho para 'conexao.php' foi ajustado para ser relativo.

// Impede que erros e avisos do PHP corrompam a saída JSON.
error_reporting(0);
ini_set('display_errors', 0);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

function send_json_error($message, $code = 500) {
    http_response_code($code);
    echo json_encode(['error' => $message]);
    exit;
}

try {
    // Usando caminho relativo, que é mais portável e correto para a sua estrutura.
    @require_once '../conexao.php';

    if (!isset($conn) || $conn->connect_error) {
        send_json_error('Falha na conexão com o banco de dados: ' . (isset($conn) ? $conn->connect_error : 'Variável $conn não definida.'));
    }

    // CORREÇÃO: Nome da tabela ajustado em todas as consultas para 'inscricoes'.
    $total_result = $conn->query("SELECT COUNT(id) as total FROM inscricoes");
    if (!$total_result) send_json_error("Erro na consulta de total: " . $conn->error);
    $total_applications = $total_result->fetch_assoc()['total'] ?? 0;

    $selected_result = $conn->query("SELECT COUNT(id) as total FROM inscricoes WHERE status = 'aprovado'");
    if (!$selected_result) send_json_error("Erro na consulta de aprovados: " . $conn->error);
    $selected_candidates = $selected_result->fetch_assoc()['total'] ?? 0;

    $rejected_result = $conn->query("SELECT COUNT(id) as total FROM inscricoes WHERE status = 'rejeitado'");
    if (!$rejected_result) send_json_error("Erro na consulta de rejeitados: " . $conn->error);
    $rejected_candidates = $rejected_result->fetch_assoc()['total'] ?? 0;

    $pending_candidates = $total_applications - $selected_candidates - $rejected_candidates;

    $recent_result = $conn->query("SELECT nome_completo, data_inscricao FROM inscricoes ORDER BY data_inscricao DESC LIMIT 5");
    if (!$recent_result) send_json_error("Erro na consulta de recentes: " . $conn->error);
    
    $recent_registrations_data = [];
    while ($row = $recent_result->fetch_assoc()) {
        $recent_registrations_data[] = $row;
    }

    setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'portuguese');
    $recent_registrations_formatted = array_map(function($reg) {
        return [
            'name' => $reg['nome_completo'],
            'date' => strftime('%d de %B', strtotime($reg['data_inscricao']))
        ];
    }, $recent_registrations_data);

    $data = [
        'total' => (int)$total_applications,
        'selected' => (int)$selected_candidates,
        'rejected' => (int)$rejected_candidates,
        'pending' => (int)$pending_candidates,
        'recent' => $recent_registrations_formatted,
    ];

    $conn->close();
    echo json_encode($data);

} catch (Throwable $e) {
    send_json_error("Erro inesperado no servidor: " . $e->getMessage());
}
?>
