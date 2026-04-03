<?php
namespace Lopee\MvcCoude\controllers;

use Lopee\MvcCoude\model\Finance;

class FinanceController {
    
    public function index() {
        $this->ensureAuth();
        
        $financeModel = new Finance();
        
        // Dados para os cards superiores
        $userId = $_SESSION['user_id'];
        $saldoAtual = $financeModel->getSaldoTotal($userId);
        $meta = $financeModel->getMetaPrincipal($userId);
        
        // Garante que a view sempre mostre o saldo mais recente no progresso 
        if ($meta && $saldoAtual > 0) {
            $meta['valor_poupado'] = $saldoAtual;
        }

        // Progresso da Meta
        $progressoMeta = 0;
        if($meta && $meta['valor_alvo'] > 0) {
            $progressoMeta = min(100, round(($meta['valor_poupado'] / $meta['valor_alvo']) * 100, 1));
        }

        // Tempo restante para a Meta
        $tempoRestante = "Meta concluída!";
        if ($meta && strtotime($meta['data_alvo']) >= strtotime(date('Y-m-d'))) {
            $date1 = new \DateTime();
            $date2 = new \DateTime($meta['data_alvo']);
            // Se hoje for igual ao dia de alvo ou maior, marca como concluída ou no dia
            if ($date1->format('Y-m-d') === $date2->format('Y-m-d')) {
                $tempoRestante = "Vence hoje!";
            } else {
                $diff = $date1->diff($date2);
                $parts = [];
                if ($diff->y > 0) $parts[] = $diff->y . ' ano' . ($diff->y > 1 ? 's' : '');
                if ($diff->m > 0) $parts[] = $diff->m . ' mês' . ($diff->m > 1 ? 'es' : '');
                if ($diff->d > 0) $parts[] = $diff->d . ' dia' . ($diff->d > 1 ? 's' : '');
                
                $tempoRestante = implode(', ', $parts);
                if (empty($tempoRestante)) $tempoRestante = "Vence hoje!";
            }
        }
        
        // Dados para os gráficos do Controller 
        $mesAtual = date('m');
        $anoAtual = date('Y');
        
        $receitasDespesasMes = $financeModel->getResumoMes($userId, $mesAtual, $anoAtual);
        $gastosPorCategoria = $financeModel->getGastosCategoriaMes($userId, $mesAtual, $anoAtual);

        // Paginação das Últimas transações
        $paginaAtual = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($paginaAtual < 1) $paginaAtual = 1;
        $limite = 5;
        $offset = ($paginaAtual - 1) * $limite;

        $ultimasTransacoes = $financeModel->getUltimasTransacoes($userId, $limite, $offset);
        $totalTransacoes = $financeModel->getTotalTransacoes($userId);
        $totalPaginas = ceil($totalTransacoes / $limite);

        // Lógica de Alertas
        $alertas = [];
        if ($receitasDespesasMes['despesas'] > $receitasDespesasMes['receitas']) {
            $alertas[] = ['tipo' => 'danger', 'mensagem' => 'Atenção: Suas despesas ultrapassaram suas receitas neste mês!'];
        } else if ($receitasDespesasMes['receitas'] > 0 && ($receitasDespesasMes['despesas'] / $receitasDespesasMes['receitas']) < 0.5) {
            $alertas[] = ['tipo' => 'success', 'mensagem' => 'Excelente! Você gastou menos da metade do que ganhou este mês. Ótimo trabalho para sua meta.'];
        }

        // Traz categorias
        $categorias = $financeModel->getCategorias();

        view('dashboard', [
            'saldo' => $saldoAtual,
            'meta' => $meta,
            'progressoMeta' => $progressoMeta,
            'tempoRestante' => $tempoRestante,
            'receitasDespesas' => $receitasDespesasMes,
            'gastosPorCategoria' => $gastosPorCategoria,
            'transacoes' => $ultimasTransacoes,
            'paginaAtual' => $paginaAtual,
            'totalPaginas' => $totalPaginas,
            'alertas' => $alertas,
            'categorias' => $categorias
        ]);
    }

    public function storeGoal() {
        $this->ensureAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $target_amount = $this->parseCurrency($_POST['target_amount'] ?? '');
            $target_date = $_POST['target_date'] ?? date('Y-m-d');
            $userId = $_SESSION['user_id'];

            if (!empty($name) && $target_amount > 0) {
                $financeModel = new Finance();
                $sucesso = $financeModel->setMeta($userId, $name, $target_amount, $target_date);
                
                // auto-atualizar o valor poupado como o Saldo Atual
                $saldoAtual = $financeModel->getSaldoTotal($userId);
                if ($saldoAtual > 0) {
                    $financeModel->updateMetaSavedAmount($userId, $saldoAtual);
                }

                if ($sucesso) {
                    $_SESSION['message_type'] = 'success';
                    $_SESSION['message'] = 'Meta definida com sucesso!';
                } else {
                    $_SESSION['message_type'] = 'error';
                    $_SESSION['message'] = 'Erro ao definir a meta.';
                }
            } else {
                $_SESSION['message_type'] = 'warning';
                $_SESSION['message'] = 'Preencha os campos da meta corretamente.';
            }
        }
        
        redirect('/dashboard');
        exit;
    }

    public function storeTransaction() {
        $this->ensureAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $description = trim($_POST['description'] ?? '');
            $amount = $this->parseCurrency($_POST['amount'] ?? '');
            $type = $_POST['type'] ?? 'despesa';
            $categoryId = intval($_POST['category_id'] ?? 0);
            $date = $_POST['date'] ?? date('Y-m-d');
            $userId = $_SESSION['user_id'];

            if (!empty($description) && $amount > 0 && $categoryId > 0) {
                $financeModel = new Finance();
                $sucesso = $financeModel->addTransacao($userId, $categoryId, $description, $amount, $type, $date);

                // Auto-atualizar o valor poupado da meta principal sempre que houver nova transação
                $saldoAtual = $financeModel->getSaldoTotal($userId);
                $financeModel->updateMetaSavedAmount($userId, $saldoAtual > 0 ? $saldoAtual : 0);

                if ($sucesso) {
                    $_SESSION['message_type'] = 'success';
                    $_SESSION['message'] = 'Transação salva com sucesso!';
                } else {
                    $_SESSION['message_type'] = 'error';
                    $_SESSION['message'] = 'Erro ao salvar a transação.';
                }
            } else {
                $_SESSION['message_type'] = 'warning';
                $_SESSION['message'] = 'Preencha todos os campos corretamente.';
            }
        }
        
        redirect('/dashboard');
        exit;
    }

    public function deleteTransaction() {
        $this->ensureAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['transaction_id'] ?? 0);
            $userId = $_SESSION['user_id'];

            if ($id > 0) {
                $financeModel = new Finance();
                $sucesso = $financeModel->deleteTransacao($id, $userId);

                $saldoAtual = $financeModel->getSaldoTotal($userId);
                $financeModel->updateMetaSavedAmount($userId, $saldoAtual > 0 ? $saldoAtual : 0);

                if ($sucesso) {
                    $_SESSION['message_type'] = 'success';
                    $_SESSION['message'] = 'Transação excluída com sucesso!';
                } else {
                    $_SESSION['message_type'] = 'error';
                    $_SESSION['message'] = 'Erro ao excluir a transação.';
                }
            }
        }

        redirect('/dashboard');
        exit;
    }

    public function updateTransaction() {
        $this->ensureAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['transaction_id'] ?? 0);
            $description = trim($_POST['description'] ?? '');
            $amount = $this->parseCurrency($_POST['amount'] ?? '');
            $type = $_POST['type'] ?? 'despesa';
            $categoryId = intval($_POST['category_id'] ?? 0);
            $date = $_POST['date'] ?? date('Y-m-d');
            $userId = $_SESSION['user_id'];

            if ($id > 0 && !empty($description) && $amount > 0 && $categoryId > 0) {
                $financeModel = new Finance();
                $sucesso = $financeModel->updateTransacao($id, $userId, $categoryId, $description, $amount, $type, $date);

                $saldoAtual = $financeModel->getSaldoTotal($userId);
                $financeModel->updateMetaSavedAmount($userId, $saldoAtual > 0 ? $saldoAtual : 0);

                if ($sucesso) {
                    $_SESSION['message_type'] = 'success';
                    $_SESSION['message'] = 'Transação atualizada com sucesso!';
                } else {
                    $_SESSION['message_type'] = 'error';
                    $_SESSION['message'] = 'Erro ao atualizar a transação.';
                }
            } else {
                $_SESSION['message_type'] = 'warning';
                $_SESSION['message'] = 'Preencha todos os campos corretamente.';
            }
        }

        redirect('/dashboard');
        exit;
    }

    private function ensureAuth() {
        if (!isset($_SESSION['user_id'])) {
            redirect('/login');
            exit;
        }
    }

    private function parseCurrency($value) {
        if (empty($value)) return 0.0;
        // Remove tudo que não for dígito
        $value = preg_replace('/[^\d,]/', '', $value);
        // Substitui a vírgula por ponto
        $value = str_replace(',', '.', $value);
        return floatval($value);
    }
}
