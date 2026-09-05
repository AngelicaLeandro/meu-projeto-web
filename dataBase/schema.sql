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
    telefone VARCHAR(11) NOT NULL,
    tipo_usuario VARCHAR(30) NOT NULL DEFAULT 'leitor',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO `usuario` (`nome`, `email`, `cpf`, `senha`, `foto_perfil`, `telefone`, `tipo_usuario`, `criado_em`) VALUES
('admin', 'admin@biblioteca.com', '12345678988', '$2y$10$8U9uLbmvAF6m2fGY6yaIWuddbO8IQsvbEBvf2nGMprbcSaY.vZH42', NULL, '8799057482', 'administrador', '2026-08-30 19:30:30');

CREATE TABLE IF NOT EXISTS categoria (
    id_categoria INT  PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE
);

INSERT INTO `categoria` (`id_categoria`, `nome`) VALUES
    (2, 'Fantasia'),
    (3, 'Ficção'),
    (4, 'Literatura Brasileira'),
    (6, 'Não Ficção'),
    (1, 'Romance'),
    (5, 'Suspense');

CREATE TABLE IF NOT EXISTS subcategoria (
    id_subcategoria INT  PRIMARY KEY ,
    nome VARCHAR(100) NOT NULL UNIQUE,
    id_categoria INT NOT NULL,

    CONSTRAINT fk_subcategoria_categoria
        FOREIGN KEY (id_categoria)
        REFERENCES categoria(id_categoria)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

INSERT INTO `subcategoria` (`id_subcategoria`, `nome`, `id_categoria`) VALUES
(1, 'Romance Contemporâneo', 1),
(2, 'Romance Histórico', 1),
(3, 'Fantasia Épica', 2),
(4, 'Fantasia Juvenil', 2),
(5, 'Ficção Científica', 3),
(6, 'Distopia', 3),
(7, 'Literatura Nacional', 4),
(8, 'Literatura Clássica', 4),
(9, 'Suspense Policial', 5),
(10, 'Thriller Psicológico', 5),
(11, 'Biografia', 6),
(12, 'Desenvolvimento Pessoal', 6);

CREATE TABLE IF NOT EXISTS livro (
    id_livro INT(11) AUTO_INCREMENT PRIMARY KEY,
    nome_livro VARCHAR(200) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    isbn VARCHAR(50) NOT NULL UNIQUE,
    ano_publicacao YEAR NOT NULL,
    capa VARCHAR(255) NULL,
    descricao VARCHAR(1000) NULL,
    arquivo VARCHAR(255) NULL,
    id_subcategoria INT(11) NOT NULL,

    CONSTRAINT fk_livro_subcategoria
        FOREIGN KEY (id_subcategoria)
        REFERENCES subcategoria(id_subcategoria)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

INSERT INTO `livro` (`id_livro`, `nome_livro`, `autor`, `isbn`, `ano_publicacao`, `capa`, `descricao`, `arquivo`, `id_subcategoria`) VALUES
(2, 'Messias de Duna: Livro 2', 'Frank Herbert', '8576573822', '2017-01-01', 'capa_6a8c9e12513e4.jpg', 'Doze anos se passaram desde que Paul Atreides ascendeu ao trono e acumulou os títulos de imperador e messias. Líder do maior império que a humanidade já viu, Paul está terrivelmente consciente do peso de suas decisões. Arrakis tornou-se o centro do Imperium, de onde os fremen se propagaram a fim de levar sua filosofia e forma de governar aos planetas por eles conquistados. Os inevitáveis conflitos gerados por essa expansão fazem importantes facções contrárias ao imperador reunirem forças para detê-lo. Uma grande disputa está prestes a ter início nos bastidores do poder, e apenas Muad’Dib pode decidir o destino de todos. Messias de Duna é o segundo volume da série criada por frank herbert. Ele revela um lado mais humano de seus personagens, além de aprofundar e estender o universo de Duna, aliando discussões políticas, filosóficas e religiosas à épica história de poder, vingança e redenção.', NULL, 5),
(3, 'A Guerra dos Tronos : As Crônicas de Gelo e Fogo, volume 1', 'George R. R. Martin', '8556510787', '2019-01-01', 'capa_6a8f69dfdc10a.jpg', 'A guerra dos tronos é o primeiro livro da série best-seller internacional As Crônicas de Gelo e Fogo, que deu origem à adaptação de sucesso da HBO, Game of Thrones.\r\nO verão pode durar décadas. O inverno, toda uma vida. E a guerra dos tronos começou. Como Guardião do Norte, lorde Eddard Stark não fica feliz quando o rei Robert o proclama a nova Mão do Rei. Sua honra o obriga a aceitar o cargo e deixar seu posto em Winterfell para rumar para a corte, onde os homens fazem o que lhes convém, não o que devem... e onde um inimigo morto é algo a ser admirado.', NULL, 3);



