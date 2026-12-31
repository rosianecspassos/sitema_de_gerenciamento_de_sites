<?php
$cursos = $cursos ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Cursos | Administração</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <link rel="stylesheet" href="/htdocs/sgs/public/css/style.css">
    <link rel="stylesheet" href="/htdocs/sgs/public/css/form.css">
</head>

<body>
    <main class="main-content form-page">
        <header class="form-intro">
            <span class="form-eyebrow">ADMINISTRAÇÃO</span>
            <h1>Gerenciar Cursos</h1>
            <p>Visualização dos cursos com ações de alterar e excluir</p>
            <span class="form-intro-line" aria-hidden="true"></span>
        </header>
        <div class="form-actions" style="margin-bottom: 24px;">
            <a href="/htdocs/sgs/index.php?resource=dashboard" class="btn-form-secondary">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao Painel
            </a>
            <a href="/htdocs/sgs/index.php?resource=cursos&action=create" class="btn-form-primary">
                <i class="fa-solid fa-certificate"></i> Novo Curso
            </a>
        </div>

        <?php if (empty($cursos)): ?>
            <p class="empty-msg">Nenhum curso cadastrado.</p>
        <?php else: ?>
            <section class="content-block" id="cursos">
                <h2 class="sidebar-block-title">Cursos</h2>

            <?php foreach ($cursos as $item): ?>
                <?php
                if (is_array($item)) {
                    $cursoId = $item['id'] ?? null;
                    $nomeCursoItem = $item['nome_curso'] ?? $item['curso'] ?? '';
                    $nomeInstituicaoItem = $item['nome_instituicao'] ?? $item['curso'] ?? '';
                    $descricaoCursoItem = $item['descricao_curso'] ?? $item['curso'] ?? '';
                    $iconeCursoItem = $item['icone'] ?? $item['curso'] ?? '';
                    $certificacaoItem = $item['certificacao'] ?? $item['curso'] ?? '';
                } else {
                    $cursoId = method_exists($item, 'getId') ? $item->getId() : null;
                    $nomeCursoItem = method_exists($item, 'getNomeCurso') ? $item->getNomeCurso() : '';
                    $nomeInstituicaoItem = method_exists($item, 'getNomeInstituicao') ? $item->getNomeInstituicao() : '';
                    $descricaoCursoItem = method_exists($item, 'getDescricaoCurso') ? $item->getDescricaoCurso() : '';
                    $iconeCursoItem = method_exists($item, 'getIcone') ? $item->getIcone() : '';
                    $certificacaoItem = method_exists($item, 'getCertificacao') ? $item->getCertificacao() : '';
                }
                ?>
                <div class="item-block" style="margin-bottom: 20px;">
                <?php if ($cursoId !== ''): ?>
                    <h3 class="title"><?= htmlspecialchars((string) $nomeCursoItem, ENT_QUOTES, 'UTF-8') ?></h3>
                    <h3 class="title"><?= htmlspecialchars((string) $nomeInstituicaoItem, ENT_QUOTES, 'UTF-8') ?></h3>
                    <h3 class="title"><?= htmlspecialchars((string) $descricaoCursoItem, ENT_QUOTES, 'UTF-8') ?></h3>
                    <h3 class="title"><?= htmlspecialchars((string) $iconeCursoItem, ENT_QUOTES, 'UTF-8') ?></h3>
                    <h3 class="title"><?= htmlspecialchars((string) $certificacaoItem, ENT_QUOTES, 'UTF-8') ?></h3>

                <?php endif; ?>
                
                <?php if ($cursoId !== null): ?>
                    <div class="form-actions" style="margin-top: 12px; justify-content: flex-start;">
                        <a href="/htdocs/sgs/index.php?resource=cursos&action=create&id=<?= (int) $cursoId ?>"
                            class="btn-form-secondary">
                            <i class="fa-solid fa-pen"></i> Alterar
                        </a>

                        <form action="/htdocs/sgs/index.php?resource=cursos&action=delete" method="POST"
                            style="display:inline;" onsubmit="return confirm('Deseja realmente excluir este curso?');">
                            <input type="hidden" name="id" value="<?= (int) $cursoId ?>">
                            <button type="submit" class="btn-form-secondary">
                                <i class="fa-solid fa-trash"></i> Excluir
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
                </div>
            <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</body>

</html>
