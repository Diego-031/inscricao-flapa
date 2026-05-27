<?php
// Inclui o arquivo header.php que contém o cabeçalho
include 'header.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscrição Jovem Aprendiz - FLAPA Engenharia</title>
    <!-- Tailwind CSS CDN para estilização rápida e responsiva -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Configuração do Tailwind para cores personalizadas e fontes -->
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
    <!-- Link para a fonte Inter do Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- GSAP CDN para animações -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
</head>
<body class="bg-background-light text-text-dark">
    <main class="form-container text-left max-w-2xl mx-auto mt-8">
        <section id="main-content" class="p-8 bg-section-bg-light rounded-lg shadow-md text-text-dark">
            <h2 class="text-2xl font-bold text-flapa-dark-blue mb-4">Bem-vindo(a) à Flapa!</h2>
            <p class="text-base mb-4">
                A empresa FLAPA Engenharia e Mineração LTDA, localizada a rua Jerônimo Marcucci, 113, bairro Pilar - Belo Horizonte, e o SENAI Horto, a rua Santo Agostinho, 1717, Horto - Belo Horizonte.
            </p>
            <p class="text-base mb-4 font-semibold">
                Certifique-se de que essas localizações sejam viáveis para seu deslocamento durante o período do curso, pois as aulas são ministradas nos dois locais de acordo com o calendário do SENAI.
            </p>
            <h3 class="text-xl font-semibold text-flapa-dark-blue mt-6 mb-2">Detalhes do Programa:</h3>
            <ul class="list-disc list-inside space-y-2 mb-4">
                <li>
                    <span class="font-bold">Duração:</span> JANEIRO/26 à DEZEMBRO/26.
                </li>
                <li>
                    <span class="font-bold">Aulas de segunda a sexta-feira:</span>
                    <ul class="list-none ml-6 mt-1 space-y-1">
                        <li>- Manhã: 8h às 12h</li>
                        <li>- Tarde: 13:30h as 17:30h</li>
                    </ul>
                </li>
                <li>
                    <span class="font-bold">Benefícios:</span>
                    <ul class="list-none ml-6 mt-1 space-y-1">
                        <li>- Meio Salário mínimo;</li>
                        <li>- Cesta básica;</li>
                        <li>- Seguro de vida em grupo;</li>
                        <li>- Vale-transporte;</li>
                        <li>- Material didático.</li>
                    </ul>
                </li>
                <li>
                    <span class="font-bold">Requisitos para seleção:</span>
                    <ul class="list-none ml-6 mt-1 space-y-1">
                        <li>- Idade: mínimo de 16 anos completos em 01/01/2026 e máximo de 22 anos até 31/12/2026.</li>
                        <li>- Escolaridade: Ensino Médio completo ou em andamento.</li>
                    </ul>
                </li>
                <li>
                    <span class="font-bold">Etapas da seleção:</span>
                    <ul class="list-none ml-6 mt-1 space-y-1">
                        <li>- Inscrição on-line, avaliação presencial, entrevista on-line e exame médico.</li>
                    </ul>
                </li>
            </ul>
            <div class="text-center mt-8">
                <a href="step-1.php" class="nav-button inline-block bg-senai-blue text-white font-bold py-3 px-8 rounded-lg shadow-md hover:bg-senai-blue/90 transition-colors duration-300">
                    Próximo
                </a>
            </div>
        </section>
    </main>

    <script>
        window.onload = function() {
            // Animação GSAP
            // A biblioteca GSAP é usada para criar animações de forma programática.

            // 1. Animação do cabeçalho
            gsap.from("#main-header", {
                duration: 1,
                y: -50, // Começa 50px acima e desliza para baixo
                opacity: 0, // Inicia com opacidade 0
                ease: "power2.out"
            });

            // 2. Animação da seção de conteúdo principal
            gsap.from("#main-content", {
                duration: 0.8,
                x: -50, // Começa 50px à esquerda e desliza para a direita
                opacity: 0, // Inicia com opacidade 0
                ease: "power2.out",
                delay: 0.5 // Atraso de 0.5 segundos para animar depois do cabeçalho
            });

            // 3. Animação do botão "Próximo"
            gsap.from(".nav-button", {
                duration: 0.6,
                y: 20, // Começa 20px abaixo e desliza para cima
                opacity: 0, // Inicia com opacidade 0
                ease: "power1.out",
                delay: 1.2 // Atraso maior para acontecer depois da seção
            });
        };
    </script>
</body>
</html>
