
DROP DATABASE IF EXISTS agenda;

CREATE DATABASE agenda CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE agenda;


CREATE TABLE contatos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE, -- Não permite CPFs repetidos
    email VARCHAR(100),
    telefone VARCHAR(14),
    endereco VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    estoque INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO contatos (nome, email, telefone) VALUES
('Ana Silva', 'ana.silva@email.com', '(11) 91234-5678'),
('Bruno Costa', 'bruno.costa@email.com', '(21) 98765-4321'),
('Carla Mendes', 'carla.mendes@email.com', '(31) 99876-5432'),
('Diego Rocha', 'diego.rocha@email.com', '(41) 97654-3210'),
('Elena Ferreira', 'elena.ferreira@email.com', '(51) 96543-2109'),
('Ana Souza', 'ana.souza@email.com', '(11) 98888-1111'),
('Carlos Lima', 'carlos.lima@email.com', '(21) 97777-2222'),
('Beatriz Reis', 'beatriz.reis@email.com', '(31) 96666-3333');

INSERT INTO clientes (nome, cpf, email, telefone, endereco) VALUES 
('Marcos Silva', '123.456.789-00', 'marcos@email.com', '(11) 91111-4444', 'Rua das Flores, 123'),
('Julia Costa', '987.654.321-11', 'julia@email.com', '(21) 92222-5555', 'Av. Central, 456'),
('Roberto Dias', '456.789.123-22', 'roberto@email.com', '(31) 93333-6666', 'Alameda Verde, 789');

INSERT INTO produtos (nome, descricao, preco, estoque) VALUES 
('Notebook Ultra', 'Notebook com 16GB de RAM e 512GB SSD', 3499.90, 10),
('Mouse Sem Fio', 'Mouse ergonômico com conexão Bluetooth', 89.90, 50),
('Teclado Mecânico', 'Teclado RGB switch blue padrão ABNT2', 249.00, 25);

USE agenda;


TRUNCATE TABLE contatos;

INSERT INTO contatos (nome, email, telefone) VALUES
('Ana Silva', 'ana.silva@email.com', '(11) 91234-5678'),
('Bruno Costa', 'bruno.costa@email.com', '(21) 98765-4321'),
('Carla Mendes', 'carla.mendes@email.com', '(31) 99876-5432'),
('Diego Rocha', 'diego.rocha@email.com', '(41) 97654-3210'),
('Elena Ferreira', 'elena.ferreira@email.com', '(51) 96543-2109'),
('Ana Souza', 'ana.souza@email.com', '(11) 98888-1111'),
('Carlos Lima', 'carlos.lima@email.com', '(21) 97777-2222'),
('Beatriz Reis', 'beatriz.reis@email.com', '(31) 96666-3333');

USE agenda;

INSERT INTO contatos (nome, email, telefone) VALUES 
('Zulmira Santos', 'zulmira@email.com', '(11) 99999-9999');

USE agenda;

ALTER TABLE produtos ADD COLUMN imagem VARCHAR(255) NULL AFTER estoque;

USE agenda;

CREATE INDEX idx_nome ON contatos(nome);
CREATE INDEX idx_email ON contatos(email);