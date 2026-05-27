<!-- Arquivo: step-1.php -->
<?php
// Inclui o arquivo do cabeçalho
include 'header.php';
$current_step = 1;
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
        
        <form class="registration-form" id="step-1-form" action="process_step1.php" method="POST">
            <div class="form-step active" id="step-1">
                <section class="form-section">
                    <h2>Dados de Acesso e Contato Inicial</h2>
                    <div class="form-group">
                        <label for="nome-completo">Nome completo (sem abreviar) <span class="required">*</span></label>
                        <input type="text" id="nome-completo" name="nome-completo" required placeholder="Seu nome completo">
                    </div>
                    <div class="form-group">
                        <label for="email">E-mail <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required placeholder="seu.email@exemplo.com">
                    </div>

                    <!-- NOVO CAMPO DE TELEFONE ADICIONADO AQUI -->
                    <div class="form-group">
                        <label for="telefone">Telefone para Contato (com DDD) <span class="required">*</span></label>
                        <input type="tel" id="telefone" name="telefone" required placeholder="(XX) 9XXXX-XXXX" maxlength="15">

                    </div>

                    <div class="form-group">
                        <label>Qual a sua preferência de horário para o curso? <span class="required">*</span></label>
                        <!-- Nova estrutura para os botões de rádio em formato de cartões -->
                        <div class="radio-card-group">
                            <input type="radio" id="horario-manha" name="horario-curso" value="manha" required>
                            <label for="horario-manha" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Manhã</span>
                                        <span class="sub-text">8h às 12h</span>
                                    </div>
                                </div>
                            </label>

                            <input type="radio" id="horario-tarde" name="horario-curso" value="tarde">
                            <label for="horario-tarde" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Tarde</span>
                                        <span class="sub-text">13:30h às 17:30h</span>
                                    </div>
                                </div>
                            </label>

                            <input type="radio" id="horario-tanto-faz" name="horario-curso" value="tanto-faz">
                            <label for="horario-tanto-faz" class="radio-card">
                                <div class="radio-card-content">
                                    <div class="radio-icon"></div>
                                    <div class="radio-text-container">
                                        <span class="main-text">Tanto faz.</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </section>
            </div>

            <div class="form-navigation mt-8 flex justify-between">
                <a href="index.php" class="nav-button prev-btn">Voltar</a>
                <button type="submit" class="nav-button next-btn">Próximo</button>
            </div>
        </form>
    </main>
    <script>
document.addEventListener('DOMContentLoaded', function () {
     const telefoneInput = document.getElementById('telefone'); // Se for aplicar também no step-1, repita esse script lá


    telefoneInput.addEventListener('input', function (e) {
        let valor = telefoneInput.value.replace(/\D/g, '');

        if (valor.length > 11) {
            valor = valor.slice(0, 11); // Limita a 11 dígitos
        }

        if (valor.length > 0) {
            valor = '(' + valor;
        }
        if (valor.length > 3) {
            valor = valor.slice(0, 3) + ') ' + valor.slice(3);
        }
        if (valor.length > 10) {
            valor = valor.slice(0, 10) + '-' + valor.slice(10);
        } else if (valor.length > 9) {
            valor = valor.slice(0, 9) + '-' + valor.slice(9);
        }

        telefoneInput.value = valor;
    });
});
</script>

</body>
</html>
