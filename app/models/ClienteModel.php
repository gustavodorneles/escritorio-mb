<?php

namespace App\Models;

use App\Core\Model;

class ClienteModel extends Model
{
    public function getAll()
    {
        $sql = "SELECT c.id, p.nome, p.email, p.celular, tc.nome AS tipo 
                FROM clientes c 
                JOIN pessoas p ON c.pessoa_id = p.id 
                JOIN tipos_cliente tc ON c.tipo_cliente_id = tc.id";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM pessoas p JOIN clientes c ON p.id = c.pessoa_id WHERE c.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getTiposCliente()
    {
        $stmt = $this->db->query("SELECT id, nome FROM tipos_cliente");
        return $stmt->fetchAll();
    }

    public function create($data)
    {
        // Criar pessoa
        $sql = "INSERT INTO pessoas (nome, email, celular, ...) VALUES (?, ?, ?, ...)";
        // Executar e pegar ID
        // Depois inserir em clientes
    }

    public function update($data) { /* Implementar */ }
    public function delete($id) { /* Implementar */ }
}