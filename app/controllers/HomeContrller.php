<?php

namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    public function index()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: /login");
            exit;
        }
        $this->view('home/index');
    }
}