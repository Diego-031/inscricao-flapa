<?php
// Inicia a sessão para acessar os dados armazenados
session_start();

// Habilita a exibição de erros para depuração, se necessário
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclui o cabeçalho da página
include 'header.php';

// Variáveis de controle de status
$inscricao_sucesso = false;
$mensagem_status = "";

// -----------------------------------------------------------------------------
// LÓGICA PARA SALVAR OS DADOS NO BANCO DE DADOS
// -----------------------------------------------------------------------------

// Inclui o arquivo de conexão com o banco de dados.
require_once 'conexao.php';

// Verifica se os dados da inscrição estão na sessão antes de tentar salvá-los.
if (isset($_SESSION['form_data']) && !empty($_SESSION['form_data'])) {

    // Extrai os dados da sessão
    $data = $_SESSION['form_data'];

    // Prepara a consulta SQL de inserção com o novo campo 'telefone'
    $sql = "INSERT INTO inscricoes (
        nome_completo, email, telefone, horario_curso, data_nascimento, sexo, estado_civil,
        nacionalidade, filhos, cpf, rg, titulo_eleitor, carteira_trabalho, cnh,
        nome_pai, nome_mae, cep, endereco, numero, complemento, bairro, cidade,
        estado, estudando_atualmente, horario_estudo, curso_estudando,
        jovem_aprendiz_anterior, projeto_social, recebe_pensao, valor_pensao,
        renda_familiar, trabalhando_atualmente, interesse_mecanica,
        motivo_interesse, gosta_matematica, conhece_flapa, como_soube,
        porque_participar
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    // Prepara a declaração para evitar injeção de SQL
    if ($stmt = $conn->prepare($sql)) {
        // Vincula os parâmetros, 's' para string, 'd' para double/decimal
        // ATUALIZAÇÃO: Adicionado um 's' para o telefone e a variável $data['telefone']
        $stmt->bind_param(
            "ssssssssssssssssssssssssssssssssssssss",
            $data['nome-completo'], $data['email'], $data['telefone'], $data['horario-curso'], $data['data-nascimento'],
            $data['sexo'], $data['estado-civil'], $data['nacionalidade'], $data['filhos'],
            $data['cpf'], $data['rg'], $data['titulo-eleitor'], $data['carteira-trabalho'],
            $data['cnh'], $data['nome-pai'], $data['nome-mae'], $data['cep'],
            $data['endereco'], $data['numero'], $data['complemento'], $data['bairro'],
            $data['cidade'], $data['estado'], $data['estudando-atualmente'],
            $data['horario-estudo'], $data['curso-estudando'], $data['jovem-aprendiz-anterior'],
            $data['projeto-social'], $data['recebe-pensao'], $data['valor-pensao'],
            $data['renda-familiar'], $data['trabalhando-atualmente'], $data['interesse-mecanica'],
            $data['motivo-interesse'], $data['gosta-matematica'], $data['conhece-flapa'],
            $data['como-soube'], $data['porque-participar']
        );

        // Executa a declaração
        if ($stmt->execute()) {
            $inscricao_sucesso = true;
            $mensagem_status = "Sua inscrição foi concluída com sucesso!";
        } else {
            $mensagem_status = "Ocorreu um erro ao salvar sua inscrição: " . $stmt->error;
        }

        // Fecha a declaração
        $stmt->close();
    } else {
        $mensagem_status = "Erro na preparação da consulta: " . $conn->error;
    }

    // Limpa a sessão para que os dados não fiquem persistidos
    session_unset();
    session_destroy();
} else {
    $mensagem_status = "Erro: Dados da inscrição não encontrados. Por favor, volte ao início do formulário.";
}

// Fecha a conexão com o banco de dados
$conn->close();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscrição Jovem Aprendiz - FLAPA Engenharia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'senai-blue': '#00529C',
                        'flapa-dark-blue': '#1A202C',
                        'flapa-red': '#E53E3E',
                        'background-light': '#F8FAFC',
                        'text-dark': '#1A202C',
                        'input-bg-light': '#FFFFFF',
                        'input-border-light': '#CBD5E0',
                        'section-bg-light': '#F0F4F8',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="form-container text-center">
        <section class="form-section">
            <?php if ($inscricao_sucesso): ?>
                <h2 class="text-3xl font-bold text-green-600 mb-4">Inscrição Concluída com Sucesso!</h2>
                <p class="text-lg text-text-dark mb-6">Agradecemos sua inscrição. Entraremos em contato com você em breve com mais informações sobre o processo seletivo.</p>
                <div class="p-4 bg-green-100 rounded-lg text-green-700">
                    Sua inscrição foi salva com sucesso.
                </div>
                <a href="index.php" class="nav-button next-btn mt-6 inline-block">Voltar ao Início</a>
            <?php else: ?>
                <h2 class="text-3xl font-bold text-red-600 mb-4">Erro na Inscrição!</h2>
                <p class="text-lg text-text-dark mb-6"><?php echo htmlspecialchars($mensagem_status); ?></p>
                <a href="index.php" class="nav-button prev-btn mt-6 inline-block">Voltar ao Início</a>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
