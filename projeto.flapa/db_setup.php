<?php
/**
 * Arquivo para configuração inicial do banco de dados.
 *
 * Este script deve ser executado UMA ÚNICA VEZ para criar o banco de dados e a tabela
 * de inscrições. Ele não deve ser mantido em um ambiente de produção acessível publicamente.
 */

// Habilita a exibição de todos os erros para um diagnóstico claro.
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Iniciando Configuração da Base de Dados...</h1>";

// --- PASSO 1: Definir as configurações ---
// Estas configurações são lidas do seu ficheiro conexao.php, mas definidas aqui primeiro.
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Deixe em branco se não houver senha
define('DB_NAME', 'flapadb');

// --- PASSO 2: Criar a Base de Dados (se não existir) ---
echo "<p>A tentar conectar ao servidor MySQL sem selecionar uma base de dados...</p>";
// Conexão temporária apenas para criar a base de dados.
$conn_temp = new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($conn_temp->connect_error) {
    die("<p style='color: red; font-weight: bold;'>ERRO CRÍTICO: Falha na conexão com o servidor MySQL: " . $conn_temp->connect_error . "</p>");
}
echo "<p style='color: green;'>Sucesso: Conexão com o servidor MySQL estabelecida.</p>";

// Tenta criar a base de dados.
echo "<p>A tentar criar a base de dados '<strong>" . DB_NAME . "</strong>'...</p>";
$sql_create_db = "CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if ($conn_temp->query($sql_create_db) === TRUE) {
    echo "<p style='color: green;'>Sucesso: Base de dados '" . DB_NAME . "' criada ou já existente.</p>";
} else {
    die("<p style='color: red; font-weight: bold;'>ERRO CRÍTICO: Falha ao criar a base de dados: " . $conn_temp->error . "</p>");
}
$conn_temp->close();
echo "<p>Conexão temporária fechada.</p>";
echo "<hr>";


// --- PASSO 3: Criar a Tabela 'incricoes' ---
echo "<p>A tentar conectar à base de dados '<strong>" . DB_NAME . "</strong>' para criar a tabela...</p>";
// Agora, estabelece a conexão permanente usando o seu ficheiro conexao.php
require_once 'conexao.php';
echo "<p style='color: green;'>Sucesso: Conexão com a base de dados '" . DB_NAME . "' estabelecida através de 'conexao.php'.</p>";


// SQL para criar a tabela 'incricoes' com a estrutura correta.
$sql_create_table = "
CREATE TABLE IF NOT EXISTS `incricoes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `nome_completo` varchar(255) NOT NULL,
  `horario_curso` varchar(50) DEFAULT NULL,
  `data_nascimento` date DEFAULT NULL,
  `sexo` varchar(50) DEFAULT NULL,
  `estado_civil` varchar(50) DEFAULT NULL,
  `nacionalidade` varchar(100) DEFAULT NULL,
  `filhos` varchar(10) DEFAULT NULL,
  `cpf` varchar(14) DEFAULT NULL UNIQUE,
  `rg` varchar(20) DEFAULT NULL,
  `titulo_eleitor` varchar(50) DEFAULT NULL,
  `carteira_trabalho` varchar(50) DEFAULT NULL,
  `cnh` varchar(50) DEFAULT NULL,
  `nome_pai` varchar(255) DEFAULT NULL,
  `nome_mae` varchar(255) DEFAULT NULL,
  `cep` varchar(10) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `numero` varchar(10) DEFAULT NULL,
  `complemento` varchar(255) DEFAULT NULL,
  `bairro` varchar(100) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `estado` varchar(50) DEFAULT NULL,
  `estudando_atualmente` varchar(10) DEFAULT NULL,
  `horario_estudo` varchar(50) DEFAULT NULL,
  `curso_estudando` varchar(255) DEFAULT NULL,
  `jovem_aprendiz_anterior` text DEFAULT NULL,
  `projeto_social` varchar(10) DEFAULT NULL,
  `recebe_pensao` varchar(10) DEFAULT NULL,
  `valor_pensao` decimal(10,2) DEFAULT NULL,
  `renda_familiar` decimal(10,2) DEFAULT NULL,
  `trabalhando_atualmente` varchar(10) DEFAULT NULL,
  `interesse_mecanica` varchar(10) DEFAULT NULL,
  `motivo_interesse` text DEFAULT NULL,
  `gosta_matematica` varchar(10) DEFAULT NULL,
  `conhece_flapa` varchar(10) DEFAULT NULL,
  `como_soube` varchar(100) DEFAULT NULL,
  `porque_participar` text DEFAULT NULL,
  `status` ENUM('pendente', 'aprovado', 'rejeitado') NOT NULL DEFAULT 'pendente',
  `data_inscricao` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

echo "<p>A tentar criar a tabela '<strong>incricoes</strong>'...</p>";
if ($conn->query($sql_create_table) === TRUE) {
    echo "<p style='color: green; font-weight: bold; font-size: 20px;'>SUCESSO FINAL! A tabela 'incricoes' foi criada com sucesso ou já existia.</p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>ERRO CRÍTICO: Falha ao criar a tabela 'incricoes': " . $conn->error . "</p>";
}

$conn->close();

?>
