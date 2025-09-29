-- create database vendas;
use vendas;


-- Tabela de produtos
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    imagem VARCHAR(255) NOT NULL
);

insert into produtos values (null, "camiseta", 200.00, "./upload/1.jpg");
insert into produtos values (null, "short", 300.00, "./upload/2.jpg");

select * from produtos;


-- Tabela de carrinho
CREATE TABLE carrinho (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(100) NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT DEFAULT 1,
    FOREIGN KEY (produto_id) REFERENCES produtos(id)
);