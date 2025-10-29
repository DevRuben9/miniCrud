<?php
namespace Controllers;

use Models\Usuario;

class UsuarioController {
    private $usuario;

    public function __construct() {
        $this->usuario = new Usuario();
    }

    public function index() {
        $usuarios = $this->usuario->getAll();
        require 'Views/usuarios/index.php';
    }

    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->usuario->create($_POST);
            header('Location: index.php');
            exit;
        }
        require 'Views/usuarios/crear.php';
    }

    public function editar() {
        $id = $_GET['id'] ?? null;

        if (!$id) { header('Location: index.php'); exit; }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->usuario->update($id, $_POST);
            header('Location: index.php');
            exit;
        }
        $usuarioEditar = $this->usuario->getById($id);
        require 'Views/usuarios/editar.php';
    }

    public function eliminar() {
        $id = $_GET['id'] ?? null;
        if ($id) $this->usuario->delete($id);
        header('Location: index.php');
    }
}
