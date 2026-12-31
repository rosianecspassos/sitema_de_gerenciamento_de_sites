<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Idioma;
use app\models\Perfil;

class IdiomasController
{
    public function index(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $idiomas = $perfil !== null ? $perfil->getIdiomas() : Idioma::listarTodos();

        require __DIR__ . '/../../views/templates/home.php';
    }

    public function admin(): void
    {
        $this->exigirAutenticacao();

        $idiomas = Idioma::listarTodos();

        require __DIR__ . '/../../views/acesso/idiomas.php';
    }

    public function sobre(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $idiomas = $perfil !== null ? $perfil->getIdiomas() : Idioma::listarTodos();

        require __DIR__ . '/../../views/templates/sobre.php';
    }

    public function create(): void
    {
        $this->exigirAutenticacao();

        $id = isset($_GET['id']) && $_GET['id'] !== '' ? (int) $_GET['id'] : null;
        $idioma = ($id !== null && method_exists(Idioma::class, 'buscarPorId'))
            ? Idioma::buscarPorId($id)
            : null;

        $id = $idioma?->getId() ?? '';
        $nome_idioma = $idioma?->getNomeIdioma() ?? '';
        $nivel_idioma = $idioma?->getNivelIdioma() ?? '';

        require __DIR__ . '/../../views/create/idioma.php';
    }

    public function store(): void
    {
        $this->exigirAutenticacao();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/sgs/index.php?resource=idiomas&action=admin');
            exit;
        }

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
        $nome_idioma = trim($_POST['nome_idioma'] ?? '');
        $nivel_idioma = (int) ($_POST['nivel_idioma'] ?? 0);

        $perfil = Perfil::buscarPrincipal();
        $perfilId = $perfil?->getId();

        $idioma = new Idioma(
            $nome_idioma,
            $nivel_idioma,
            $perfilId,
            $id
        );

        if (method_exists($idioma, 'salvar')) {
            $idioma->salvar();
        } elseif (method_exists($idioma, 'atualizar')) {
            $idioma->atualizar();
        }

        header('Location: /htdocs/sgs/index.php?resource=idiomas&action=admin');
        exit;
    }

    public function delete(): void
    {
        $this->exigirAutenticacao();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/sgs/index.php?resource=idiomas&action=admin');
            exit;
        }

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0 && method_exists(Idioma::class, 'excluir')) {
            Idioma::excluir($id);
        }

        header('Location: /htdocs/sgs/index.php?resource=idiomas&action=admin');
        exit;
    }

    private function exigirAutenticacao(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['usuario_id'])) {
            header('Location: /htdocs/sgs/index.php?resource=login');
            exit;
        }
    }
}