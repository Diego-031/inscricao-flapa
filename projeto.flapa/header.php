<?php
// Arquivo: header.php
// Este arquivo contém o cabeçalho principal do sistema de inscrição.
// O design foi aprimorado para um visual mais profissional e impactante,
// utilizando um fundo gradiente, tipografia destacada e um botão de acesso ao dashboard mais moderno.
?>
<header id="main-header" class="text-white shadow-xl p-6 sm:p-8 md:p-10 text-center" style="background: linear-gradient(to right, #00529C, #1A202C);">
    
    <!-- Contêiner para o botão do Dashboard, alinhado à direita e acima do conteúdo principal -->
    <div class="relative z-10 flex justify-end p-2 md:p-4">
        <a href="dashboard.php" class="bg-flapa-red text-white font-bold py-3 px-6 rounded-full shadow-lg transition-all duration-300 transform hover:scale-105 hover:bg-red-700">
            Ir para o Dashboard
        </a>
    </div>

    <!-- Contêiner principal do conteúdo, com alinhamento e espaçamento -->
    <div class="relative z-10 flex flex-col items-center justify-center space-y-4 md:space-y-6">
        <!-- Logos e separador -->
        <div class="flex items-center justify-center space-x-4">
            <img src="img/logo.senai.png" alt="Logo SENAI" class="h-16 sm:h-20 md:h-24 bg-white p-2 rounded-lg shadow-md">
            <span class="w-1 bg-gray-400 h-16 sm:h-20 md:h-24"></span>
            <img src="img/logo.flapa.png" alt="Logo FLAPA Engenharia" class="h-16 sm:h-20 md:h-24 bg-white p-2 rounded-lg shadow-md">
        </div>

        <!-- Título principal e subtítulo atualizados e com mais impacto -->
        <h1 class="text-3xl sm:text-3xl md:text-3xl font-black mb-2 leading-tight tracking-wide drop-shadow-lg">
            7ª Turma de Aprendizagem Industrial
        </h1>
        <h2 class="text-lg sm:text-xl md:text-1xl font-semibold tracking-wider text-gray-150">
            Manutenção Mecânica de Máquinas Pesadas
        </h2>
    </div>
</header>
