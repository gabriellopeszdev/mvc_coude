<?php ob_start(); ?>

<div class="container-fluid py-4">
    <!-- Título e Alertas -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div class="d-flex align-items-center">
            <h2 class="fw-bold text-secondary text-uppercase fs-4 mb-0"><i class="bi bi-graph-up-arrow me-2"></i>Dashboard Financeiro</h2>
            <span class="text-muted ms-3"><i class="bi bi-calendar-event me-1"></i> <?= date('m/Y') ?></span>
        </div>
        <button type="button" class="btn btn-primary shadow-sm rounded-pill fw-bold px-4" data-bs-toggle="modal" data-bs-target="#addTransactionModal">
            <i class="bi bi-plus-circle me-1"></i> Nova Transação
        </button>
    </div>

    <?php if(!empty($alertas)): ?>
        <?php foreach($alertas as $alerta): ?>
            <div class="alert alert-<?= $alerta['tipo'] ?> border-0 shadow-sm d-flex align-items-center rounded-3 mb-4" role="alert">
                <i class="bi bi-<?= $alerta['tipo'] == 'danger' ? 'exclamation-octagon' : 'check-circle' ?>-fill fs-4 me-3"></i>
                <div class="fw-semibold"><?= $alerta['mensagem'] ?></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- CARDS DE TOPO -->
    <div class="row g-4 mb-4">
        <!-- Saldo -->
        <div class="col-12 col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted text-uppercase mb-0">Saldo Acumulado Total</h6>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2">
                            <i class="bi bi-wallet2 fs-4"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0">R$ <?= number_format($saldo ?? 0, 2, ',', '.') ?></h3>
                    <small class="text-success fw-bold"><i class="bi bi-arrow-up-right me-1"></i>Em crescimento constante</small>
                </div>
            </div>
        </div>

        <!-- Progresso Meta -->
        <div class="col-12 col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="text-muted text-uppercase mb-0">
                            Meta: <?= htmlspecialchars($meta['nome'] ?? 'Nenhuma') ?>
                            <a href="#" class="text-primary ms-2" data-bs-toggle="modal" data-bs-target="#goalModal" title="Editar Meta"><i class="bi bi-pencil-square"></i></a>
                        </h6>
                        <div class="bg-success bg-opacity-10 text-success rounded-circle p-2">
                            <i class="bi bi-bullseye fs-4"></i>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-end mb-2">
                        <h4 class="fw-bold mb-0 text-success"><?= $progressoMeta ?? 0 ?>%</h4>
                        <small class="text-muted">Alvo: R$ <?= number_format($meta['valor_alvo'] ?? 0, 2, ',', '.') ?></small>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: <?= $progressoMeta ?? 0 ?>%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contagem Regressiva Meta -->
        <div class="col-12 col-xl-4 col-md-12">
            <div class="card border-0 shadow-sm h-100 rounded-4" style="background: linear-gradient(135deg, #2b5876 0%, #4e4376 100%); color: white;">
                <div class="card-body p-4 text-center d-flex flex-column justify-content-center">
                    <h6 class="text-white-50 text-uppercase mb-2">Tempo Restante</h6>
                    <h2 class="fw-bold text-warning mb-2"><i class="bi bi-hourglass-split me-2"></i><?= $tempoRestante ?? 'N/D' ?></h2>
                    <small class="text-white-50">Até o alvo em <?= (!empty($meta['data_alvo']) ? date('d/m/Y', strtotime($meta['data_alvo'])) : '-') ?></small>
                </div>
            </div>
        </div>
    </div>

    <!-- GRÁFICOS (CENTRO) -->
    <div class="row g-4 mb-4">
        <!-- Gráfico de Barras -->
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h6 class="fw-bold text-muted text-uppercase mb-0"><i class="bi bi-bar-chart-fill me-2"></i>Receitas vs Despesas (Mês Corrente)</h6>
                </div>
                <div class="card-body">
                    <canvas id="barChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Gráfico de Pizza -->
        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h6 class="fw-bold text-muted text-uppercase mb-0"><i class="bi bi-pie-chart-fill me-2"></i>Gastos por Categoria</h6>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <canvas id="pieChart" height="250" style="max-height: 250px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- TABELAS (BASE) -->
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold text-muted text-uppercase mb-0"><i class="bi bi-list-columns-reverse me-2"></i>Últimas Transações Registradas</h6>
            <div>
                <?php if(isset($paginaAtual) && $paginaAtual > 1): ?>
                    <a href="?page=<?= $paginaAtual - 1 ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 shadow-sm">&laquo; Anterior</a>
                <?php endif; ?>
                <?php if(isset($totalPaginas) && $paginaAtual < $totalPaginas): ?>
                    <a href="?page=<?= $paginaAtual + 1 ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm">Próximos &raquo;</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body p-0 mt-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-muted">
                        <tr>
                            <th class="ps-4 border-0">Descrição da Movimentação</th>
                            <th class="border-0">Categoria</th>
                            <th class="border-0">Data</th>
                            <th class="text-end border-0">Valor</th>
                            <th class="text-end pe-4 border-0">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($transacoes)): ?>
                            <?php foreach($transacoes as $t): ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">
                                        <div class="d-flex align-items-center">
                                            <?php if($t['tipo'] == 'receita'): ?>
                                                <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                    <i class="bi bi-arrow-down-left"></i>
                                                </div>
                                            <?php else: ?>
                                                <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                    <i class="bi bi-arrow-up-right"></i>
                                                </div>
                                            <?php endif; ?>
                                            <?= htmlspecialchars($t['descricao']) ?>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-secondary bg-opacity-10 text-secondary border rounded-pill px-3 py-2"><?= htmlspecialchars($t['categoria']) ?></span></td>
                                    <td class="text-muted"><i class="bi bi-clock me-1"></i><?= date('d/m/Y', strtotime($t['data'])) ?></td>
                                    <td class="text-end fw-bold fs-5 <?= $t['tipo'] == 'receita' ? 'text-success' : 'text-danger' ?>">
                                        <?= $t['tipo'] == 'receita' ? '+' : '-' ?> R$ <?= number_format($t['valor'], 2, ',', '.') ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-outline-secondary rounded-pill me-1"
                                            data-bs-toggle="modal" data-bs-target="#editTransactionModal"
                                            data-id="<?= $t['id'] ?>"
                                            data-desc="<?= htmlspecialchars($t['descricao'], ENT_QUOTES) ?>"
                                            data-amount="<?= number_format($t['valor'], 2, ',', '.') ?>"
                                            data-type="<?= $t['tipo'] ?>"
                                            data-cat="<?= $t['category_id'] ?>"
                                            data-date="<?= $t['data'] ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="/transaction/delete" method="POST" class="d-inline" onsubmit="return confirm('Excluir esta transação?')">
                                            <input type="hidden" name="transaction_id" value="<?= $t['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Nenhuma transação financeira encontrada no momento.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Configuração Gráficos - Chart.js -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const colorSuccess = '#20c997'; // Teal (Moderno)
    const colorDanger = '#ef476f';  // Rose/Red
    const pieColors = ['#0d6efd', '#6610f2', '#6f42c1', '#d63384', '#fd7e14', '#20c997', '#ffc107', '#0dcaf0'];

    // Bar Chart
    const ctxBar = document.getElementById('barChart');
    if (ctxBar) {
        new Chart(ctxBar.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Balanço do Mês'],
                datasets: [
                    {
                        label: 'Receitas (Entradas)',
                        data: [<?= $receitasDespesas['receitas'] ?? 0 ?>],
                        backgroundColor: colorSuccess,
                        borderRadius: 8,
                        barPercentage: 0.5
                    },
                    {
                        label: 'Despesas (Saídas)',
                        data: [<?= $receitasDespesas['despesas'] ?? 0 ?>],
                        backgroundColor: colorDanger,
                        borderRadius: 8,
                        barPercentage: 0.5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true } } },
                scales: { 
                    y: { beginAtZero: true, grid: { borderDash: [2, 4], color: '#e9ecef' }, border: {display: false} }, 
                    x: { grid: { display: false }, border: {display: false} } 
                }
            }
        });
    }

    // Pie Chart
    const ctxPie = document.getElementById('pieChart');
    if (ctxPie) {
        const categorias = <?= json_encode(array_keys($gastosPorCategoria ?? [])) ?>;
        const valoresCategorias = <?= json_encode(array_values($gastosPorCategoria ?? [])) ?>;

        new Chart(ctxPie.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: categorias,
                datasets: [{
                    data: valoresCategorias,
                    backgroundColor: pieColors,
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 12
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: { position: 'right', labels: { usePointStyle: true, padding: 20, boxWidth: 8 } }
                }
            }
        });
    }
});
</script>

<!-- Edit Transaction Modal -->
<div class="modal fade" id="editTransactionModal" tabindex="-1" aria-labelledby="editTransactionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="editTransactionModalLabel">Editar Transação</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="/transaction/update" method="POST">
                    <input type="hidden" name="transaction_id" id="editTransactionId">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Tipo de Transação</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="editTypeDespesa" value="despesa">
                                <label class="form-check-label text-danger fw-bold" for="editTypeDespesa">
                                    <i class="bi bi-arrow-down-circle me-1"></i> Despesa
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="editTypeReceita" value="receita">
                                <label class="form-check-label text-success fw-bold" for="editTypeReceita">
                                    <i class="bi bi-arrow-up-circle me-1"></i> Receita
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="editDescInput" class="form-label text-muted fw-semibold">Descrição</label>
                        <input type="text" class="form-control form-control-lg rounded-3 fs-6" id="editDescInput" name="description" required>
                    </div>
                    <div class="row mb-3 gx-3">
                        <div class="col-md-6">
                            <label for="editAmountInput" class="form-label text-muted fw-semibold">Valor (R$)</label>
                            <input type="text" class="form-control form-control-lg rounded-3 fs-6 currency-mask" id="editAmountInput" name="amount" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editDateInput" class="form-label text-muted fw-semibold">Data</label>
                            <input type="date" class="form-control form-control-lg rounded-3 fs-6" id="editDateInput" name="date" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="editCategoryInput" class="form-label text-muted fw-semibold">Categoria</label>
                        <select class="form-select form-select-lg rounded-3 fs-6" id="editCategoryInput" name="category_id" required>
                            <?php if(isset($categorias) && !empty($categorias)): ?>
                                <?php foreach($categorias as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?> (<?= ucfirst($cat['type']) ?>)</option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm">
                        <i class="bi bi-check2-circle me-2"></i> Salvar Alterações
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Goal Modal -->
<div class="modal fade" id="goalModal" tabindex="-1" aria-labelledby="goalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="goalModalLabel">Definir Meta de Longo Prazo</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="/goal/add" method="POST">
                    <div class="mb-3">
                        <label for="goalNameInput" class="form-label text-muted fw-semibold">Nome da Meta</label>
                        <input type="text" class="form-control form-control-lg rounded-3 fs-6" id="goalNameInput" name="name" placeholder="Ex: Comprar Carro" value="<?= htmlspecialchars($meta['nome'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="goalAmountInput" class="form-label text-muted fw-semibold">Valor Alvo (R$)</label>
                        <input type="text" class="form-control form-control-lg rounded-3 fs-6 currency-mask" id="goalAmountInput" name="target_amount" placeholder="0,00" value="<?= !empty($meta['valor_alvo']) ? number_format($meta['valor_alvo'], 2, ',', '.') : '' ?>" required>
                    </div>
                    <div class="mb-4">
                        <label for="goalDateInput" class="form-label text-muted fw-semibold">Data Alvo</label>
                        <input type="date" class="form-control form-control-lg rounded-3 fs-6" id="goalDateInput" name="target_date" value="<?= htmlspecialchars($meta['data_alvo'] ?? '') ?>" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-3 rounded-pill fw-bold shadow-sm">
                        <i class="bi bi-flag me-2"></i> Salvar Meta
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Add Transaction Modal -->
<div class="modal fade" id="addTransactionModal" tabindex="-1" aria-labelledby="addTransactionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="addTransactionModalLabel">Nova Transação</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="/transaction/add" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Tipo de Transação</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="typeDespesa" value="despesa" checked>
                                <label class="form-check-label text-danger fw-bold" for="typeDespesa">
                                    <i class="bi bi-arrow-down-circle me-1"></i> Despesa
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="typeReceita" value="receita">
                                <label class="form-check-label text-success fw-bold" for="typeReceita">
                                    <i class="bi bi-arrow-up-circle me-1"></i> Receita
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="descInput" class="form-label text-muted fw-semibold">Descrição</label>
                        <input type="text" class="form-control form-control-lg rounded-3 fs-6" id="descInput" name="description" placeholder="Ex: Mercado, Salário..." required>
                    </div>
                    <div class="row mb-3 gx-3">
                        <div class="col-md-6">
                            <label for="amountInput" class="form-label text-muted fw-semibold">Valor (R$)</label>
                            <input type="text" class="form-control form-control-lg rounded-3 fs-6 currency-mask" id="amountInput" name="amount" placeholder="0,00" required>
                        </div>
                        <div class="col-md-6">
                            <label for="dateInput" class="form-label text-muted fw-semibold">Data</label>
                            <input type="date" class="form-control form-control-lg rounded-3 fs-6" id="dateInput" name="date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="categoryInput" class="form-label text-muted fw-semibold">Categoria</label>
                        <select class="form-select form-select-lg rounded-3 fs-6" id="categoryInput" name="category_id" required>
                            <option value="" disabled selected>Selecione uma categoria...</option>
                            <?php if(isset($categorias) && !empty($categorias)): ?>
                                <?php foreach($categorias as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?> (<?= ucfirst($cat['type']) ?>)</option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm">
                        <i class="bi bi-check2-circle me-2"></i> Salvar Transação
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Preenche o modal de edição com os dados da transação
    document.getElementById('editTransactionModal').addEventListener('show.bs.modal', function(event) {
        const btn = event.relatedTarget;
        document.getElementById('editTransactionId').value = btn.dataset.id;
        document.getElementById('editDescInput').value = btn.dataset.desc;
        document.getElementById('editAmountInput').value = btn.dataset.amount;
        document.getElementById('editDateInput').value = btn.dataset.date;
        document.getElementById('editCategoryInput').value = btn.dataset.cat;
        const typeRadio = document.querySelector('#editTransactionModal input[name="type"][value="' + btn.dataset.type + '"]');
        if (typeRadio) typeRadio.checked = true;
    });

    const currencyInputs = document.querySelectorAll('.currency-mask');
    currencyInputs.forEach(function(input) {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, ''); // Remove tudo que não for dígito
            if(value === '') {
                e.target.value = '';
                return;
            }
            value = (parseInt(value, 10) / 100).toFixed(2) + '';
            value = value.replace(".", ",");
            value = value.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
            e.target.value = value;
        });
        
        // Formataçao inicial se já vier preenchido
        if (input.value && !input.value.includes(',')) {
            let initialVal = (parseFloat(input.value)).toFixed(2).replace('.', ',');
            initialVal = initialVal.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
            input.value = initialVal;
        }
    });
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>