<?php

namespace app\Models;

use Core\Model;

use PDO;

class Usuario extends Model
{
    public function listar($busca = '')
    {
        $sql = "SELECT
                    id,
                    nome,
                    email,
                    cpf,
                    telefone,
                    tipo_usuario,
                    foto_perfil
                FROM usuario";

        $parametros = [];


        if ($busca !== '') {
            $sql .= " WHERE nome LIKE ?
                      OR cpf LIKE ?
                      OR email LIKE ?";
        
        $termo ='%'. $busca . '%';
        $parametros = [$termo,$termo,$termo];

        }

        $sql .= " ORDER BY nome ASC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute($parametros);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT *
                FROM usuario
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function buscarPorEmail($email)
    {
        $sql = "SELECT *
                FROM usuario
                WHERE email = :email";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function buscarPorCpf($cpf){
        $sql = "SELECT * FROM usuario WHERE cpf = :cpf";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':cpf',$cpf);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function inserir(
        $nome,
        $email,
        $senha,
        $telefone,
        $foto_perfil,
        $cpf,
        $tipo_usuario
    ) {

    
        $sql = "INSERT INTO usuario
                (
                    nome,
                    email,
                    senha,
                    telefone,
                    foto_perfil,
                    cpf,
                    tipo_usuario
                )
                VALUES
                (
                    :nome,
                    :email,
                    :senha,
                    :telefone,
                    :foto_perfil,
                    :cpf,
                    :tipo_usuario
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':senha', $senha);
        $stmt->bindValue(':telefone', $telefone);
        $stmt->bindValue(':foto_perfil', $foto_perfil);
        $stmt->bindValue(':cpf', $cpf);
        $stmt->bindValue(':tipo_usuario', $tipo_usuario);

        return $stmt->execute();
    }

    public function atualizar(
        $id,
        $nome,
        $email,
        $telefone,
        $cpf,
        $tipo_usuario,
        $foto_perfil
    ) {
        $sql = "UPDATE usuario
                SET
                    nome = :nome,
                    email = :email,
                    telefone = :telefone,
                    cpf = :cpf,
                    tipo_usuario = :tipo_usuario,
                    foto_perfil = :foto_perfil
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':id', $id);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':telefone', $telefone);
        $stmt->bindValue(':cpf', $cpf);
        $stmt->bindValue(':tipo_usuario', $tipo_usuario);
        $stmt->bindValue(':foto_perfil', $foto_perfil);

        return $stmt->execute();
    }

    public function alterarSenha($id, $senha)
    {
        $sql = "UPDATE usuario
                SET senha = :senha
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':id', $id);
        $stmt->bindValue(':senha', $senha);

        return $stmt->execute();
    }

    public function excluir($id)
    {
        $sql = "DELETE FROM usuario
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);

        return $stmt->execute();
    }
}