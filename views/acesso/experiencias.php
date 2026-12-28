<?php
$experiencias =$experiencias ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Experiências | Administração</title>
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
      <h1>Gerenciar Experiências</h1>
      <p>Visualização do histórico profissional com ações de alterar e excluir</p>
      <span class="form-intro-line" aria-hidden="true"></span>
    </header>

    <div class="form-actions" style="margin-bottom: 24px;">
      <a href="/htdocs/sgs/index.php?resource=dashboard" class="btn-form-secondary">
        <i class="fa-solid fa-arrow-left"></i> Voltar ao Painel
      </a>
      <a href="/htdocs/sgs/index.php?resource=experiencias&action=create" class="btn-form-primary">
        <i class="fa-solid fa-briefcase"></i> Nova Experiência
      </a>
    </div>

    <?php if (empty($experiencias)): ?>
      <p class="empty-msg">Nenhuma experiência cadastrada.</p>
    <?php else: ?>
      <section class="content-block" id="experience">
        <div class="timeline">
          <?php foreach ($experiencias as$exp): ?>
            <?php
              if (is_array($exp)) {
                $expId   =$exp['id'] ?? null;
                $periodo = trim((string) ($exp['periodo'] ?? ''));$empresa = trim((string) ($exp['empresa'] ?? ''));$cargo   = trim((string) ($exp['cargo'] ?? ''));$desc    = trim((string) ($exp['descricao_cargo'] ?? $exp['descricao'] ?? ''));
              } else {
                $expId   = method_exists($exp, 'getId') ?$exp->getId() : null;
                $periodo = trim((string) (method_exists($exp, 'getPeriodo') ? $exp->getPeriodo() : ''));$empresa = trim((string) (method_exists($exp, 'getEmpresa') ?$exp->getEmpresa() : ''));
                $cargo   = trim((string) (method_exists($exp, 'getCargo') ? $exp->getCargo() : ''));$desc    = trim((string) (method_exists($exp, 'getDescricao') ?$exp->getDescricao() : ''));
              }
            ?>
            <div class="timeline-item">
              <div class="timeline-date">
                <?php if ($periodo !== ''): ?>
                  <span class="period"><?= nl2br(htmlspecialchars($periodo, ENT_QUOTES, 'UTF-8')) ?></span>
                <?php endif; ?>
                <?php if ($empresa !== ''): ?>
                  <span class="company"><?= htmlspecialchars($empresa, ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
              </div>

              <div class="timeline-details">
                <?php if ($cargo !== ''): ?>
                  <h3 class="role"><?= htmlspecialchars($cargo, ENT_QUOTES, 'UTF-8') ?></h3>
                <?php endif; ?>
                <?php if ($desc !== ''): ?>
                  <p class="desc"><?= nl2br(htmlspecialchars($desc, ENT_QUOTES, 'UTF-8')) ?></p>
                <?php endif; ?>

                <?php if ($expId !== null): ?>
                  <div class="form-actions" style="margin-top: 12px; justify-content: flex-start;">
                    <a href="/htdocs/sgs/index.php?resource=experiencias&action=create&id=<?= (int) $expId ?>"
                      class="btn-form-secondary">
                      <i class="fa-solid fa-pen"></i> Alterar
                    </a>

                    <form action="/htdocs/sgs/index.php?resource=experiencias&action=delete" method="POST"
                      style="display:inline;"
                      onsubmit="return confirm('Deseja realmente excluir esta experiência?');">
                      <input type="hidden" name="id" value="<?= (int) $expId ?>">
                      <button type="submit" class="btn-form-secondary">
                        <i class="fa-solid fa-trash"></i> Excluir
                      </button>
                    </form>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>
  </main>
</body>

</html>