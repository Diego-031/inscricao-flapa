<?php
session_start();
include 'header.php';
$current_step = 6;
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
        <section class="form-section">
            <h1 class="text-3xl font-bold text-senai-blue mb-2">Últimas Perguntas</h1>
            <p class="text-text-muted text-lg mb-6">Por favor, responda às últimas perguntas para finalizar sua inscrição.</p>
            
            <?php 
                // Exibe a mensagem de erro se existir na sessão
                if (isset($_SESSION['error_message'])) {
                    echo "<div class='message-box error my-4 p-4 rounded-lg bg-red-100 text-red-700 font-medium'>" . htmlspecialchars($_SESSION['error_message']) . "</div>";
                    unset($_SESSION['error_message']); // Limpa a mensagem após exibir
                }
            ?>
            <form action="process_step6.php" method="POST">
                <div class="form-section-content grid grid-cols-1 gap-6">
                    <!-- Pergunta 1 -->
                    <div class="form-group">
                        <label for="interesse-mecanica">Qual o seu interesse pela área de mecânica? <span class="required">*</span></label>
                        <div class="radio-card-group">
                            <input type="radio" id="interesse-sim" name="interesse-mecanica" value="sim" required>
                            <label for="interesse-sim" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Sim, tenho interesse.</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="interesse-nao" name="interesse-mecanica" value="nao">
                            <label for="interesse-nao" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Não, não tenho.</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    <!-- Pergunta 2 -->
                    <div class="form-group">
                        <label for="motivo-interesse">Se "Sim", qual motivo despertou esse interesse?</label>
                        <textarea id="motivo-interesse" name="motivo-interesse" rows="3" placeholder="Por exemplo: 'Sempre gostei de consertar coisas.'"></textarea>
                    </div>
                    <!-- Pergunta 3 -->
                    <div class="form-group">
                        <label for="gosta-matematica">Você gosta de matemática? <span class="required">*</span></label>
                        <div class="radio-card-group">
                            <input type="radio" id="matematica-sim" name="gosta-matematica" value="sim" required>
                            <label for="matematica-sim" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Sim.</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="matematica-nao" name="gosta-matematica" value="nao">
                            <label for="matematica-nao" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Não.</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    <!-- Pergunta 4 -->
                    <div class="form-group">
                        <label for="conhece-flapa">Conhece alguém que trabalhe na FLAPA Engenharia? Se sim, quem?</label>
                        <textarea id="conhece-flapa" name="conhece-flapa" rows="3" placeholder="Ex: Sim, meu tio João trabalha no setor de Manutenção."></textarea>
                    </div>
                    <!-- Pergunta 5 -->
                    <div class="form-group">
                        <label for="como-soube">Como você soube da 7ª Turma de Aprendizagem Industrial em Manutenção Mecânica de Máquinas Pesadas? <span class="required">*</span></label>
                        <div class="radio-card-group">
                            <input type="radio" id="como-soube-senai" name="como-soube" value="SENAI" required>
                            <label for="como-soube-senai" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">SENAI</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="como-soube-redes" name="como-soube" value="Redes sociais">
                            <label for="como-soube-redes" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Redes sociais</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="como-soube-site" name="como-soube" value="Site da FLAPA">
                            <label for="como-soube-site" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Site da FLAPA</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="como-soube-amigo" name="como-soube" value="Amigo ou Familiar">
                            <label for="como-soube-amigo" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Amigo ou Familiar</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="como-soube-outros" name="como-soube" value="Outros">
                            <label for="como-soube-outros" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Outros.</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    <!-- Pergunta 6 -->
                    <div class="form-group">
                        <label for="porque-participar">Porque você quer participar da 7ª Turma de Aprendizagem Industrial em Manutenção Mecânica de Máquinas Pesadas da FLAPA?! <span class="required">*</span></label>
                        <textarea id="porque-participar" name="porque-participar" rows="5" required></textarea>
                    </div>
                </section>
            </div>

            <div class="form-navigation mt-8 flex justify-between">
                <a href="step-5.php" class="nav-button prev-btn">Voltar</a>
                <button type="submit" class="nav-button submit-btn">Finalizar Inscrição</button>
            </div>
        </form>
    </main>
</body>
</html>
