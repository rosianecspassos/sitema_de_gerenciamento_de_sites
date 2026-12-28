<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Formacao;
use app\models\Perfil;

class FormacoesController
{
    public function index(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $formacoes = $perfil !== null ? $perfil->getFormacoes() : Formacao::listarTodos();

        require __DIR__ . '/../../views/templates/home.php';
    }

        public function admin(): void
    {
        $this->exigirAutenticacao();

        $formacoes = Formacao::listarTodos();

        require __DIR__ . '/../../views/acesso/formacoes.php';
    }

    public function sobre(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $formacoes = $perfil !== null ? $perfil->getFormacoes() : Formacao::listarTodos();

        require __DIR__ . '/../../views/templates/sobre.php';
    }

    public function create(): void
    {
        $this->exigirAutenticacao();

        $id = isset($_GET['id']) && $_GET['id'] !== '' ? (int) $_GET['id'] : null;
        $formacao = null;

        if ($id !== null && method_exists(Formacao::class, 'buscarPorId')) {
            $formacao = Formacao::buscarPorId($id);
        }

        $id             = $formacao?->getId() ?? '';
        $nome_curso     = $formacao?->getNomeCurso() ?? '';
        $instituicao    = $formacao?->getInstituicao() ?? '';
        $nivel          = $formacao?->getNivel() ?? '';
        $especializacao = $formacao?->getEspecializacao() ?? '';

        require __DIR__ . '/../../views/create/formacao.php';
    }

    public function store(): void
    {

        $this->exigirAutenticacao();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/sgs/index.php?resource=formacoes');
            exit;
        }

        $id             = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
        $nome_curso     = trim($_POST['nome_curso'] ?? '');
        $instituicao    = trim($_POST['instituicao'] ?? '');
        $nivel          = trim($_POST['nivel'] ?? '');
        $especializacao = trim($_POST['especializacao'] ?? '');

        if ($nome_curso === '' || $instituicao === '') {
            header('Location: /htdocs/sgs/index.php?resource=formacoes&action=create');
            exit;
        }

        $perfil = Perfil::buscarPrincipal();
        $perfilId = $perfil?->getId();

        $formacao = new Formacao(
            $nome_curso,
            $instituicao,
            $nivel,
            $especializacao,
            $perfilId,
            $id
        );

        if (method_exists($formacao, 'salvar')) {
            $formacao->salvar();
        } elseif (method_exists($formacao, 'atualizar')) {
            $formacao->atualizar();
        }

        header('Location: /htdocs/sgs/index.php?resource=perfil');
        exit;
    }

     public function delete(): void
    {
        $this->exigirAutenticacao();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/sgs/index.php?resource=formacoes&action=admin');
            exit;
        }

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0 && method_exists(Formacao::class, 'excluir')) {
            Formacao::excluir($id);
        }

        header('Location: /htdocs/sgs/index.php?resource=formacoes&action=admin');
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
