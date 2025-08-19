<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Usuario;

class UsuariosController extends Controller
{
    private $usuarioModel;

    public function __construct()
    {
        parent::__construct();
        $this->usuarioModel = new Usuario($this->db);
    }

 
    
}