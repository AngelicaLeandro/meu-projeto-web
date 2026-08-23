<?php

namespace app\Models;

use core\Model;

class Usuario extends Model {

    public function inserir($nome, $email, $senha, $telefone, $foto_perfil, $cpf, $tipo_usuario) {
        $sql = "INSERT INTO usuario (nome, email, senha, telefone, foto_perfil, cpf, tipo_usuario)
                VALUES (:nome, :email, :senha, :telefone, :foto_perfil, :cpf, :tipo_usuario)";

        $smt = $this->db->prepare($sql);

        $smt->bindValue(':nome', $nome);
        $smt->bindValue(':email', $email);
        $smt->bindValue(':senha', $senha);
        $smt->bindValue(':telefone', $telefone);
        $smt->bindValue(':foto_perfil', $foto_perfil);
        $smt->bindValue(':cpf', $cpf);
        $smt->bindValue(':tipo_usuario', $tipo_usuario);

        return $smt->execute();
    }
}