-- Criação do Banco de Dados
CREATE DATABASE IF NOT EXISTS  biblioteca DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE biblioteca;

CREATE TABLE usuario(
 id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    cpf VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    foto_perfil VARCHAR(255),
    telefone VARCHAR(20) NOT NULL,
    tipo_usuario VARCHAR(30) NOT NULL;
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE categoria (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
);

CREATE TABLE subcategoria (
    id_subcategoria INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    id_categoria INT NOT NULL,
    CONSTRAINT fk_subcategoria_categoria
        FOREIGN KEY (id_categoria)
        REFERENCES categoria(id_categoria)
);


CREATE TABLE livro(
id_livro INT AUTO_INCREMENT PRIMARY KEY,
nome_livro VARCHAR (200) NOT NULL,
autor VARCHAR (100) NOT NULL,
isbn VARCHAR(50) NOT NULL UNIQUE,
ano_publicacao DATE NOT NULL,
capa VARCHAR (100) NOT NULL,
descricao VARCHAR (1000) NOT NULL,
arquivo VARCHAR (100) NOT NULL,
id_subcategoria INT NOT NULL,
    
    CONSTRAINT fk_livro_subcategoria
    	FOREIGN KEY (id_subcategoria)
        REFERENCES subcategoria(id_subcategoria)
);