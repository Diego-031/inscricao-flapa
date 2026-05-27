<?php
// Inicia a sessão
session_start();
// Inclui o arquivo do cabeçalho
include 'header.php';
$current_step = 5;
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


<!-- Barra de progresso para a visualização das etapas -->
    <?php include 'progress_bar.php'; ?>

    <main class="form-container">
        
        

        <!-- O formulário envia os dados para process_step5.php -->
        <form class="registration-form" id="step-5-form" action="process_step5.php" method="POST">
            <!-- Passo 5: Situação Socioeconômica (Atualizado com as novas informações) -->
            <div class="form-step active" id="step-5">
                <section class="form-section">
                    <h2>SITUAÇÃO SOCIOECONÔMICA</h2>
                    <!-- Campo: Participa de algum Projeto Social? (Atualizado para o estilo de cartão) -->
                    <div class="form-group">
                        <label>Participa de algum Projeto Social, como: Bolsa Família, Bolsa Escola...? <span class="required">*</span></label>
                        <div class="radio-card-group">
                            <input type="radio" id="projeto-social-sim" name="projeto-social" value="sim" required>
                            <label for="projeto-social-sim" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Sim.</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="projeto-social-nao" name="projeto-social" value="nao">
                            <label for="projeto-social-nao" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Não.</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    <!-- Campo: Recebe algum tipo de pensão? (Atualizado para o estilo de cartão) -->
                    <div class="form-group">
                        <label>Recebe algum tipo de pensão (alimentícia, por morte ou invalidez)? <span class="required">*</span></label>
                        <div class="radio-card-group">
                            <input type="radio" id="pensao-sim" name="recebe-pensao" value="sim" required>
                            <label for="pensao-sim" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Sim</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="pensao-nao" name="recebe-pensao" value="nao">
                            <label for="pensao-nao" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Não</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                        <div class="mt-3">
                            <label for="valor-pensao" class="block text-text-dark text-sm font-medium mb-2">Se sim, qual valor?</label>
                            <input type="text" id="valor-pensao" name="valor-pensao" placeholder="Ex: R$ 500,00">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="renda-familiar">Renda familiar total (valor total da renda de todos os moradores da casa): <span class="required">*</span></label>
                        <input type="text" id="renda-familiar" name="renda-familiar" required placeholder="Ex: R$ 2.500,00">
                    </div>
                    <!-- Campo: Você está trabalhando atualmente? (Atualizado para o estilo de cartão) -->
                    <div class="form-group">
                        <label>Você está trabalhando atualmente? <span class="required">*</span></label>
                        <div class="radio-card-group">
                            <input type="radio" id="trabalhando-sim" name="trabalhando-atualmente" value="sim" required>
                            <label for="trabalhando-sim" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Sim.</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="trabalhando-nao" name="trabalhando-atualmente" value="nao">
                            <label for="trabalhando-nao" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Não.</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Controles de navegação do formulário -->
            <div class="form-navigation mt-8 flex justify-between">
                <a href="step-4.php" class="nav-button prev-btn">Voltar</a>
                <button type="submit" class="nav-button next-btn">Próximo</button>
            </div>
        </form>
    </main>
</body>
</html>
