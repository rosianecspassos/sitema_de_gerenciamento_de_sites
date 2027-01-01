<?php

declare(strict_types=1);

define('BASE_PATH', __DIR__);

require_once BASE_PATH . '/app/config/Conexao.php';
require_once BASE_PATH . '/app/models/Perfil.php';
require_once BASE_PATH . '/app/models/Competencia.php';
require_once BASE_PATH . '/app/models/Curso.php';
require_once BASE_PATH . '/app/models/Formacao.php';
require_once BASE_PATH . '/app/models/Experiencia.php';
require_once BASE_PATH . '/app/models/Idioma.php';
require_once BASE_PATH . '/app/models/RedeSocial.php';
require_once BASE_PATH . '/app/models/Projeto.php';
require_once BASE_PATH . '/app/models/Usuario.php';

require_once BASE_PATH . '/app/controllers/PerfilController.php';
require_once BASE_PATH . '/app/controllers/CompetenciasController.php';
require_once BASE_PATH . '/app/controllers/CursosController.php';
require_once BASE_PATH . '/app/controllers/ExperienciasController.php';
require_once BASE_PATH . '/app/controllers/FormacoesController.php';
require_once BASE_PATH . '/app/controllers/IdiomasController.php';
require_once BASE_PATH . '/app/controllers/RedesSociaisController.php';
require_once BASE_PATH . '/app/controllers/ProjetosController.php';
require_once BASE_PATH . '/app/controllers/UsuariosController.php';
require_once BASE_PATH . '/app/controllers/LoginController.php';
require_once BASE_PATH . '/app/controllers/ExportController.php';

use app\controllers\CompetenciasController;
use app\controllers\CursosController;
use app\controllers\ExperienciasController;
use app\controllers\ExportController;
use app\controllers\FormacoesController;
use app\controllers\IdiomasController;
use app\controllers\LoginController;
use app\controllers\PerfilController;
use app\controllers\ProjetosController;
use app\controllers\RedesSociaisController;
use app\controllers\UsuariosController;
use app\models\Competencia;
use app\models\Curso;
use app\models\Experiencia;
use app\models\Formacao;
use app\models\Idioma;

$recurso = $_GET['resource'] ?? $_GET['recurso'] ?? 'perfil';
$acao = $_GET['action'] ?? 'index';

if ($acao === 'sobre') {
    $recurso = 'sobre';
}

switch ($recurso) {
    case 'sobre':
        $experiencias = Experiencia::listarTodos();
        $formacoes = Formacao::listarTodos();
        $idiomas = Idioma::listarTodos();
        $cursos = Curso::listarTodos();
        $competencias = Competencia::listarTodos();

        $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
        $baseUrl = ($scriptDir === '' || $scriptDir === '.') ? '' : $scriptDir;
        $cssVersion = (string) @filemtime(BASE_PATH . '/public/css/style.css');
        $sobreCssVersion = (string) @filemtime(BASE_PATH . '/public/css/sobre.css');

        $candidatosConteudoSobre = [
            BASE_PATH . '/views/sobre/store.php',
            BASE_PATH . '/sobre/store.php',
            BASE_PATH . '/paginas/sobre/store.php',
        ];

        $conteudoSobre = null;
        foreach ($candidatosConteudoSobre as $caminho) {
            if (is_file($caminho)) {
                $conteudoSobre = $caminho;
                break;
            }
        }
        ?>
        <!DOCTYPE html>
        <html lang="pt-BR">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Sobre mim | Rosiane</title>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
            <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/public/css/style.css?v=<?= urlencode($cssVersion) ?>">
            <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/public/css/sobre.css?v=<?= urlencode($sobreCssVersion) ?>">
        </head>

        <body>
        <?php
        $candidatosHeader = [
            BASE_PATH . '/views/layouts/header.php',
            BASE_PATH . '/layouts/header.php',
        ];
        foreach ($candidatosHeader as $headerPath) {
            if (is_file($headerPath)) {
                include $headerPath;
                break;
            }
        }

        if ($conteudoSobre !== null) {
            include $conteudoSobre;
        } else {
            echo '<main class="main-content sobre-page"><p class="empty-msg">Arquivo da view Sobre (store.php) não encontrado.</p></main>';
        }

        $candidatosFooter = [
            BASE_PATH . '/views/layouts/footer.php',
            BASE_PATH . '/layouts/footer.php',
        ];
        foreach ($candidatosFooter as $footerPath) {
            if (is_file($footerPath)) {
                include $footerPath;
                break;
            }
        }
        ?>
        </body>

        </html>
        <?php
        break;

    case 'cursos':
        $controller = new CursosController();
        match ($acao) {
            'admin' => $controller->admin(),
            'create' => $controller->create(),
            'store' => $controller->store(),
            'delete' => $controller->delete(),
            'index' => $controller->admin(),
            default => $controller->admin(),
        };
        break;

    case 'competencias':
        $controller = new CompetenciasController();
        match ($acao) {
            'admin' => $controller->admin(),
            'create' => $controller->create(),
            'store' => $controller->store(),
            'delete' => $controller->delete(),
            'index' => $controller->admin(),
            default => $controller->admin(),
        };
        break;

    case 'experiencias':
        $controller = new ExperienciasController();
        match ($acao) {
            'admin' => $controller->admin(),
            'sobre' => $controller->sobre(),
            'create' => $controller->create(),
            'store' => $controller->store(),
            'delete' => $controller->delete(),
            'index' => $controller->index(),
            default => $controller->index(),
        };
        break;

    case 'formacoes':
        $controller = new FormacoesController();
        match ($acao) {
            'admin' => $controller->admin(),
            'sobre' => $controller->sobre(),
            'create' => $controller->create(),
            'store' => $controller->store(),
            'delete' => $controller->delete(),
            'index' => $controller->index(),
            default => $controller->index(),
        };
        break;

    case 'idiomas':
        $controller = new IdiomasController();
        match ($acao) {
            'admin' => $controller->admin(),
            'sobre' => $controller->sobre(),
            'create' => $controller->create(),
            'store' => $controller->store(),
            'delete' => $controller->delete(),
            'index' => $controller->index(),
            default => $controller->index(),
        };
        break;

    case 'redes_sociais':
    case 'redessociais':
        $controller = new RedesSociaisController();
        match ($acao) {
            'admin' => $controller->admin(),
            'create' => $controller->create(),
            'store' => $controller->store(),
            'delete' => $controller->delete(),
            'index' => $controller->admin(),
            default => $controller->admin(),
        };
        break;

    case 'projetos':
        $controller = new ProjetosController();
        match ($acao) {
            'admin' => $controller->admin(),
            'create' => $controller->create(),
            'store' => $controller->store(),
            'delete' => $controller->delete(),
            'index' => $controller->index(),
            default => $controller->index(),
        };
        break;

    case 'usuarios':
        $controller = new UsuariosController();
        match ($acao) {
            'index' => $controller->index(),
            'create' => $controller->create(),
            'store' => $controller->store(),
            'delete' => $controller->delete(),
            default => $controller->index(),
        };
        break;

    case 'login':
        $controller = new LoginController();
        match ($acao) {
            'auth' => $controller->auth(),
            'logout' => $controller->logout(),
            default => $controller->index(),
        };
        break;

    case 'dashboard':
        require BASE_PATH . '/views/acesso/dashboard.php';
        break;

    case 'exportar':
        $controller = new ExportController();
        $controller->exportar();
        break;

    case 'perfil':
    default:
        $controller = new PerfilController();
        match ($acao) {
            'create' => $controller->create(),
            'store' => $controller->store(),
            'delete' => $controller->delete(),
            'index' => $controller->index(),
            default => $controller->index(),
        };
        break;
}