<?php
namespace Lopee\MvcCoude\model;

use Lopee\MvcCoude\Utils\Database;
use PDO;

class Finance {

    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Calcula o saldo total acumulado de um usuário
     * Soma todas as receitas e subtrai todas as despesas concluídas.
     */
    public function getSaldoTotal($userId) {
        $stmt = $this->db->prepare("
            SELECT 
                SUM(CASE WHEN type = 'receita' THEN amount ELSE 0 END) - 
                SUM(CASE WHEN type = 'despesa' THEN amount ELSE 0 END) AS saldo
            FROM transactions 
            WHERE user_id = :user_id AND status = 'concluida'
        ");
        $stmt->execute(['user_id' => $userId]);
        $result = $stmt->fetch();
        return $result['saldo'] ?? 0.00;
    }

    /**
     * Busca a meta principal (a que tem a data alvo mais próxima)
     */
    public function getMetaPrincipal($userId) {
        $stmt = $this->db->prepare("
            SELECT name as nome, target_amount as valor_alvo, saved_amount as valor_poupado, target_date as data_alvo 
            FROM goals 
            WHERE user_id = :user_id AND status = 'em_andamento'
            ORDER BY target_date ASC 
            LIMIT 1
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch() ?: null;
    }

    /**     * Define ou atualiza a meta principal do usuário
     */
    public function setMeta($userId, $name, $target_amount, $target_date) {
        // Verifica se já existe uma meta em andamento
        $stmt = $this->db->prepare("SELECT id FROM goals WHERE user_id = :user_id AND status = 'em_andamento'");
        $stmt->execute(['user_id' => $userId]);
        $meta = $stmt->fetch();

        if ($meta) {
            $update = $this->db->prepare("UPDATE goals SET name = :name, target_amount = :amount, target_date = :date WHERE id = :id");
            return $update->execute([
                'name' => $name,
                'amount' => $target_amount,
                'date' => $target_date,
                'id' => $meta['id']
            ]);
        } else {
            $insert = $this->db->prepare("INSERT INTO goals (user_id, name, target_amount, saved_amount, target_date, status) VALUES (:user_id, :name, :amount, 0, :date, 'em_andamento')");
            return $insert->execute([
                'user_id' => $userId,
                'name' => $name,
                'amount' => $target_amount,
                'date' => $target_date
            ]);
        }
    }

    /**
     * Atualiza o valor poupado na meta principal
     */
    public function updateMetaSavedAmount($userId, $saved_amount) {
        $stmt = $this->db->prepare("UPDATE goals SET saved_amount = :saved WHERE user_id = :user_id AND status = 'em_andamento' LIMIT 1");
        return $stmt->execute(['saved' => $saved_amount, 'user_id' => $userId]);
    }

    /**  
     * Traz o compilado de receitas e despesas de um mês e ano específicos.
     */
    public function getResumoMes($userId, $mes, $ano) {
        $stmt = $this->db->prepare("
            SELECT 
                SUM(CASE WHEN type = 'receita' THEN amount ELSE 0 END) AS receitas,
                SUM(CASE WHEN type = 'despesa' THEN amount ELSE 0 END) AS despesas
            FROM transactions
            WHERE user_id = :user_id 
              AND MONTH(transaction_date) = :mes 
              AND YEAR(transaction_date) = :ano
              AND status = 'concluida'
        ");
        $stmt->execute(['user_id' => $userId, 'mes' => $mes, 'ano' => $ano]);
        $result = $stmt->fetch();
        
        return [
            'receitas' => $result['receitas'] ?? 0.00,
            'despesas' => $result['despesas'] ?? 0.00
        ];
    }

    /**
     * Agrupa os gastos do mês separando por Categoria para o Gráfico de Pizza.
     */
    public function getGastosCategoriaMes($userId, $mes, $ano) {
        $stmt = $this->db->prepare("
            SELECT c.name as categoria_nome, SUM(t.amount) as total
            FROM transactions t
            INNER JOIN categories c ON t.category_id = c.id
            WHERE t.user_id = :user_id 
              AND t.type = 'despesa'
              AND t.status = 'concluida'
              AND MONTH(t.transaction_date) = :mes 
              AND YEAR(t.transaction_date) = :ano
            GROUP BY c.id, c.name
            ORDER BY total DESC
        ");
        $stmt->execute(['user_id' => $userId, 'mes' => $mes, 'ano' => $ano]);
        
        $gastos = [];
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $gastos[$row['categoria_nome']] = $row['total'];
        }
        return $gastos;
    }

    /**
     * Traz o extrato das últimas transações financeiras cruzando com as categorias
     */
public function getUltimasTransacoes($userId, $limite = 5, $offset = 0) {
        $stmt = $this->db->prepare("
            SELECT t.id, t.transaction_date as data, t.description as descricao,
                   c.name as categoria, t.category_id, t.amount as valor, t.type as tipo
            FROM transactions t
            INNER JOIN categories c ON t.category_id = c.id
            WHERE t.user_id = :user_id
            ORDER BY t.transaction_date DESC, t.id DESC
            LIMIT :limite OFFSET :offset
        ");
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalTransacoes($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(id) as total FROM transactions WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();
        return $row['total'] ?? 0;
    }

    /**
     * Busca todas as categorias disponíveis para usar no formulário
     */
    public function getCategorias() {
        $stmt = $this->db->query("SELECT id, name, type, icon FROM categories ORDER BY type ASC, name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Exclui uma transação do usuário
     */
    public function deleteTransacao($id, $userId) {
        $stmt = $this->db->prepare("DELETE FROM transactions WHERE id = :id AND user_id = :user_id");
        return $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }

    /**
     * Atualiza uma transação existente do usuário
     */
    public function updateTransacao($id, $userId, $categoryId, $description, $amount, $type, $date) {
        $stmt = $this->db->prepare("
            UPDATE transactions
            SET category_id = :cat_id, description = :desc, amount = :amount, type = :type, transaction_date = :date
            WHERE id = :id AND user_id = :user_id
        ");
        return $stmt->execute([
            'id' => $id,
            'user_id' => $userId,
            'cat_id' => $categoryId,
            'desc' => $description,
            'amount' => $amount,
            'type' => $type,
            'date' => $date
        ]);
    }

    /**
     * Adiciona uma nova transação (Receita ou Despesa)
     */
    public function addTransacao($userId, $categoryId, $description, $amount, $type, $date) {
        $stmt = $this->db->prepare("
            INSERT INTO transactions (user_id, category_id, description, amount, type, transaction_date, status)
            VALUES (:user_id, :cat_id, :desc, :amount, :type, :date, 'concluida')
        ");
        return $stmt->execute([
            'user_id' => $userId,
            'cat_id' => $categoryId,
            'desc' => $description,
            'amount' => $amount,
            'type' => $type,
            'date' => $date
        ]);
    }
}
