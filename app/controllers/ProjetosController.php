<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Perfil;
use app\models\Projeto;

class ProjetosController
{
    public function index(): void
    {
        $projetos = Projeto::listarTodos();

        require __DIR__ . '/../../views/templates/projetos.php';
    }

    public function admin(): void
    {
        $this->exigirAutenticacao();

        $projetos = Projeto::listarTodos();

        require __DIR__ . '/../../views/acesso/projetos.php';
    }

    public function create(): void
    {
        $this->exigirAutenticacao();

        $id = isset($_GET['id']) && $_GET['id'] !== '' ? (int) $_GET['id'] : null;
        $projeto = null;

        if ($id !== null && method_exists(Projeto::class, 'buscarPorId')) {
            $projeto = Projeto::buscarPorId($id);
        }

        $id = $projeto?->getId() ?? '';
        $nome_projeto = $projeto?->getNomeProjeto() ?? '';
        $imagem = $projeto?->getImagem() ?? '';
        $urlGitHub = $projeto?->getUrlGitHub() ?? '';
        $urlProjeto = $projeto?->getUrlProjeto() ?? '';
        $descricao_projeto = $projeto?->getDescricaoProjeto() ?? '';

        require __DIR__ . '/../../views/create/projeto.php';
    }

    public function store(): void
    {
        $this->exigirAutenticacao();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/sgs/index.php?resource=projetos&action=admin');
            exit;
        }

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
        $nome_projeto = trim($_POST['nome_projeto'] ?? '');
        $url_github = trim($_POST['urlGitHub'] ?? $_POST['url_github'] ?? '');
        $url_projeto = trim($_POST['urlProjeto'] ?? $_POST['url_projeto'] ?? '');
        $descricao_projeto = trim($_POST['descricao_projeto'] ?? '');

        $projetoExistente = ($id !== null && method_exists(Projeto::class, 'buscarPorId'))
            ? Projeto::buscarPorId($id)
            : null;

        $caminhoImagem = $projetoExistente?->getImagem() ?? '';

        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
            $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

            if (in_array($extensao, $permitidas, true)) {
                $diretorioDestino = __DIR__ . '/../../public/img/projetos';
                if (!is_dir($diretorioDestino)) {
                    mkdir($diretorioDestino, 0755, true);
                }

                $nomeArquivo = 'projeto_' . uniqid('', true) . '.' . $extensao;
                $destinoFisico = $diretorioDestino . '/' . $nomeArquivo;

                if (move_uploaded_file($_FILES['imagem']['tmp_name'], $destinoFisico)) {
                    $caminhoImagem = '/htdocs/sgs/public/img/projetos/' . $nomeArquivo;
                }
            }
        }

        $perfilExistente = Perfil::buscarPrincipal();
        $perfil_id = $perfilExistente?->getId();

        $projeto = new Projeto(
            nome_projeto: $nome_projeto,
            imagem: $caminhoImagem,
            url_github: $url_github,
            url_projeto: $url_projeto,
            descricao_projeto: $descricao_projeto,
            perfil_id: $perfil_id,
            id: $id
        );

        if (method_exists($projeto, 'salvar')) {
            $projeto->salvar();
        } else {
            $projeto->atualizar();
        }

        header('Location: /htdocs/sgs/index.php?resource=projetos&action=admin');
        exit;
    }

    public function delete(): void
    {
        $this->exigirAutenticacao();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/sgs/index.php?resource=projetos&action=admin');
            exit;
        }

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0) {
            $projeto = method_exists(Projeto::class, 'buscarPorId') ? Projeto::buscarPorId($id) : null;
            $imagem = $projeto?->getImagem() ?? '';

            Projeto::excluir($id);

            if ($imagem !== '' && str_starts_with($imagem, '/htdocs/sgs/public/img/projetos/')) {
                $arquivoFisico = __DIR__ . '/../../' . ltrim(str_replace('/htdocs/sgs/', '', $imagem), '/');
                if (is_file($arquivoFisico)) {
                    @unlink($arquivoFisico);
                }
            }
        }

        header('Location: /htdocs/sgs/index.php?resource=projetos&action=admin');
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