<?php

namespace app\Models;

use Core\Model;

use PDO;


class Book extends Model
{
    public function listar($busca = '')
    {
        $sql = "SELECT
                    l.id_livro,
                    l.nome_livro,
                    l.autor,
                    l.isbn,
                    l.ano_publicacao,
                    l.capa,
                    l.descricao,
                    l.arquivo,
                    l.id_subcategoria,
                    s.nome AS subcategoria,
                    c.nome AS categoria
                FROM livro l
                INNER JOIN subcategoria s
                    ON l.id_subcategoria = s.id_subcategoria
                INNER JOIN categoria c
                    ON s.id_categoria = c.id_categoria";

        $parametros = [];

        if ($busca !== '') {
            $sql .= " WHERE l.nome_livro LIKE ?
                      OR l.autor LIKE ?
                      OR l.isbn LIKE ?";


        $termo = '%'. $busca .'%';
        $parametros = [$termo,$termo,$termo];

        }

        $sql .= " ORDER BY l.nome_livro ASC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute($parametros);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT *
                FROM livro
                WHERE id_livro = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function listarSubcategorias()
    {
        $sql = "SELECT
                    s.id_subcategoria,
                    s.nome,
                    c.nome AS categoria
                FROM subcategoria s
                INNER JOIN categoria c
                    ON s.id_categoria = c.id_categoria
                ORDER BY c.nome, s.nome";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function inserir(
        $nome_livro,
        $autor,
        $isbn,
        $ano_publicacao,
        $capa,
        $descricao,
        $arquivo,
        $id_subcategoria
    ) {
        $sql = "INSERT INTO livro
                (
                    nome_livro,
                    autor,
                    isbn,
                    ano_publicacao,
                    capa,
                    descricao,
                    arquivo,
                    id_subcategoria
                )
                VALUES
                (
                    :nome_livro,
                    :autor,
                    :isbn,
                    :ano_publicacao,
                    :capa,
                    :descricao,
                    :arquivo,
                    :id_subcategoria
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':nome_livro', $nome_livro);
        $stmt->bindValue(':autor', $autor);
        $stmt->bindValue(':isbn', $isbn);
        $stmt->bindValue(':ano_publicacao', $ano_publicacao);
        $stmt->bindValue(':capa', $capa);
        $stmt->bindValue(':descricao', $descricao);
        $stmt->bindValue(':arquivo', $arquivo);
        $stmt->bindValue(':id_subcategoria', $id_subcategoria);

        return $stmt->execute();
    }

    public function atualizar(
        $id_livro,
        $nome_livro,
        $autor,
        $isbn,
        $ano_publicacao,
        $capa,
        $descricao,
        $arquivo,
        $id_subcategoria
    ) {
        $sql = "UPDATE livro
                SET
                    nome_livro = :nome_livro,
                    autor = :autor,
                    isbn = :isbn,
                    ano_publicacao = :ano_publicacao,
                    capa = :capa,
                    descricao = :descricao,
                    arquivo = :arquivo,
                    id_subcategoria = :id_subcategoria
                WHERE id_livro = :id_livro";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':id_livro', $id_livro);
        $stmt->bindValue(':nome_livro', $nome_livro);
        $stmt->bindValue(':autor', $autor);
        $stmt->bindValue(':isbn', $isbn);
        $stmt->bindValue(':ano_publicacao', $ano_publicacao);
        $stmt->bindValue(':capa', $capa);
        $stmt->bindValue(':descricao', $descricao);
        $stmt->bindValue(':arquivo', $arquivo);
        $stmt->bindValue(':id_subcategoria', $id_subcategoria);

        return $stmt->execute();
    }

    public function excluir($id)
    {
        $sql = "DELETE FROM livro
                WHERE id_livro = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);

        return $stmt->execute();
    }

    public function listarRecentes($limite = 6)
    {
        $sql = "SELECT
                    l.id_livro,
                    l.nome_livro AS titulo,
                    l.autor,
                    YEAR(l.ano_publicacao) AS ano,
                    l.capa,
                    s.nome AS subcategoria,
                    c.nome AS categoria
                FROM livro l
                INNER JOIN subcategoria s
                    ON l.id_subcategoria = s.id_subcategoria
                INNER JOIN categoria c
                    ON s.id_categoria = c.id_categoria
                ORDER BY l.id_livro DESC
                LIMIT :limite";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':limite',
            (int) $limite,
            \PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }
}
