<?php
// Arquivo: api/verificar_db.php
// CORREÇÃO: Todas as referências à tabela foram alteradas para 'inscricoes'.

// Habilita a exibição de todos os erros para um diagnóstico claro.
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html lang='pt-BR'><head><title>Diagnóstico DB</title><style>body { font-family: sans-serif; padding: 20px; } h1 { color: #00529C; } p { line-height: 1.6; } strong { font-weight: bold; } .success { color: #28a745; font-weight: bold; } .error { color: #dc3545; font-weight: bold; } .info { background-color: #f0f0f0; padding: 10px; border-radius: 5px; }</style></head><body>";
echo "<h1>Teste de Diagnóstico da Base de Dados (a partir de /api)</h1>";

// Passo 1: Verificar se o ficheiro de conexão existe no diretório pai.
$caminho_conexao = '../conexao.php';
echo "<p>A tentar incluir o ficheiro de conexão em: <strong class='info'>{$caminho_conexao}</strong></p>";
if (!file_exists($caminho_conexao)) {
    die("<p class='error'>ERRO CRÍTICO: O ficheiro 'conexao.php' não foi encontrado no diretório pai. A estrutura de pastas pode estar incorreta.</p></body></html>");
}
require_once $caminho_conexao;
echo "<p class='success'>Sucesso: Ficheiro de conexão incluído.</p>";

// Passo 2: Verificar se a conexão foi estabelecida
if (!isset($conn) || $conn->connect_error) {
    $erro = isset($conn) ? $conn->connect_error : 'A variável $conn não está definida no ficheiro de conexão.';
    die("<p class='error'>ERRO CRÍTICO: A conexão com o servidor da base de dados falhou. Mensagem: {$erro}</p></body></html>");
}
echo "<p class='success'>Sucesso: Conexão com o servidor da base de dados estabelecida.</p>";
echo "<p>Conectado à base de dados: <strong class='info'>" . DB_NAME . "</strong> com o utilizador <strong class='info'>" . DB_USER . "</strong></p>";

// Passo 3: Tentar executar uma consulta simples na tabela 'inscricoes'
echo "<hr>";
// CORREÇÃO: Nome da tabela ajustado na mensagem e na consulta.
echo "<p>A tentar executar a consulta: <strong class='info'>SELECT COUNT(*) FROM inscricoes;</strong></p>";

$resultado = $conn->query("SELECT COUNT(*) as total FROM inscricoes");

if ($resultado) {
    $linha = $resultado->fetch_assoc();
    $total = $linha['total'];
    echo "<p class='success' style='font-size: 20px;'>SUCESSO TOTAL! A tabela 'inscricoes' foi encontrada e tem {$total} registos.</p>";
    echo "<p>Agora pode atualizar os outros ficheiros.</p>";
} else {
    echo "<p class='error' style='font-size: 20px;'>FALHA: A consulta à tabela 'inscricoes' falhou.</p>";
    echo "<p><strong>Mensagem de erro exata do MySQL:</strong> " . $conn->error . "</p>";
    echo "<p>Isto confirma que, para o utilizador <strong>" . DB_USER . "</strong>, a tabela 'inscricoes' não existe na base de dados <strong>" . DB_NAME . "</strong> ou não há permissões para a ver.</p>";
}

$conn->close();
echo "</body></html>";
?>
