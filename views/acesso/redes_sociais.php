<?php
$listaRedes = $redesSociais ?? $redes_sociais ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerenciar Redes Sociais | Administração</title>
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
      <h1>Gerenciar Redes Sociais</h1>
      <p>Visualização das redes sociais com ações de alterar e excluir</p>
      <span class="form-intro-line" aria-hidden="true"></span>
    </header>

    <div class="form-actions" style="margin-bottom: 24px;">
      <a href="/htdocs/sgs/index.php?resource=dashboard" class="btn-form-secondary">
        <i class="fa-solid fa-arrow-left"></i> Voltar ao Painel
      </a>
      <a href="/htdocs/sgs/index.php?resource=redes_sociais&action=create" class="btn-form-primary">
        <i class="fa-solid fa-share-nodes"></i> Nova Mídia
      </a>
    </div>

    <?php if (empty($listaRedes)): ?>
      <p class="empty-msg">Nenhuma mídia cadastrada.</p>
    <?php else: ?>
      <section class="content-block" id="redes_sociais">
        <h2 class="sidebar-block-title">Redes Sociais</h2>

        <?php foreach ($listaRedes as $item): ?>
          <?php
          if (is_array($item)) {
              $redeId         = $item['id'] ?? null;
              $nomeMidia      = $item['nome_socialmidia'] ?? $item['redesocial'] ?? '';
              $linkPagItem    = $item['link_pagina'] ?? $item['url'] ?? '';
              $iconeMidiaItem = $item['icone'] ?? '';
          } else {
              $redeId         = method_exists($item, 'getId') ? $item->getId() : null;
              $nomeMidia      = method_exists($item, 'getNomeRedeSocial') ? $item->getNomeRedeSocial() : '';
              $linkPagItem    = method_exists($item, 'getUrl') ? $item->getUrl() : '';
              $iconeMidiaItem = method_exists($item, 'getIconeRedeSocial') ? $item->getIconeRedeSocial() : '';
          }
          ?>
          <div class="item-block" style="margin-bottom: 20px;">
            <?php if ($nomeMidia !== ''): ?>
              <h3 class="title"><?= htmlspecialchars((string) $nomeMidia, ENT_QUOTES, 'UTF-8') ?></h3>
            <?php endif; ?>
            <?php if ($linkPagItem !== ''): ?>
              <p class="subtitle"><?= htmlspecialchars((string) $linkPagItem, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if ($iconeMidiaItem !== ''): ?>
              <p class="subtitle">
                <i class="<?= htmlspecialchars((string) $iconeMidiaItem, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i>
                <?= htmlspecialchars((string) $iconeMidiaItem, ENT_QUOTES, 'UTF-8') ?>
              </p>
            <?php endif; ?>

            <?php if ($redeId !== null): ?>
              <div class="form-actions" style="margin-top: 12px; justify-content: flex-start;">
                <a href="/htdocs/sgs/index.php?resource=redes_sociais&action=create&id=<?= (int) $redeId ?>"
                  class="btn-form-secondary">
                  <i class="fa-solid fa-pen"></i> Alterar
                </a>

                <form action="/htdocs/sgs/index.php?resource=redes_sociais&action=delete" method="POST"
                  style="display:inline;" onsubmit="return confirm('Deseja realmente excluir esta mídia?');">
                  <input type="hidden" name="id" value="<?= (int) $redeId ?>">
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


