<?php

declare(strict_types=1);

namespace app\controllers;

use app\config\Conexao;
use PDO;

class LoginController
{
    public function index(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $erro = $_SESSION['login_erro'] ?? '';
        $emailAntigo = $_SESSION['login_email'] ?? '';
        unset($_SESSION['login_erro'], $_SESSION['login_email']);

        require __DIR__ . '/../../views/acesso/login.php';
    }

    public function auth(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/site_pessoal/index.php?resource=login');
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $senha = (string) ($_POST['senha'] ?? '');

        if ($email === '' || $senha === '') {
            $_SESSION['login_erro'] = 'Preencha e-mail e senha.';
            $_SESSION['login_email'] = $email;
            header('Location: /htdocs/site_pessoal/index.php?resource=login');
            exit;
        }

        $pdo = Conexao::getInstancia();
        $stmt = $pdo->prepare(
            'SELECT id, nome_usuario, email, senha_hash FROM usuarios WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario || !password_verify($senha, (string) ($usuario['senha_hash'] ?? ''))) {
            $_SESSION['login_erro'] = 'E-mail ou senha inválidos.';
            $_SESSION['login_email'] = $email;
            header('Location: /htdocs/site_pessoal/index.php?resource=login');
            exit;
        }

        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (int) $usuario['id'];
        $_SESSION['usuario_nome'] = (string) $usuario['nome_usuario'];
        $_SESSION['usuario_email'] = (string) $usuario['email'];

        header('Location: /htdocs/site_pessoal/index.php?resource=dashboard');
        exit;
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];
        session_destroy();

        header('Location: /htdocs/site_pessoal/index.php?resource=login');
        exit;
    }
}