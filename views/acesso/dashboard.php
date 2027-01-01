<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Painel de Gestão</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/htdocs/sgs/public/css/acesso.css">
</head>

<body>
    <main class="dashboard-page">
        <header class="dashboard-header">
            <div>
                <span class="dashboard-eyebrow">ÁREA ADMINISTRATIVA</span>
                <h1>Painel de Gestão</h1>
                <p>Acesso aos cadastros, formulários e controle do site</p>
                <span class="dashboard-line" aria-hidden="true"></span>
            </div>

            <div class="dashboard-header-actions">
                <a href="/htdocs/sgs/index.php?resource=exportar" class="btn-dash-export"
                    onclick="return confirm('Gerar/atualizar a pasta dist/ com HOME, SOBRE e PROJETOS?');">
                    <i class="fa-solid fa-file-export" aria-hidden="true"></i> Exportar site
                </a>
                <a href="/htdocs/sgs/index.php?resource=perfil" class="btn-dash-secondary">
                    <i class="fa-solid fa-eye"></i> Ver Currículo
                </a>
                <a href="/htdocs/sgs/index.php?resource=login" class="btn-dash-primary">
                    <i class="fa-solid fa-right-to-bracket"></i> Login
                </a>
            </div>
        </header>
<?php if (!empty($_SESSION['flash_sucesso'])): ?>
            <div class="dashboard-alert-success">
                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                <span><?= htmlspecialchars($_SESSION['flash_sucesso'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <?php unset($_SESSION['flash_sucesso']); ?>
        <?php endif; ?>
        <section class="dashboard-section">
            <h2 class="section-heading">Conteúdo do Currículo</h2>
            <div class="dashboard-grid">
                <a href="/htdocs/sgs/index.php?resource=perfil&action=create" class="dash-card">
                    <div class="dash-icon"><i class="fa-solid fa-id-card"></i></div>
                    <div class="dash-info">
                        <h3>Perfil</h3>
                        <p>Editar nome, título, resumo, foto e contatos</p>
                    </div>
                </a>

                <a href="/htdocs/sgs/index.php?resource=experiencias&action=create" class="dash-card">
                    <div class="dash-icon"><i class="fa-solid fa-briefcase"></i></div>
                    <div class="dash-info">
                        <h3>Experiências</h3>
                        <p>Cadastrar ou editar histórico profissional</p>
                    </div>
                </a>

                <a href="/htdocs/sgs/index.php?resource=formacoes&action=create" class="dash-card">
                    <div class="dash-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                    <div class="dash-info">
                        <h3>Formação</h3>
                        <p>Adicionar cursos superiores e formações</p>
                    </div>
                </a>

                <a href="/htdocs/sgs/index.php?resource=competencias&action=create" class="dash-card">
                    <div class="dash-icon"><i class="fa-solid fa-code"></i></div>
                    <div class="dash-info">
                        <h3>Competências</h3>
                        <p>Gerenciar habilidades técnicas e ferramentas</p>
                    </div>
                </a>

                <a href="/htdocs/sgs/index.php?resource=idiomas&action=create" class="dash-card">
                    <div class="dash-icon"><i class="fa-solid fa-language"></i></div>
                    <div class="dash-info">
                        <h3>Idiomas</h3>
                        <p>Cadastrar idiomas e níveis de proficiência</p>
                    </div>
                </a>

                <a href="/htdocs/sgs/index.php?resource=cursos&action=create" class="dash-card">
                    <div class="dash-icon"><i class="fa-solid fa-certificate"></i></div>
                    <div class="dash-info">
                        <h3>Cursos</h3>
                        <p>Adicionar certificados e cursos livres</p>
                    </div>
                </a>
            </div>
        </section>

        <section class="dashboard-section">
            <h2 class="section-heading">Portfólio &amp; Redes</h2>
            <div class="dashboard-grid">
                <a href="/htdocs/sgs/index.php?resource=projetos&action=create" class="dash-card">
                    <div class="dash-icon"><i class="fa-solid fa-folder-plus"></i></div>
                    <div class="dash-info">
                        <h3>Novo Projeto</h3>
                        <p>Cadastrar projeto no portfólio</p>
                    </div>
                </a>

                <a href="/htdocs/sgs/index.php?resource=projetos&action=admin" class="dash-card">
                    <div class="dash-icon"><i class="fa-solid fa-layer-group"></i></div>
                    <div class="dash-info">
                        <h3>Listar Projetos</h3>
                        <p>Visualizar todos os projetos publicados</p>
                    </div>
                </a>

                <a href="/htdocs/sgs/index.php?resource=redes_sociais&action=create" class="dash-card">
                    <div class="dash-icon"><i class="fa-solid fa-share-nodes"></i></div>
                    <div class="dash-info">
                        <h3>Redes Sociais</h3>
                        <p>Adicionar links e ícones das redes</p>
                    </div>
                </a>
            </div>
        </section>

        <section class="dashboard-section">
            <h2 class="section-heading">Acesso &amp; Usuários</h2>
            <div class="dashboard-grid">
                <a href="/htdocs/sgs/index.php?resource=usuarios" class="dash-card">
                    <div class="dash-icon"><i class="fa-solid fa-users"></i></div>
                    <div class="dash-info">
                        <h3>Usuários</h3>
                        <p>Listar, editar ou excluir contas</p>
                    </div>
                </a>

                <a href="/htdocs/sgs/index.php?resource=usuarios&action=create" class="dash-card">
                    <div class="dash-icon"><i class="fa-solid fa-user-plus"></i></div>
                    <div class="dash-info">
                        <h3>Novo Usuário</h3>
                        <p>Cadastrar novo usuário com acesso ao painel</p>
                    </div>
                </a>

                <a href="/htdocs/sgs/index.php?resource=login" class="dash-card">
                    <div class="dash-icon"><i class="fa-solid fa-lock"></i></div>
                    <div class="dash-info">
                        <h3>Login</h3>
                        <p>Acessar formulário de autenticação</p>
                    </div>
                </a>
            </div>
        </section>
    </main>
</body>

</html>