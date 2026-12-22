<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Usuario;

class UsuariosController
{
    public function index(): void
    {
        $usuarios = Usuario::listarTodos();

        require __DIR__ . '/../../views/acesso/usuarios.php';
    }

    public function create(): void
    {
        $id = isset($_GET['id']) && $_GET['id'] !== '' ? (int) $_GET['id'] : null;
        $usuario = null;

        if ($id !== null) {
            $usuario = Usuario::buscarPorId($id);
        }

        $id = $usuario?->getId() ?? '';
        $nome_usuario = $usuario?->getNomeUsuario() ?? '';
        $email = $usuario?->getEmailUser() ?? '';
        $senha_hash = '';

        require __DIR__ . '/../../views/create/usuario.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/site_pessoal/index.php?resource=usuarios');
            exit;
        }

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
        $nome_usuario = trim($_POST['nome_usuario'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senhaDigitada = (string) ($_POST['senha_hash'] ?? '');

        if ($nome_usuario === '' || $email === '' || ($id === null && $senhaDigitada === '')) {
            $redirect = '/htdocs/site_pessoal/index.php?resource=usuarios&action=create';
            if ($id !== null) {
                $redirect .= '&id=' . $id;
            }
            header('Location: ' . $redirect);
            exit;
        }

        $senhaHash = '';
        if ($senhaDigitada !== '') {
            $info = password_get_info($senhaDigitada);
            $senhaHash = ($info['algo'] !== null)
                ? $senhaDigitada
                : password_hash($senhaDigitada, PASSWORD_DEFAULT);
        }

        $usuario = new Usuario(
            id: $id,
            nome_usuario: $nome_usuario,
            email: $email,
            senha_hash: $senhaHash
        );

        $usuario->salvar();

        header('Location: /htdocs/site_pessoal/index.php?resource=usuarios');
        exit;
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/site_pessoal/index.php?resource=usuarios');
            exit;
        }

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;

        if ($id > 0) {
            Usuario::excluirPorId($id);
        }

        header('Location: /htdocs/site_pessoal/index.php?resource=usuarios');
        exit;
    }
}