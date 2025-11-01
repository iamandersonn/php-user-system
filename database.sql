-- Criação do banco e tabela de usuários
CREATE DATABASE IF NOT EXISTS php_user_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE php_user_system;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Usuário de teste:
INSERT INTO users (name, email, password)
VALUES ('Teste Admin', 'admin@example.com', '$2y$10$u1Yf1bV3f3K6NQjZKkYvAe3kY2dQ2q1ZzX7wQqzQxG5y6vF7tK1u'); -- senha: "senha123"
