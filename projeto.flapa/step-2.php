<?php
// Inicia a sessão para acessar dados do passo anterior
session_start();
// Inclui o arquivo do cabeçalho
include 'header.php';
$current_step = 2;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscrição Jovem Aprendiz - FLAPA Engenharia</title>
    <!-- Inclui o script do Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Configurações personalizadas do Tailwind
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
    <!-- Link para o arquivo de estilos CSS externo -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Barra de progresso para a visualização das etapas -->
    <?php include 'progress_bar.php'; ?>

    <main class="form-container">
        
        <!-- O formulário agora envia os dados para process_step2.php usando o método POST -->
        <form class="registration-form" id="step-2-form" action="process_step2.php" method="POST">
            <!-- Passo 2: Dados Pessoais -->
            <div class="form-step active" id="step-2">
                <section class="form-section">
                    <h2>Dados Pessoais</h2>
                    <div class="form-group">
                        <label for="data-nascimento">Data de Nascimento <span class="required">*</span></label>
                        <input type="date" id="data-nascimento" name="data-nascimento" max="2010-01-01" required>
                        <p id="data-nascimento-erro" class="error-message hidden mt-2 text-sm text-red-500 font-medium"></p>
                    </div>

                    <!-- CAMPO: Sexo -->
                    <div class="form-group">
                        <label>Sexo <span class="required">*</span></label>
                        <div class="radio-card-group">
                            <input type="radio" id="sexo-masculino" name="sexo" value="Masculino" required>
                            <label for="sexo-masculino" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Masculino</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="sexo-feminino" name="sexo" value="Feminino">
                            <label for="sexo-feminino" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Feminino</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="estado-civil">Estado Civil <span class="required">*</span></label>
                        <select id="estado-civil" name="estado-civil" required>
                            <option value="">Selecione...</option>
                            <option value="Solteiro">Solteiro(a)</option>
                            <option value="Casado">Casado(a)</option>
                            <option value="Divorciado">Divorciado(a)</option>
                            <option value="Viúvo">Viúvo(a)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nacionalidade">Nacionalidade <span class="required">*</span></label>
                        <input type="text" id="nacionalidade" name="nacionalidade" required placeholder="Ex: Brasileira">
                    </div>

                    <!-- CAMPO: Possui filhos? -->
                    <div class="form-group">
                        <label>Possui filhos? <span class="required">*</span></label>
                        <div class="radio-card-group">
                            <input type="radio" id="filhos-sim" name="filhos" value="Sim" required>
                            <label for="filhos-sim" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Sim</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="filhos-nao" name="filhos" value="Não">
                            <label for="filhos-nao" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Não</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="cpf">CPF <span class="required">*</span></label>
                        <input type="text" id="cpf" name="cpf" required placeholder="000.000.000-00" maxlength="14">
                        <p id="cpf-erro" class="error-message hidden mt-2 text-sm text-red-500 font-medium"></p>
                    </div>
                    <div class="form-group">
                        <label for="rg">RG <span class="required">*</span></label>
                        <input type="text" id="rg" name="rg" required placeholder="00.000.000">
                    </div>
                    <div class="form-group">
                        <label for="titulo-eleitor">Título de Eleitor <span class="required">*</span></label>
                        <input type="text" id="titulo-eleitor" name="titulo-eleitor" required placeholder="0000 0000 0000">
                    </div>
                    <div class="form-group">
                        <label for="carteira-trabalho">Carteira de Trabalho <span class="required">*</span></label>
                        <input type="text" id="carteira-trabalho" name="carteira-trabalho" required placeholder="Número da CTPS">
                    </div>

                    <!-- CAMPO: Possui CNH? -->
                    <div class="form-group">
                        <label>Possui CNH?</label>
                        <div class="radio-card-group">
                            <input type="radio" id="cnh-sim" name="cnh" value="Sim">
                            <label for="cnh-sim" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Sim</span>
                                    </div>
                                </div>
                            </label>
                            <input type="radio" id="cnh-nao" name="cnh" value="Não" checked>
                            <label for="cnh-nao" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Não</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="nome-pai">Nome do Pai (completo) <span class="required">*</span></label>
                        <input type="text" id="nome-pai" name="nome-pai" required placeholder="Nome do seu pai">
                    </div>
                    <div class="form-group">
                        <label for="nome-mae">Nome da Mãe (completo) <span class="required">*</span></label>
                        <input type="text" id="nome-mae" name="nome-mae" required placeholder="Nome da sua mãe">
                    </div>
                </section>
            </div>

            <!-- Controles de navegação do formulário -->
            <div class="form-navigation mt-8 flex justify-between">
                <a href="step-1.php" class="nav-button prev-btn">Voltar</a>
                <button type="submit" class="nav-button next-btn">Próximo</button>
            </div>
        </form>
    </main>
    
    <script>
        // SCRIPT ATUALIZADO: Apenas com a validação da data de nascimento.
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('step-2-form');
            const dataNascimentoInput = document.getElementById('data-nascimento');
            const dataNascimentoErro = document.getElementById('data-nascimento-erro');
            
            form.addEventListener('submit', function(event) {
                // Previne a submissão do formulário por padrão
                event.preventDefault();

                const dataNascimento = new Date(dataNascimentoInput.value + 'T00:00:00');
                
                // Datas de referência do programa
                const dataLimiteMinima = new Date('2004-12-31T00:00:00');
                const dataLimiteMaxima = new Date('2010-01-01T00:00:00');
                
                let isValid = true;

                // Validação da data de nascimento
                if (dataNascimento < dataLimiteMinima || dataNascimento > dataLimiteMaxima) {
                    dataNascimentoErro.textContent = 'A data de nascimento deve ser entre 31/12/2004 e 01/01/2010 para atender aos requisitos do programa (16 a 22 anos).';
                    dataNascimentoErro.classList.remove('hidden');
                    isValid = false;
                } else {
                    dataNascimentoErro.classList.add('hidden');
                }

                // Se todas as validações passarem, o formulário é submetido.
                if (isValid) {
                    form.submit();
                }
            });
        });
    </script>
</body>
</html>
