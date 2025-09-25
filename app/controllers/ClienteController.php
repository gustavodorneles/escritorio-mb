<?php

namespace App\Controllers;

use App\Models\ClienteModel;

class ClienteController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = new ClienteModel();
    }

    public function listar()
    {
        $clientes = $this->model->getAll();
        $this->view('clientes/listar', ['clientes' => $clientes]);
    }

    public function formulario($id = null)
    {
        $cliente = $id ? $this->model->getById($id) : null;
        $tipos = $this->model->getTiposCliente();
        $this->view('clientes/formulario', ['cliente' => $cliente, 'tipos' => $tipos]);
    }

    public function salvar()
    {
        $data = $_POST;
        if (isset($data['id'])) {
            $this->model->update($data);
        } else {
            $this->model->create($data);
        }
        header("Location: /clientes");
    }

    public function excluir($id)
    {
        $this->model->delete($id);
        header("Location: /clientes");
    }
}