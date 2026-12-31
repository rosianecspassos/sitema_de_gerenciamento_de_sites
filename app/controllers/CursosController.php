<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Competencia;
use app\models\Curso;
use app\models\Experiencia;
use app\models\Formacao;
use app\models\Perfil;

class CursosController
{
    public function index(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $cursos = Curso::listarTodos();
        $competencias = Competencia::listarTodos();
        $formacoes = Formacao::listarTodos();
        $experiencias = Experiencia::listarTodos();

        require __DIR__ . '/../../views/templates/sobre.php';
    }

    public function admin(): void
    {
        $this->exigirAutenticacao();

        $cursos = Curso::listarTodos();

        require __DIR__ . '/../../views/acesso/cursos.php';
    }

    public function create(): void
    {
        $this->exigirAutenticacao();

        $id = isset($_GET['id']) && $_GET['id'] !== '' ? (int) $_GET['id'] : null;
        $curso = ($id !== null && method_exists(Curso::class, 'buscarPorId'))
            ? Curso::buscarPorId($id)
            : null;

        $id = $curso?->getId() ?? '';
        $nome_curso = $curso?->getNomeCurso() ?? '';
        $nome_instituicao = $curso?->getNomeInstituicao() ?? '';
        $descricao_curso = $curso?->getDescricaoCurso() ?? '';
        $icone = $curso?->getIcone() ?? '';
        $certificacao = $curso?->getCertificacao() ?? '';

        require __DIR__ . '/../../views/create/curso.php';
    }

    public function store(): void
    {
        $this->exigirAutenticacao();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/sgs/index.php?resource=cursos&action=admin');
            exit;
        }

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
        $nome_curso = trim($_POST['nome_curso'] ?? '');
        $nome_instituicao = trim($_POST['nome_instituicao'] ?? '');
        $descricao_curso = trim($_POST['descricao_curso'] ?? '');
        $icone = trim($_POST['icone'] ?? '');
        $certificacao = trim($_POST['certificacao'] ?? '');

        if ($nome_curso === '' || $nome_instituicao === '') {
            $redirect = '/htdocs/sgs/index.php?resource=cursos&action=create';
            if ($id !== null) {
                $redirect .= '&id=' . $id;
            }
            header('Location: ' . $redirect);
            exit;
        }

        $curso = new Curso(
            nome_curso: $nome_curso,
            nome_instituicao: $nome_instituicao,
            descricao_curso: $descricao_curso,
            icone: $icone,
            certificacao: $certificacao,
            id: $id
        );

        if (method_exists($curso, 'salvar')) {
            $curso->salvar();
        } elseif (method_exists($curso, 'atualizar')) {
            $curso->atualizar();
        }

        header('Location: /htdocs/sgs/index.php?resource=cursos&action=admin');
        exit;
    }

    public function delete(): void
    {
        $this->exigirAutenticacao();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/sgs/index.php?resource=cursos&action=admin');
            exit;
        }

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0 && method_exists(Curso::class, 'excluir')) {
            Curso::excluir($id);
        }

        header('Location: /htdocs/sgs/index.php?resource=cursos&action=admin');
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