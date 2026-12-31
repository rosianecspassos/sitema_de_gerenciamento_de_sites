<?php
$idiomas = $idiomas ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Idiomas | Administração</title>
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
            <h1>Gerenciar Idiomas</h1>
            <p>Visualização das idiomas com ações de alterar e excluir</p>
            <span class="form-intro-line" aria-hidden="true"></span>
        </header>
        <div class="form-actions" style="margin-bottom: 24px;">
            <a href="/htdocs/sgs/index.php?resource=dashboard" class="btn-form-secondary">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao Painel
            </a>
            <a href="/htdocs/sgs/index.php?resource=idiomas&action=create" class="btn-form-primary">
                <i class="fa-solid fa-language"></i> Novo Idioma
            </a>
        </div>

        <?php if (empty($idiomas)): ?>
            <p class="empty-msg">Nenhum idioma cadastrada.</p>
        <?php else: ?>
            <section class="content-block" id="idiomas">
                <h2 class="sidebar-block-title">Idiomas</h2>

            <?php foreach ($idiomas as $item): ?>
                <?php
                if (is_array($item)) {
                    $idiomaId = $item['id'] ?? null;
                    $idiomaItem = $item['nome_idioma'] ?? $item['idioma'] ?? '';
                    $nivelIdiomaItem = $item['nivel_idioma'] ?? $item ['idioma'];

                } else {
                    $idiomaId = method_exists($item, 'getId') ? $item->getId() : null;
                    $idiomaItem = method_exists($item, 'getNomeIdioma') ? $item->getNomeIdioma() : '';
                    $nivelIdiomaItem = method_exists($item, 'getNivelIdioma') ? $item->getNivelIdioma() : '';

                }
                ?>
                <div class="item-block" style="margin-bottom: 20px;">
                <?php if ($idiomaItem !== ''): ?>
                    <h3 class="title"><?= htmlspecialchars((string) $idiomaItem, ENT_QUOTES, 'UTF-8') ?></h3>
                <?php endif; ?>
                
                <?php if ($idiomaId !== null): ?>
                    <div class="form-actions" style="margin-top: 12px; justify-content: flex-start;">
                        <a href="/htdocs/sgs/index.php?resource=idiomas&action=create&id=<?= (int) $idiomaId ?>"
                            class="btn-form-secondary">
                            <i class="fa-solid fa-pen"></i> Alterar
                        </a>

                        <form action="/htdocs/sgs/index.php?resource=idiomas&action=delete" method="POST"
                            style="display:inline;"
                            onsubmit="return confirm('Deseja realmente excluir este idioma?');">
                            <input type="hidden" name="id" value="<?= (int) $idiomaId ?>">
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
