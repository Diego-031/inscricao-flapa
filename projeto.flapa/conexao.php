<?php
/**
 * Arquivo de conexão com o banco de dados MySQL.
 * Este script utiliza a extensão MySQLi.
 *
 * Use `require_once 'conexao.php';` em outros arquivos PHP para incluir a conexão.
 */

// -----------------------------------------------------------------------------
// CONFIGURAÇÕES DO BANCO DE DADOS
// -----------------------------------------------------------------------------
// Use constantes para definir as configurações, prevenindo que sejam alteradas
// acidentalmente em outros pontos do código.
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Deixe em branco se não houver senha
define('DB_NAME', 'flapadb');

// -----------------------------------------------------------------------------
// ESTABELECE A CONEXÃO
// -----------------------------------------------------------------------------
// Cria uma nova instância de mysqli para conectar ao banco de dados.
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// -----------------------------------------------------------------------------
// TRATAMENTO DE ERROS DE CONEXÃO
// -----------------------------------------------------------------------------
// Verifica se houve algum erro na conexão.
if ($conn->connect_error) {
    // Se a conexão falhar, exibe uma mensagem de erro e encerra a execução do script.
    // Em produção, esta mensagem pode ser mais genérica para segurança.
    die("Falha na conexão com o banco de dados: " . $conn->connect_error);
}

// -----------------------------------------------------------------------------
// CONFIGURAÇÕES ADICIONAIS
// -----------------------------------------------------------------------------
// Define o conjunto de caracteres para 'utf8mb4' para garantir que caracteres
// especiais e acentuação sejam salvos e lidos corretamente.
$conn->set_charset('utf8mb4');

// A variável $conn agora contém o objeto de conexão e pode ser utilizada
// para executar consultas SQL em outros arquivos que a incluírem.
?>
