<?php
// Arquivo: admin/ver_candidato.php
require_once 'secure_header.php'; // Inclui o cabeçalho seguro

// 1. Validação do ID do candidato
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error_message'] = 'ID de candidato inválido.';
    header('Location: painel.php');
    exit;
}
$candidate_id = intval($_GET['id']);

// 2. Busca todos os dados do candidato no banco de dados
$stmt = $conn->prepare("SELECT * FROM inscricoes WHERE id = ?");
$stmt->bind_param("i", $candidate_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error_message'] = 'Candidato não encontrado.';
    header('Location: painel.php');
    exit;
}
$candidato = $result->fetch_assoc();
$stmt->close();

// Função auxiliar para exibir os dados de forma segura
function display_data($label, $value) {
    // Se o valor for nulo ou vazio, exibe um traço para clareza.
    $display_value = (!empty($value)) ? htmlspecialchars($value) : '—';
    echo "<div class='detail-item'>";
    echo "<span class='detail-label'>{$label}</span>";
    echo "<span class='detail-value'>{$display_value}</span>";
    echo "</div>";
}
?>

<title>Detalhes de <?php echo htmlspecialchars($candidato['nome_completo']); ?> - Administração</title>

<div class="content-container">
    <div class="detail-header">
        <div class="detail-header-info">
            <h2><?php echo htmlspecialchars($candidato['nome_completo']); ?></h2>
            <p>Inscrição #<?php echo $candidato['id']; ?> - Realizada em <?php echo date('d/m/Y H:i', strtotime($candidato['data_inscricao'])); ?></p>
        </div>
        <a href="painel.php" class="back-button">
            <i data-tabler-icon="arrow-left" class="icon"></i>
            Voltar para a Lista
        </a>
    </div>

    <?php
    // Exibe mensagens de sucesso ou erro (após atualizar o status)
    if (isset($_SESSION['success_message'])) {
        echo '<div class="message-box success">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
        unset($_SESSION['success_message']);
    }
    if (isset($_SESSION['error_message'])) {
        echo '<div class="message-box error">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
        unset($_SESSION['error_message']);
    }
    ?>

    <div class="details-layout">
        <!-- Coluna de Ações e Status -->
        <div class="details-actions-column">
            <div class="status-update-box">
                <h4>Status Atual</h4>
                <p>
                    <span class="status-badge status-<?php echo htmlspecialchars($candidato['status']); ?>">
                        <?php echo ucfirst(htmlspecialchars($candidato['status'])); ?>
                    </span>
                </p>
                <hr>
                <h4>Alterar Status</h4>
                <form id="status-form" action="process_update_status.php" method="POST" class="status-form">
                    <input type="hidden" name="candidate_id" value="<?php echo $candidato['id']; ?>">
                    <select id="new_status_select" name="new_status">
                        <option value="pendente" <?php if($candidato['status'] == 'pendente') echo 'selected'; ?>>Pendente</option>
                        <option value="aprovado" <?php if($candidato['status'] == 'aprovado') echo 'selected'; ?>>Aprovado</option>
                        <option value="rejeitado" <?php if($candidato['status'] == 'rejeitado') echo 'selected'; ?>>Rejeitado</option>
                    </select>
                    <button type="submit" class="action-button update">
                        <i data-tabler-icon="device-floppy" class="icon"></i>
                        Salvar Alteração
                    </button>
                </form>
            </div>
        </div>

        <!-- Coluna de Detalhes da Inscrição -->
        <div class="details-info-column">
            <div class="detail-section">
                <h3>Dados Pessoais e Contato</h3>
                <div class="detail-grid">
                    <?php display_data('Email', $candidato['email']); ?>
                    <?php display_data('Telefone', $candidato['telefone']); ?>
                    <?php display_data('Horário de Preferência', $candidato['horario_curso']); ?>
                    <?php display_data('Data de Nascimento', $candidato['data_nascimento'] ? date('d/m/Y', strtotime($candidato['data_nascimento'])) : '—'); ?>
                    <?php display_data('Sexo', $candidato['sexo']); ?>
                    <?php display_data('Estado Civil', $candidato['estado_civil']); ?>
                    <?php display_data('Nacionalidade', $candidato['nacionalidade']); ?>
                    <?php display_data('Possui Filhos?', $candidato['filhos']); ?>
                    <?php display_data('Nome do Pai', $candidato['nome_pai']); ?>
                    <?php display_data('Nome da Mãe', $candidato['nome_mae']); ?>
                </div>
            </div>

            <div class="detail-section">
                <h3>Documentos</h3>
                <div class="detail-grid">
                    <?php display_data('CPF', $candidato['cpf']); ?>
                    <?php display_data('RG', $candidato['rg']); ?>
                    <?php display_data('Título de Eleitor', $candidato['titulo_eleitor']); ?>
                    <?php display_data('Carteira de Trabalho', $candidato['carteira_trabalho']); ?>
                    <?php display_data('CNH', $candidato['cnh']); ?>
                </div>
            </div>

            <div class="detail-section">
                <h3>Endereço</h3>
                <div class="detail-grid">
                    <?php display_data('CEP', $candidato['cep']); ?>
                    <?php display_data('Endereço', $candidato['endereco']); ?>
                    <?php display_data('Número', $candidato['numero']); ?>
                    <?php display_data('Complemento', $candidato['complemento']); ?>
                    <?php display_data('Bairro', $candidato['bairro']); ?>
                    <?php display_data('Cidade', $candidato['cidade']); ?>
                    <?php display_data('Estado', $candidato['estado']); ?>
                </div>
            </div>
            
            <div class="detail-section">
                <h3>Informações Adicionais</h3>
                <div class="detail-grid">
                    <?php display_data('Estudando Atualmente?', $candidato['estudando_atualmente']); ?>
                    <?php display_data('Horário de Estudo', $candidato['horario_estudo']); ?>
                    <?php display_data('Curso Atual', $candidato['curso_estudando']); ?>
                    <?php display_data('Já foi Jovem Aprendiz?', $candidato['jovem_aprendiz_anterior']); ?>
                    <?php display_data('Participa de Projeto Social?', $candidato['projeto_social']); ?>
                    <?php display_data('Recebe Pensão?', $candidato['recebe_pensao']); ?>
                    <?php display_data('Valor da Pensão', $candidato['valor_pensao']); ?>
                    <?php display_data('Renda Familiar', $candidato['renda_familiar']); ?>
                    <?php display_data('Trabalhando Atualmente?', $candidato['trabalhando_atualmente']); ?>
                    <?php display_data('Interesse em Mecânica?', $candidato['interesse_mecanica']); ?>
                    <?php display_data('Gosta de Matemática?', $candidato['gosta_matematica']); ?>
                    <?php display_data('Conhece a FLAPA?', $candidato['conhece_flapa']); ?>
                    <?php display_data('Como soube da vaga?', $candidato['como_soube']); ?>
                </div>
            </div>

            <div class="detail-section">
                <h3>Respostas Discursivas</h3>
                <div class="detail-grid-single">
                    <?php display_data('Motivo do Interesse em Mecânica', $candidato['motivo_interesse']); ?>
                    <?php display_data('Por que quer participar do programa?', $candidato['porque_participar']); ?>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ===================================================== -->
<!-- Modal de Confirmação -->
<!-- ===================================================== -->
<div id="confirmation-modal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <h3 class="modal-title">Confirmar Alteração</h3>
        <p id="modal-text" class="modal-text">Tem a certeza que deseja alterar o status?</p>
        <div class="modal-actions">
            <button id="cancel-button" class="modal-button cancel">Cancelar</button>
            <button id="confirm-button" class="modal-button confirm">Confirmar</button>
        </div>
    </div>
</div>


<?php
$conn->close();
?>
</main> <!-- Fecha o main do secure_header.php -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Inicializa os ícones do Tabler
        tabler.discover();

        // --- INÍCIO DA LÓGICA DO MODAL DE CONFIRMAÇÃO ---
        const statusForm = document.getElementById('status-form');
        const modal = document.getElementById('confirmation-modal');
        const modalText = document.getElementById('modal-text');
        const confirmButton = document.getElementById('confirm-button');
        const cancelButton = document.getElementById('cancel-button');
        const statusSelect = document.getElementById('new_status_select');

        if (statusForm) {
            statusForm.addEventListener('submit', function(event) {
                // 1. Previne o envio automático do formulário
                event.preventDefault();

                // 2. Pega o valor selecionado e formata o texto
                const selectedStatus = statusSelect.options[statusSelect.selectedIndex].text;
                modalText.textContent = `Tem a certeza que deseja alterar o status para "${selectedStatus}"?`;

                // 3. Mostra o modal
                modal.style.display = 'flex';
            });
        }

        // Ação do botão de confirmar: envia o formulário
        confirmButton.addEventListener('click', function() {
            statusForm.submit();
        });

        // Ação do botão de cancelar: esconde o modal
        cancelButton.addEventListener('click', function() {
            modal.style.display = 'none';
        });

        // Também esconde o modal se o utilizador clicar fora da caixa
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
        // --- FIM DA LÓGICA DO MODAL ---
    });
</script>
</body>
</html>
