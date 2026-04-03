CREATE DATABASE IF NOT EXISTS mvc_coude_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mvc_coude_db;

-- =======================================================
-- 1. TABELA DE USUÁRIOS
-- =======================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =======================================================
-- 2. TABELA DE CATEGORIAS FRONT-END 
-- =======================================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type ENUM('receita', 'despesa') NOT NULL,
    color VARCHAR(7) DEFAULT '#808080',
    icon VARCHAR(50) DEFAULT 'bi-tag',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserindo Categorias Iniciais Predefinidas com Identidade Visual
INSERT INTO categories (name, type, color, icon) VALUES 
('Salário', 'receita', '#20c997', 'bi-cash-coin'),
('Investimentos', 'receita', '#0dcaf0', 'bi-graph-up-arrow'),
('Freelance', 'receita', '#6f42c1', 'bi-laptop'),
('Moradia', 'despesa', '#0d6efd', 'bi-house'),
('Alimentação', 'despesa', '#fd7e14', 'bi-cart'),
('Transporte', 'despesa', '#ffc107', 'bi-car-front'),
('Educação', 'despesa', '#6f42c1', 'bi-book'),
('Lazer', 'despesa', '#d63384', 'bi-controller'),
('Saúde', 'despesa', '#dc3545', 'bi-heart-pulse');

-- =======================================================
-- 3. TABELA DE CONTAS E CARTEIRAS 
-- =======================================================
CREATE TABLE IF NOT EXISTS accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL COMMENT 'Ex: Nubank, Bradesco, Carteira Física',
    account_type ENUM('corrente', 'poupanca', 'investimento', 'dinheiro') DEFAULT 'corrente',
    balance DECIMAL(15, 2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =======================================================
-- 4. TABELA MESTRE DE TRANSAÇÕES
-- =======================================================
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    account_id INT DEFAULT NULL,
    category_id INT NOT NULL,
    description VARCHAR(255) NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    type ENUM('receita', 'despesa') NOT NULL,
    transaction_date DATE NOT NULL,
    status ENUM('concluida', 'pendente', 'cancelada') DEFAULT 'concluida',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE SET NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- =======================================================
-- 5. TABELA DE METAS DE LONGO PRAZO
-- =======================================================
CREATE TABLE IF NOT EXISTS goals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(150) NOT NULL COMMENT 'Ex: Comprar Apartamento',
    description TEXT,
    target_amount DECIMAL(15, 2) NOT NULL,
    saved_amount DECIMAL(15, 2) DEFAULT 0.00,
    target_date DATE NOT NULL,
    status ENUM('em_andamento', 'concluida', 'pausada') DEFAULT 'em_andamento',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =======================================================
-- 6. ÍNDICES DE OTIMIZAÇÃO 
-- =======================================================
CREATE INDEX idx_transactions_dashboard ON transactions(user_id, transaction_date, type, status);
CREATE INDEX idx_goals_active ON goals(user_id, status, target_date);
