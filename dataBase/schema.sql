CREATE DATABASE IF NOT EXISTS biblioteca
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE biblioteca;


CREATE TABLE IF NOT EXISTS usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    foto_perfil VARCHAR(255) NULL,
    telefone VARCHAR(20) NOT NULL,
    tipo_usuario VARCHAR(30) NOT NULL DEFAULT 'leitor',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);



CREATE TABLE IF NOT EXISTS categoria (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS subcategoria (
    id_subcategoria INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    id_categoria INT NOT NULL,

    CONSTRAINT fk_subcategoria_categoria
        FOREIGN KEY (id_categoria)
        REFERENCES categoria(id_categoria)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS livro (
    id_livro INT AUTO_INCREMENT PRIMARY KEY,
    nome_livro VARCHAR(200) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    isbn VARCHAR(50) NOT NULL UNIQUE,
    editora VARCHAR(150) NOT NULL,
    ano_publicacao YEAR NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    capa VARCHAR(255) NULL,
    descricao VARCHAR(1000) NULL,
    arquivo VARCHAR(255) NULL,
    id_subcategoria INT NOT NULL,

    CONSTRAINT fk_livro_subcategoria
        FOREIGN KEY (id_subcategoria)
        REFERENCES subcategoria(id_subcategoria)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

INSERT IGNORE INTO categoria (id_categoria, nome) VALUES
(1, 'Ficção'),
(2, 'Romance'),
(3, 'Fantasia'),
(4, 'Literatura Brasileira'),
(5, 'Suspense');

INSERT IGNORE INTO subcategoria (id_subcategoria, nome, id_categoria) VALUES
(1, 'Fantasia', 3),
(2, 'Romance Contemporâneo', 2),
(3, 'Literatura Brasileira', 4),
(4, 'Suspense Psicológico', 5),
(5, 'Ficção Geral', 1);