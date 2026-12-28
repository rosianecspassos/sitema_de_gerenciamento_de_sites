<?php
$formacoes = $formacoes ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Histórico de formações | Administração</title>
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
      <h1>Gerenciar Formações</h1>
      <p>Visualização do histórico acadêmico com ações de alterar e excluir</p>
      <span class="form-intro-line" aria-hidden="true"></span>
    </header>

    <div class="form-actions" style="margin-bottom: 24px;">
      <a href="/htdocs/sgs/index.php?resource=dashboard" class="btn-form-secondary">
        <i class="fa-solid fa-arrow-left"></i> Voltar ao Painel
      </a>
      <a href="/htdocs/sgs/index.php?resource=formacoes&action=create" class="btn-form-primary">
        <i class="fa-solid fa-graduation-cap"></i> Nova Formação
      </a>
    </div>

    <?php if (empty($formacoes)): ?>
      <p class="empty-msg">Nenhuma formação cadastrada.</p>
    <?php else: ?>
      <section class="content-block" id="formacoes">
        <h2 class="sidebar-block-title">Formação</h2>

        <?php foreach ($formacoes as $item): ?>
          <?php
          if (is_array($item)) {
            $formacaoId         = $item['id'] ?? null;
            $cursoItem          = $item['nome_curso'] ?? $item['curso'] ?? '';
            $nivelItem          = $item['nivel'] ?? '';
            $especializacaoItem = $item['especializacao'] ?? '';
            $instituicaoItem    = $item['instituicao'] ?? '';
          } else {
            $formacaoId         = method_exists($item, 'getId') ? $item->getId() : null;
            $cursoItem          = method_exists($item, 'getNomeCurso') ? $item->getNomeCurso() : '';
            $nivelItem          = method_exists($item, 'getNivel') ? $item->getNivel() : '';
            $especializacaoItem = method_exists($item, 'getEspecializacao') ? $item->getEspecializacao() : '';
            $instituicaoItem    = method_exists($item, 'getInstituicao') ? $item->getInstituicao() : '';
          }
          ?>
          <div class="item-block" style="margin-bottom: 20px;">
            <?php if ($cursoItem !== ''): ?>
              <h3 class="title"><?= htmlspecialchars((string) $cursoItem, ENT_QUOTES, 'UTF-8') ?></h3>
            <?php endif; ?>
            <?php if ($nivelItem !== ''): ?>
              <p class="subtitle"><?= htmlspecialchars((string) $nivelItem, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if ($instituicaoItem !== ''): ?>
              <p class="subtitle"><?= htmlspecialchars((string) $instituicaoItem, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if ($especializacaoItem !== ''): ?>
              <p class="subtitle"><?= htmlspecialchars((string) $especializacaoItem, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if ($formacaoId !== null): ?>
              <div class="form-actions" style="margin-top: 12px; justify-content: flex-start;">
                <a href="/htdocs/sgs/index.php?resource=formacoes&action=create&id=<?= (int) $formacaoId ?>"
                  class="btn-form-secondary">
                  <i class="fa-solid fa-pen"></i> Alterar
                </a>

                <form action="/htdocs/sgs/index.php?resource=formacoes&action=delete" method="POST"
                  style="display:inline;"
                  onsubmit="return confirm('Deseja realmente excluir esta formação?');">
                  <input type="hidden" name="id" value="<?= (int) $formacaoId ?>">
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
