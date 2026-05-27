<?php
// Arquivo: admin/painel.php (com Paginação, Filtros e Ações em Massa)
require_once 'secure_header.php'; // Inclui o cabeçalho seguro

// --- CONFIGURAÇÕES DA PAGINAÇÃO ---
$results_per_page = 10; // Número de resultados por página
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $results_per_page;

// --- LÓGICA DE FILTROS E PESQUISA ---
$search_nome = isset($_GET['search_nome']) ? trim($_GET['search_nome']) : '';
$search_cpf = isset($_GET['search_cpf']) ? trim($_GET['search_cpf']) : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

$base_sql = "FROM inscricoes";
$conditions = [];
$params = [];
$types = '';

if (!empty($search_nome)) {
    $conditions[] = "nome_completo LIKE ?";
    $params[] = "%" . $search_nome . "%";
    $types .= 's';
}
if (!empty($search_cpf)) {
    $cpf_numeric = preg_replace('/[^0-9]/', '', $search_cpf);
    $conditions[] = "cpf LIKE ?";
    $params[] = "%" . $cpf_numeric . "%";
    $types .= 's';
}
if (!empty($status_filter) && in_array($status_filter, ['pendente', 'aprovado', 'rejeitado'])) {
    $conditions[] = "status = ?";
    $params[] = $status_filter;
    $types .= 's';
}

$where_clause = "";
if (!empty($conditions)) {
    $where_clause = " WHERE " . implode(' AND ', $conditions);
}

// --- CONSULTA PARA CONTAGEM TOTAL DE RESULTADOS (PARA A PAGINAÇÃO) ---
$count_sql = "SELECT COUNT(id) as total " . $base_sql . $where_clause;
$stmt_count = $conn->prepare($count_sql);
if (!empty($params)) {
    $stmt_count->bind_param($types, ...$params);
}
$stmt_count->execute();
$count_result = $stmt_count->get_result()->fetch_assoc();
$total_results = $count_result['total'];
$total_pages = ceil($total_results / $results_per_page);
$stmt_count->close();

// --- CONSULTA PARA BUSCAR OS DADOS DA PÁGINA ATUAL ---
$data_sql = "SELECT id, nome_completo, email, data_inscricao, status " . $base_sql . $where_clause . " ORDER BY data_inscricao DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($data_sql);
$all_params = $params;
$all_params[] = $results_per_page;
$all_params[] = $offset;
$all_types = $types . 'ii'; // Adiciona 'ii' para os inteiros de LIMIT e OFFSET
$stmt->bind_param($all_types, ...$all_params);
$stmt->execute();
$result = $stmt->get_result();
?>

<title>Painel de Inscrições - Administração</title>

<div class="content-container">
    <div class="content-header">
        <h2>Lista de Candidatos</h2>
        <p>Aqui pode visualizar, pesquisar e filtrar todas as inscrições recebidas.</p>
    </div>

    <!-- Mensagens de sucesso/erro para ações em massa -->
    <?php
    if (isset($_SESSION['bulk_message'])) {
        $msg_type = $_SESSION['bulk_message_type'] ?? 'success';
        echo '<div class="message-box ' . $msg_type . '">' . htmlspecialchars($_SESSION['bulk_message']) . '</div>';
        unset($_SESSION['bulk_message'], $_SESSION['bulk_message_type']);
    }
    ?>

    <!-- Formulário de Pesquisa e Filtros (sem alterações) -->
    <div class="filter-bar">
        <form action="painel.php" method="GET" class="filter-form">
            <div class="filter-group">
                <label for="search_nome">Pesquisar por Nome</label>
                <input type="text" id="search_nome" name="search_nome" placeholder="Nome do candidato..." value="<?php echo htmlspecialchars($search_nome); ?>">
            </div>
            <div class="filter-group">
                <label for="search_cpf">Pesquisar por CPF</label>
                <input type="text" id="search_cpf" name="search_cpf" placeholder="000.000.000-00" value="<?php echo htmlspecialchars($search_cpf); ?>">
            </div>
            <div class="filter-group">
                <label for="status">Filtrar por Status</label>
                <select id="status" name="status">
                    <option value="">Todos os Status</option>
                    <option value="pendente" <?php if($status_filter == 'pendente') echo 'selected'; ?>>Pendente</option>
                    <option value="aprovado" <?php if($status_filter == 'aprovado') echo 'selected'; ?>>Aprovado</option>
                    <option value="rejeitado" <?php if($status_filter == 'rejeitado') echo 'selected'; ?>>Rejeitado</option>
                </select>
            </div>
            <div class="filter-actions">
                <button type="submit" class="action-button filter-btn">
                    <i data-tabler-icon="filter" class="icon"></i>
                    Filtrar
                </button>
                <a href="painel.php" class="action-button clear-btn">Limpar</a>
            </div>
        </form>
    </div>

    <!-- Formulário para as Ações em Massa -->
    <form action="process_bulk_update.php" method="POST">
        <div class="table-container">
            <table class="results-table">
                <thead>
                    <tr>
                        <th class="checkbox-cell"><input type="checkbox" id="select-all-checkbox"></th>
                        <th>Nome Completo</th>
                        <th>Email</th>
                        <th>Data de Inscrição</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="checkbox-cell"><input type="checkbox" name="candidate_ids[]" value="<?php echo $row['id']; ?>" class="row-checkbox"></td>
                                <td data-label="Nome"><?php echo htmlspecialchars($row['nome_completo']); ?></td>
                                <td data-label="Email"><?php echo htmlspecialchars($row['email']); ?></td>
                                <td data-label="Data"><?php echo date('d/m/Y H:i', strtotime($row['data_inscricao'])); ?></td>
                                <td data-label="Status">
                                    <span class="status-badge status-<?php echo htmlspecialchars($row['status']); ?>">
                                        <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                                    </span>
                                </td>
                                <td data-label="Ações">
                                    <a href="ver_candidato.php?id=<?php echo $row['id']; ?>" class="action-button view">
                                        <i data-tabler-icon="eye" class="icon"></i>
                                        Ver Detalhes
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="no-results">Nenhuma inscrição encontrada com os critérios selecionados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- BARRA DE AÇÕES EM MASSA -->
        <div class="bulk-actions-bar">
            <div class="bulk-actions-group">
                <label for="bulk-action">Para os selecionados:</label>
                <select name="bulk_action" id="bulk-action">
                    <option value="">Selecione uma ação...</option>
                    <option value="aprovado">Alterar status para Aprovado</option>
                    <option value="rejeitado">Alterar status para Rejeitado</option>
                    <option value="pendente">Alterar status para Pendente</option>
                </select>
                <button type="submit" class="action-button apply-btn">Aplicar</button>
            </div>
        </div>
    </form>

    <!-- Paginação -->
    <div class="pagination-container">
        <div class="pagination-info">
            Página <?php echo $page; ?> de <?php echo $total_pages; ?> (Total: <?php echo $total_results; ?> resultados)
        </div>
        <div class="pagination-links">
            <?php
            $query_params = ['search_nome' => $search_nome, 'search_cpf' => $search_cpf, 'status' => $status_filter];
            if ($page > 1) {
                $prev_page_params = http_build_query(array_merge($query_params, ['page' => $page - 1]));
                echo "<a href='?{$prev_page_params}' class='pagination-link'>&laquo; Anterior</a>";
            }
            for ($i = 1; $i <= $total_pages; $i++) {
                $page_params = http_build_query(array_merge($query_params, ['page' => $i]));
                $active_class = ($i == $page) ? 'active' : '';
                echo "<a href='?{$page_params}' class='pagination-link {$active_class}'>{$i}</a>";
            }
            if ($page < $total_pages) {
                $next_page_params = http_build_query(array_merge($query_params, ['page' => $page + 1]));
                echo "<a href='?{$next_page_params}' class='pagination-link'>Próximo &raquo;</a>";
            }
            ?>
        </div>
    </div>
</div>

<?php
$stmt->close();
$conn->close();
?>
</main>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        tabler.discover();
        
        // --- LÓGICA DA MÁSCARA DE CPF ---
        const cpfInput = document.getElementById('search_cpf');
        function formatCPF(cpf) {
            const numericValue = cpf.replace(/\D/g, '');
            let maskedValue = numericValue;
            if (numericValue.length > 9) {
                maskedValue = numericValue.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
            } else if (numericValue.length > 6) {
                maskedValue = numericValue.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
            } else if (numericValue.length > 3) {
                maskedValue = numericValue.replace(/(\d{3})(\d{1,3})/, '$1.$2');
            }
            return maskedValue.substring(0, 14);
        }
        if (cpfInput) {
            cpfInput.addEventListener('input', (e) => {
                e.target.value = formatCPF(e.target.value);
            });
        }

        // --- LÓGICA DAS AÇÕES EM MASSA ---
        const selectAllCheckbox = document.getElementById('select-all-checkbox');
        const rowCheckboxes = document.querySelectorAll('.row-checkbox');

        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                rowCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
            });
        }
    });
</script>
</body>
</html>
