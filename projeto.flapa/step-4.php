<?php
// Inicia a sessão
session_start();
// Inclui o arquivo do cabeçalho
include 'header.php';
$current_step = 4;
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
    <?php include 'progress_bar.php'; ?>
    <main class="form-container">
        <!-- Barra de progresso para a visualização das etapas -->
        

        <!-- O formulário envia os dados para process_step4.php -->
        <form class="registration-form" id="step-4-form" action="process_step4.php" method="POST">
            <!-- Passo 4: Formação -->
            <div class="form-step active" id="step-4">
                <section class="form-section">
                    <h2>FORMAÇÃO ESCOLAR</h2>
                    <!-- Campo: Você está estudando atualmente? (Atualizado para o estilo de cartão) -->
                    <div class="form-group">
                        <label>Você está estudando atualmente? <span class="required">*</span></label>
                        <div class="radio-card-group">
                            <input type="radio" id="estudando-medio" name="estudando-atualmente" value="sim-medio" required>
                            <label for="estudando-medio" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Sim, cursando o Ensino Médio.</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="estudando-nao-medio-completo" name="estudando-atualmente" value="nao-medio-completo">
                            <label for="estudando-nao-medio-completo" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Não. Já possuo Ensino Médio completo.</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="estudando-tecnico" name="estudando-atualmente" value="sim-tecnico">
                            <label for="estudando-tecnico" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Sim. Curso Técnico.</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="estudando-superior" name="estudando-atualmente" value="sim-superior">
                            <label for="estudando-superior" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Sim. Estou cursando Ensino Superior.</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    <!-- Campo: Se estuda, em qual horário? (Atualizado para o estilo de cartão) -->
                    <div class="form-group">
                        <label>Se estuda, em qual horário?</label>
                        <div class="radio-card-group">
                            <input type="radio" id="horario-estudo-manha" name="horario-estudo" value="manha">
                            <label for="horario-estudo-manha" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Manhã</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="horario-estudo-tarde" name="horario-estudo" value="tarde">
                            <label for="horario-estudo-tarde" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Tarde</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="horario-estudo-noite" name="horario-estudo" value="noite">
                            <label for="horario-estudo-noite" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Noite</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="curso-estudando">Se estuda, qual curso? (Ensino Médio vai colocar o ano que está cursando e se for Faculdade o curso e período)</label>
                        <input type="text" id="curso-estudando" name="curso-estudando" placeholder="Ex: 2º ano Ensino Médio / Engenharia Mecânica - 5º período">
                    </div>
                    <div class="form-group">
                        <label for="jovem-aprendiz-anterior">Já participou de algum programa de Jovem Aprendiz? Se sim, qual era o curso e empresa.</label>
                        <textarea id="jovem-aprendiz-anterior" name="jovem-aprendiz-anterior" placeholder="Ex: Sim, Jovem Aprendiz em Eletrotécnica na Empresa X."></textarea>
                    </div>
                </section>
            </div>

            <!-- Controles de navegação do formulário -->
            <div class="form-navigation mt-8 flex justify-between">
                <a href="step-3.php" class="nav-button prev-btn">Voltar</a>
                <button type="submit" class="nav-button next-btn">Próximo</button>
            </div>
        </form>
    </main>
</body>
</html>
