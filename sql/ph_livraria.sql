-- Script SQL para MySQL / MariaDB (use este arquivo se seu professor pedir SQL separado)
CREATE DATABASE IF NOT EXISTS ph_livraria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ph_livraria;
CREATE TABLE IF NOT EXISTS livros (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(160) NOT NULL,
  autor VARCHAR(120) NOT NULL,
  categoria VARCHAR(80) NOT NULL,
  isbn VARCHAR(30) NULL,
  quantidade INT NOT NULL DEFAULT 0,
  preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
-- Exemplos de dados para testar (opcional)
INSERT INTO livros (titulo,autor,categoria,isbn,quantidade,preco) VALUES
('Dom Casmurro','Machado de Assis','Romance','9788594318602',8,24.90),
('O Hobbit','J. R. R. Tolkien','Fantasia','9788595084742',5,39.90),
('1984','George Orwell','Ficção','9788535914849',12,29.90);
