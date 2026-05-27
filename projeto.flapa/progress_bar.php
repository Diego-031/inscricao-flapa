<?php
// Este arquivo é um componente da barra de progresso.
// Ele deve ser incluído nos arquivos step-*.php
// A variável $current_step deve ser definida antes de incluí-lo.

$steps = [
    1 => ['name' => 'Dados Pessoais', 'file' => 'step-1.php'],
    2 => ['name' => 'Documentos', 'file' => 'step-2.php'],
    3 => ['name' => 'Endereço', 'file' => 'step-3.php'],
    4 => ['name' => 'Escolaridade e Cursos', 'file' => 'step-4.php'],
    5 => ['name' => 'Outras Informações', 'file' => 'step-5.php'],
    6 => ['name' => 'Interesse', 'file' => 'step-6.php'],
];
?>

<div class="progress-bar-container">
    <div class="progress-bar">
        <?php foreach ($steps as $step_number => $step_info): ?>
            <?php
            $is_active = ($step_number == $current_step);
            $is_completed = ($step_number < $current_step);
            $is_future = ($step_number > $current_step);

            $step_classes = "progress-step";
            if ($is_active) {
                $step_classes .= " active";
            } elseif ($is_completed) {
                $step_classes .= " completed";
            } elseif ($is_future) {
                $step_classes .= " future";
            }

            // Define o link para os passos concluídos. O passo atual e os futuros não são clicáveis.
            $link = ($is_completed) ? $step_info['file'] : '#';
            ?>

            <a href="<?php echo htmlspecialchars($link); ?>" class="<?php echo htmlspecialchars($step_classes); ?>">
                <div class="step-icon-wrapper">
                    <span class="step-number"><?php echo $step_number; ?></span>
                </div>
                <div class="step-text-wrapper">
                    <span class="step-title"><?php echo htmlspecialchars($step_info['name']); ?></span>
                </div>
            </a>
            
            <?php if ($step_number < count($steps)): ?>
                <div class="progress-line <?php echo ($is_completed || $is_active) ? 'completed' : ''; ?>"></div>
            <?php endif; ?>

        <?php endforeach; ?>
    </div>
</div>
