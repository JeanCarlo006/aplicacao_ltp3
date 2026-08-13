CREATE DATABASE IF NOT EXISTS inventario_ifto;
USE inventario_ifto;

CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    quantidade INT NOT NULL
);
