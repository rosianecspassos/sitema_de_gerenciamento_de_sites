<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Perfil;
use app\models\RedeSocial;

class RedesSociaisController
{
    public function create(): void
    {
        $id = isset($_GET['id']) && $_GET['id'] !== '' ? (int) $_GET['id'] : null;
        $redesocial = null;

        if ($id !== null && method_exists(RedeSocial::class, 'buscarPorId')) {
            $redesocial = RedeSocial::buscarPorId($id);
        }

        $perfil = Perfil::buscarPrincipal();
        $perfil_id = $perfil?->getId();

        $id = $redesocial?->getId() ?? '';
        $nome_socialmidia = $redesocial?->getNomeRedeSocial() ?? '';
        $link_pagina  = $redesocial?->getUrl() ?? '';
        $icone = $redesocial?->getIconeRedeSocial() ?? '';

        require __DIR__ . '/../../views/create/redesocial.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/site_pessoal/index.php?resource=perfil');
            exit;
        }

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
        $nome_socialmidia = trim($_POST['nome_socialmidia'] ?? $_POST['nome_socialmidia'] ?? '');
        $link_pagina = trim($_POST['link_pagina'] ?? '');
        $icone = trim($_POST['icone'] ?? '');

        if ($nome_socialmidia === '' || $link_pagina === '') {
            $redirect = '/htdocs/site_pessoal/index.php?resource=redes_sociais&action=create';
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

        header('Location: /htdocs/site_pessoal/index.php?resource=perfil');
        exit;
    }
}