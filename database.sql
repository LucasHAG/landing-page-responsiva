create database iclad;

use iclad;

create table usuario(
id int(10) unique auto_increment primary key,
nome varchar(100) not null,
email varchar(100) not null,
senha varchar(100) not null,
tentativas_login int(11),
ultima_tentativa datetime);

select*from usuario;

create table administrador(
id int (10) unique auto_increment primary key,
nome varchar(100) not null,
login varchar(100) not null,
senha varchar(100) not null,
tentativas_login int(11),
ultima_tentativa datetime);

select*from administrador;

create table produtos (
id INT auto_increment primary key not null,
nome varchar(100) not null,
descricao TEXT,
preco DECIMAL(10,2) not null,
imagem varchar(250),
categoria VARCHAR(50));

select * from produtos;

CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    produtos TEXT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    entrega_tipo VARCHAR(20),
    endereco TEXT,
    pagamento VARCHAR(50),
    parcelas INT DEFAULT NULL,
    data_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuario(id));
    
ALTER TABLE pedidos ADD status VARCHAR(50) DEFAULT 'preparando';

select * from pedidos;

CREATE TABLE cupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE,
    tipo ENUM('desconto', 'frete') NOT NULL,
    porcentagem INT,
    valor_minimo DECIMAL(10,2),
    usuario_id INT,
    data_geracao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    valido BOOLEAN DEFAULT 1,
    FOREIGN KEY (usuario_id) REFERENCES usuario(id));

ALTER TABLE cupons ADD COLUMN usado BOOLEAN DEFAULT 0;

select * from cupons;