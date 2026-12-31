<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Perfil;
use app\models\RedeSocial;

class RedesSociaisController
{
    public function admin(): void
    {
        $this->exigirAutenticacao();

        $redesSociais = RedeSocial::listarTodos();

        require __DIR__ . '/../../views/acesso/redes_sociais.php';
    }

    public function create(): void
    {
        $this->exigirAutenticacao();

        $id = isset($_GET['id']) && $_GET['id'] !== '' ? (int) $_GET['id'] : null;
        $redesocial = ($id !== null && method_exists(RedeSocial::class, 'buscarPorId'))
            ? RedeSocial::buscarPorId($id)
            : null;

        $perfil = Perfil::buscarPrincipal();
        $perfil_id = $perfil?->getId();

        $id = $redesocial?->getId() ?? '';
        $nome_socialmidia = $redesocial?->getNomeRedeSocial() ?? '';
        $link_pagina = $redesocial?->getUrl() ?? '';
        $icone = $redesocial?->getIconeRedeSocial() ?? '';

        require __DIR__ . '/../../views/create/redesocial.php';
    }

    public function store(): void
    {
        $this->exigirAutenticacao();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/sgs/index.php?resource=redes_sociais&action=admin');
            exit;
        }

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
        $nome_socialmidia = trim($_POST['nome_socialmidia'] ?? '');
        $link_pagina = trim($_POST['link_pagina'] ?? '');
        $icone = trim($_POST['icone'] ?? '');

        if ($nome_socialmidia === '' || $link_pagina === '') {
            $redirect = '/htdocs/sgs/index.php?resource=redes_sociais&action=create';
            if ($id !== null) {
                $redirect .= '&id=' . $id;
            }
            header('Location: ' . $redirect);
            exit;
        }

        if (!preg_match('#^https?://#i', $link_pagina)) {
            $link_pagina = 'https://' . ltrim($link_pagina, '/');
        }

        if ($icone === '') {
            $icone = 'fa-brands fa-facebook-f';
        }

        $perfil = Perfil::buscarPrincipal();
        $perfil_id = $perfil?->getId();

        $rede_social = new RedeSocial(
            nome_socialmidia: $nome_socialmidia,
            link_pagina: $link_pagina,
            icone: $icone,
            perfil_id: $perfil_id,
            id: $id
        );

        if (method_exists($rede_social, 'salvar')) {
            $rede_social->salvar();
        } elseif (method_exists($rede_social, 'atualizar')) {
            $rede_social->atualizar();
        }

        header('Location: /htdocs/sgs/index.php?resource=redes_sociais&action=admin');
        exit;
    }

    public function delete(): void
    {
        $this->exigirAutenticacao();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/sgs/index.php?resource=redes_sociais&action=admin');
            exit;
        }

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0 && method_exists(RedeSocial::class, 'excluir')) {
            RedeSocial::excluir($id);
        }

        header('Location: /htdocs/sgs/index.php?resource=redes_sociais&action=admin');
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