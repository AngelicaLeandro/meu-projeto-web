<?php

namespace app\Models;

use core\Model;

class Categoria extends Model
{
    public function listar()
    {
        $sql = "SELECT *
                FROM categoria
                ORDER BY nome";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function listarSubcategorias()
    {
        $sql = "SELECT
                    subcategoria.id_subcategoria,
                    subcategoria.nome,
                    categoria.nome AS categoria
                FROM subcategoria
                INNER JOIN categoria
                    ON subcategoria.id_categoria = categoria.id_categoria
                ORDER BY categoria.nome, subcategoria.nome";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}