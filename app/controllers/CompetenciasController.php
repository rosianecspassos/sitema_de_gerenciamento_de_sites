<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Competencia;
use app\models\Perfil;

class CompetenciasController
{
    public function admin(): void
    {
        $this->exigirAutenticacao();

        $competencias = Competencia::listarTodos();

        require __DIR__ . '/../../views/acesso/competencias.php';
    }

    public function create(): void
    {
        $this->exigirAutenticacao();

        $id = isset($_GET['id']) && $_GET['id'] !== '' ? (int) $_GET['id'] : null;
        $competencia = ($id !== null && method_exists(Competencia::class, 'buscarPorId'))
            ? Competencia::buscarPorId($id)
            : null;

        $perfil = Perfil::buscarPrincipal();
        $perfil_id = $perfil?->getId();

        $id = $competencia?->getId() ?? '';
        $titulo_competencia = $competencia?->getTituloCompetencia() ?? '';

        require __DIR__ . '/../../views/create/competencia.php';
    }

    public function store(): void
    {
        $this->exigirAutenticacao();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/sgs/index.php?resource=competencias&action=admin');
            exit;
        }

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
        $titulo_competencia = trim($_POST['titulo_competencia'] ?? '');

        if ($titulo_competencia === '') {
            $redirect = '/htdocs/sgs/index.php?resource=competencias&action=create';
            if ($id !== null) {
                $redirect .= '&id=' . $id;
            }
            header('Location: ' . $redirect);
            exit;
        }

        $perfilExistente = Perfil::buscarPrincipal();
        $perfil_id = $perfilExistente?->getId();

        $competencia = new Competencia(
            titulo_competencia: $titulo_competencia,
            perfil_id: $perfil_id,
            id: $id
        );

        if (method_exists($competencia, 'salvar')) {
            $competencia->salvar();
        } elseif (method_exists($competencia, 'atualizar')) {
            $competencia->atualizar();
        }

        header('Location: /htdocs/sgs/index.php?resource=competencias&action=admin');
        exit;
    }

    public function delete(): void
    {
        $this->exigirAutenticacao();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/sgs/index.php?resource=competencias&action=admin');
            exit;
        }

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0 && method_exists(Competencia::class, 'excluir')) {
            Competencia::excluir($id);
        }

        header('Location: /htdocs/sgs/index.php?resource=competencias&action=admin');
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