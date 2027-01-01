<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Competencia;
use app\models\Curso;
use app\models\Experiencia;
use app\models\Formacao;
use app\models\Idioma;
use app\models\Perfil;
use app\models\Projeto;
use app\models\RedeSocial;

class ExportController
{
    private string $distDir;

    public function __construct()
    {
        $this->distDir = BASE_PATH . '/dist';
    }

    public function exportar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (function_exists('exigirAutenticacao')) {
            exigirAutenticacao();
        }

        if (is_dir($this->distDir)) {
            $this->removerDiretorio($this->distDir);
        }
        mkdir($this->distDir . '/public', 0775, true);

        // Copia CSS e diretórios de imagens existentes em public/
        foreach (['css', 'img', 'imagens'] as $subpasta) {
            $origem = BASE_PATH . '/public/' . $subpasta;
            if (is_dir($origem)) {
                $destino = $this->distDir . '/public/' . $subpasta;
                mkdir($destino, 0775, true);
                $this->copiarDiretorio($origem, $destino, $subpasta !== 'css');
            }
        }

        // 1. HOME -> dist/index.html
        $htmlHome = $this->renderizarPagina(
            titulo: 'Home | Rosiane',
            cssExtra: [],
            viewConteudo: BASE_PATH . '/views/home/store.php',
            dados: $this->dadosHome()
        );
        file_put_contents($this->distDir . '/index.html', $this->ajustarCaminhos($htmlHome));

        // 2. SOBRE -> dist/sobre.html
        $htmlSobre = $this->renderizarPagina(
            titulo: 'Sobre mim | Rosiane',
            cssExtra: ['public/css/sobre.css'],
            viewConteudo: BASE_PATH . '/views/sobre/store.php',
            dados: $this->dadosSobre()
        );
        file_put_contents($this->distDir . '/sobre.html', $this->ajustarCaminhos($htmlSobre));

        // 3. PROJETOS -> dist/projetos.html
        $htmlProjetos = $this->renderizarPagina(
            titulo: 'Projetos | Rosiane',
            cssExtra: ['public/css/projetos.css'],
            viewConteudo: BASE_PATH . '/views/projetos/store.php',
            dados: $this->dadosProjetos()
        );
        file_put_contents($this->distDir . '/projetos.html', $this->ajustarCaminhos($htmlProjetos));

        $_SESSION['flash_sucesso'] = 'Site exportado para dist/ (index.html, sobre.html e projetos.html) com CSS, img e imagens.';
        header('Location: /htdocs/sgs/index.php?resource=dashboard');
        exit;
    }

    private function dadosHome(): array
    {
        $perfis = method_exists(Perfil::class, 'listarTodos') ? Perfil::listarTodos() : [];
        $perfil = $perfis[0] ?? null;

        return [
            'perfil' => $perfil,
            'nome' => $perfil && method_exists($perfil, 'getNome') ? (string) $perfil->getNome() : '',
            'titulo' => $perfil && method_exists($perfil, 'getTitulo') ? (string) $perfil->getTitulo() : '',
            'resumo' => $perfil && method_exists($perfil, 'getResumo') ? (string) $perfil->getResumo() : '',
            'fotoPerfil' => $perfil && method_exists($perfil, 'getFotoPerfil') ? (string) $perfil->getFotoPerfil() : '',
            'email' => $perfil && method_exists($perfil, 'getEmailContato') ? (string) $perfil->getEmailContato() : '',
            'telefone' => $perfil && method_exists($perfil, 'getTelefone') ? (string) $perfil->getTelefone() : '',
            'experiencias' => Experiencia::listarTodos(),
            'formacoes' => Formacao::listarTodos(),
            'idiomas' => Idioma::listarTodos(),
            'competencias' => Competencia::listarTodos(),
            'redesSociais' => RedeSocial::listarTodos(),
        ];
    }

    private function dadosSobre(): array
    {
        return [
            'experiencias' => Experiencia::listarTodos(),
            'formacoes' => Formacao::listarTodos(),
            'idiomas' => Idioma::listarTodos(),
            'cursos' => Curso::listarTodos(),
            'competencias' => Competencia::listarTodos(),
        ];
    }

    private function dadosProjetos(): array
    {
        return [
            'projetos' => Projeto::listarTodos(),
        ];
    }

    private function renderizarPagina(string $titulo, array $cssExtra, string $viewConteudo, array $dados): string
    {
        extract($dados, EXTR_SKIP);

        $headerPath = BASE_PATH . '/views/layouts/header.php';
        $footerPath = BASE_PATH . '/views/layouts/footer.php';

        ob_start();
        ?>
        <!DOCTYPE html>
        <html lang="pt-BR">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></title>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
            <link rel="stylesheet" href="public/css/style.css">
            <?php foreach ($cssExtra as $css): ?>
                <link rel="stylesheet" href="<?= htmlspecialchars($css, ENT_QUOTES, 'UTF-8') ?>">
            <?php endforeach; ?>
        </head>
        <body>
            <?php
            if (is_file($headerPath)) {
                include $headerPath;
            }

            if (is_file($viewConteudo)) {
                include $viewConteudo;
            } else {
                echo '<main class="main-content"><p>View não encontrada.</p></main>';
            }

            if (is_file($footerPath)) {
                include $footerPath;
            }
            ?>
        </body>
        </html>
        <?php
        return (string) ob_get_clean();
    }

    private function ajustarCaminhos(string $html): string
    {
        // Normaliza caminhos de assets locais
        $html = str_replace(
            [
                '/htdocs/sgs/public/css/',
                '/htdocs/sgs/public/img/',
                '/htdocs/sgs/public/imagens/',
                '/htdocs/sgs/public/',
            ],
            [
                'public/css/',
                'public/img/',
                'public/imagens/',
                'public/',
            ],
            $html
        );

        // Converte rotas dinâmicas para os arquivos estáticos
        $substituicoes = [
            '/htdocs/sgs/index.php?resource=projetos' => 'projetos.html',
            'index.php?resource=projetos'             => 'projetos.html',
            '/htdocs/sgs/index.php?action=sobre'      => 'sobre.html',
            'index.php?action=sobre'                  => 'sobre.html',
            '/htdocs/sgs/index.php?resource=sobre'    => 'sobre.html',
            'index.php?resource=sobre'                => 'sobre.html',
            '/htdocs/sgs/index.php?resource=perfil'   => 'index.html',
            'index.php?resource=perfil'               => 'index.html',
            '/htdocs/sgs/index.php'                   => 'index.html',
            'index.php'                               => 'index.html',
        ];

        return str_replace(array_keys($substituicoes), array_values($substituicoes), $html);
    }

    private function copiarDiretorio(string $origem, string $destino, bool $ignorarVazios = false): void
    {
        $itens = scandir($origem);
        if ($itens === false) {
            return;
        }

        foreach ($itens as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $src = $origem . '/' . $item;
            $dst = $destino . '/' . $item;

            if (is_dir($src)) {
                if (!is_dir($dst)) {
                    mkdir($dst, 0775, true);
                }
                $this->copiarDiretorio($src, $dst, $ignorarVazios);
            } elseif (is_file($src)) {
                if ($ignorarVazios && filesize($src) === 0) {
                    continue;
                }
                copy($src, $dst);
            }
        }
    }

    private function removerDiretorio(string $dir): void
    {
        $itens = scandir($dir);
        if ($itens === false) {
            return;
        }

        foreach ($itens as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $caminho = $dir . '/' . $item;
            if (is_dir($caminho)) {
                $this->removerDiretorio($caminho);
            } else {
                unlink($caminho);
            }
        }
        rmdir($dir);
    }
}