<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Experiencia;
use app\models\Perfil;

class ExperienciasController
{
    public function index(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $experiencias = $perfil !== null ? $perfil->getExperiencias() : Experiencia::listarTodos();

        require __DIR__ . '/../../views/templates/home.php';
    }

    public function admin(): void
    {
        $this->exigirAutenticacao();

        $experiencias = Experiencia::listarTodos();

        require __DIR__ . '/../../views/acesso/experiencias.php';
    }

    public function sobre(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $experiencias = $perfil !== null ? $perfil->getExperiencias() : Experiencia::listarTodos();

        require __DIR__ . '/../../views/templates/sobre.php';
    }

    public function create(): void
    {
        $this->exigirAutenticacao();

        $id = isset($_GET['id']) && $_GET['id'] !== '' ? (int) $_GET['id'] : null;
        $experiencia = ($id !== null && method_exists(Experiencia::class, 'buscarPorId'))
            ? Experiencia::buscarPorId($id)
            : null;

        $id              = $experiencia?->getId() ?? '';
        $cargo           = $experiencia?->getCargo() ?? '';
        $empresa         = $experiencia?->getEmpresa() ?? '';
        $periodo         = $experiencia?->getPeriodo() ?? '';
        $descricao_cargo = $experiencia?->getDescricao() ?? '';

        require __DIR__ . '/../../views/create/experiencia.php';
    }

    public function store(): void
    {
        $this->exigirAutenticacao();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/sgs/index.php?resource=experiencias&action=admin');
            exit;
        }

        $id              = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
        $cargo           = trim($_POST['cargo'] ?? '');
        $empresa         = trim($_POST['empresa'] ?? '');
        $periodo         = trim($_POST['periodo'] ?? '');
        $descricao_cargo = trim($_POST['descricao_cargo'] ?? '');

        $perfil = Perfil::buscarPrincipal();
        $perfilId = $perfil?->getId();

        $experiencia = new Experiencia(
            $cargo,
            $empresa,
            $periodo,
            $descricao_cargo,
            $perfilId,
            $id
        );

        $experiencia->salvar();

        header('Location: /htdocs/sgs/index.php?resource=experiencias&action=admin');
        exit;
    }

    public function delete(): void
    {
        $this->exigirAutenticacao();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/sgs/index.php?resource=experiencias&action=admin');
            exit;
        }

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0 && method_exists(Experiencia::class, 'excluir')) {
            Experiencia::excluir($id);
        }

        header('Location: /htdocs/sgs/index.php?resource=experiencias&action=admin');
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
