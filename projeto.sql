CREATE DATABASE projeto;

USE projeto;

CREATE TABLE perfil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(100) NOT NULL
);

INSERT INTO perfil (descricao) VALUES 
('Administrador'), 
('Usuário');

CREATE TABLE usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    id_perfil INT NOT NULL,
    FOREIGN KEY (id_perfil) REFERENCES perfil(id)
);

CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10, 2) NOT NULL
);

CREATE TABLE carrinho (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    produto_id INT NOT NULL,
    descricao TEXT,
    FOREIGN KEY (usuario_id) REFERENCES usuario(id),
    FOREIGN KEY (produto_id) REFERENCES produtos(id)
);

CREATE TABLE historico_compras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    produto_nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    data_compra TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuario(id)
);

INSERT INTO usuario (nome, email, senha, id_perfil) VALUES 
('Rocque', 'rocque@gmail.com', MD5('rocque123'), 1),
('Iago', 'iago@gmail.com', MD5('iago123'), 2);

INSERT INTO produtos (nome, descricao, preco) 
VALUES 
('Camisa', 'Camisa personalizada', 100.00),
('Casaco', 'Casaco personalizado', 120.00),
('Estampa', 'Estampa personalizada', 25.00);

SELECT * FROM usuario;

SELECT * FROM produtos;

SELECT * FROM historico_compras;