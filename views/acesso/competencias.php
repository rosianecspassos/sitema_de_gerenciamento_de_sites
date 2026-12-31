<?php
$competencias = $competencias ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Competências | Administração</title>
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
            <h1>Gerenciar Competências</h1>
            <p>Visualização das competências com ações de alterar e excluir</p>
            <span class="form-intro-line" aria-hidden="true"></span>
        </header>
        <div class="form-actions" style="margin-bottom: 24px;">
            <a href="/htdocs/sgs/index.php?resource=dashboard" class="btn-form-secondary">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao Painel
            </a>
            <a href="/htdocs/sgs/index.php?resource=competencias&action=create" class="btn-form-primary">
                <i class="fa-solid fa-code"></i> Nova Competência
            </a>
        </div>

        <?php if (empty($competencias)): ?>
            <p class="empty-msg">Nenhuma competência cadastrada.</p>
        <?php else: ?>
            <section class="content-block" id="competencias">
                <h2 class="sidebar-block-title">Competências</h2>

            <?php foreach ($competencias as $item): ?>
                <?php
                if (is_array($item)) {
                    $competenciaId = $item['id'] ?? null;
                    $tituloCompetenciaItem = $item['titulo_competencia'] ?? $item['competencia'] ?? '';

                } else {
                    $competenciaId = method_exists($item, 'getId') ? $item->getId() : null;
                    $tituloCompetenciaItem = method_exists($item, 'getTituloCompetencia') ? $item->getTituloCompetencia() : '';

                }
                ?>
                <div class="item-block" style="margin-bottom: 20px;">
                <?php if ($tituloCompetenciaItem !== ''): ?>
                    <h3 class="title"><?= htmlspecialchars((string) $tituloCompetenciaItem, ENT_QUOTES, 'UTF-8') ?></h3>
                <?php endif; ?>
                
                <?php if ($competenciaId !== null): ?>
                    <div class="form-actions" style="margin-top: 12px; justify-content: flex-start;">
                        <a href="/htdocs/sgs/index.php?resource=competencias&action=create&id=<?= (int) $competenciaId ?>"
                            class="btn-form-secondary">
                            <i class="fa-solid fa-pen"></i> Alterar
                        </a>

                        <form action="/htdocs/sgs/index.php?resource=competencias&action=delete" method="POST"
                            style="display:inline;"
                            onsubmit="return confirm('Deseja realmente excluir esta competência?');">
                            <input type="hidden" name="id" value="<?= (int) $competenciaId ?>">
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
