<?php
// Inicia a sessão
session_start();
// Inclui o arquivo do cabeçalho
include 'header.php';
$current_step = 3;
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
        
        

        <!-- O formulário envia os dados para process_step3.php -->
        <form class="registration-form" id="step-3-form" action="process_step3.php" method="POST">
            <!-- Passo 3: Endereço de Residência -->
            <div class="form-step active" id="step-3">
                <section class="form-section">
                    <h2>Endereço de Residência</h2>
                    <div class="form-group">
                        <label for="cep">CEP <span class="required">*</span></label>
                        <input type="text" id="cep" name="cep" required placeholder="00000-000">
                    </div>
                    <div class="form-group">
                        <label for="endereco">Endereço <span class="required">*</span></label>
                        <input type="text" id="endereco" name="endereco" required placeholder="Nome da rua/avenida">
                    </div>
                    <div class="form-group">
                        <label for="numero">Número <span class="required">*</span></label>
                        <input type="text" id="numero" name="numero" required placeholder="Número da casa/apartamento">
                    </div>
                    <div class="form-group">
                        <label for="complemento">Complemento</label>
                        <input type="text" id="complemento" name="complemento" placeholder="Ex: Apto 101, Bloco B">
                    </div>
                    <div class="form-group">
                        <label for="bairro">Bairro <span class="required">*</span></label>
                        <input type="text" id="bairro" name="bairro" required placeholder="Nome do bairro">
                    </div>
                    <div class="form-group">
                        <label for="cidade">Cidade <span class="required">*</span></label>
                        <input type="text" id="cidade" name="cidade" required placeholder="Nome da cidade">
                    </div>
                    <div class="form-group">
                        <label for="estado">Estado <span class="required">*</span></label>
                        <input type="text" id="estado" name="estado" required placeholder="Sigla do estado">
                    </div>
                </section>
            </div>

            <!-- Controles de navegação do formulário -->
            <div class="form-navigation mt-8 flex justify-between">
                <a href="step-2.php" class="nav-button prev-btn">Voltar</a>
                <button type="submit" class="nav-button next-btn">Próximo</button>
            </div>
        </form>
    </main>
</body>
</html>
