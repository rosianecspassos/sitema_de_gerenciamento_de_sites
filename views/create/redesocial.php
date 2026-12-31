<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro | Redes Sociais</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
  <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+"
    crossorigin="anonymous"></script>
  <link rel="stylesheet" href="/htdocs/sgs/public/css/form.css">
</head>

<body>
  <?php
  $id = $id ?? ($redesocial?->getId() ?? '');
  $nome_socialmidia = $nome_socialmidia ?? ($redesocial?->getNomeRedeSocial() ?? '');
  $link_pagina = $link_pagina ?? ($redesocial?->getUrl() ?? '');
  $linkExibicao = preg_replace('#^https?://#i', '', (string) $link_pagina);

  $opcoesIcones = [
    ['classe' => 'fa-brands fa-facebook-f', 'nome' => 'Facebook'],
    ['classe' => 'fa-brands fa-square-facebook', 'nome' => 'Facebook Square'],
    ['classe' => 'fa-brands fa-github', 'nome' => 'GitHub'],
    ['classe' => 'fa-brands fa-github-alt', 'nome' => 'GitHub Alt'],
    ['classe' => 'fa-brands fa-square-github', 'nome' => 'GitHub Square'],
    ['classe' => 'fa-brands fa-instagram', 'nome' => 'Instagram'],
    ['classe' => 'fa-brands fa-linkedin-in', 'nome' => 'LinkedIn'],
    ['classe' => 'fa-brands fa-linkedin', 'nome' => 'LinkedIn Full'],
    ['classe' => 'fa-brands fa-whatsapp', 'nome' => 'WhatsApp'],
    ['classe' => 'fa-brands fa-youtube', 'nome' => 'YouTube'],
  ];

  $iconeAtual = trim((string) ($icone ?? ($redesocial?->getIconeRedeSocial() ?? '')));
  if ($iconeAtual === '') {
    $iconeAtual = $opcoesIcones[0]['classe'];
  }

  $nomeIconeAtual = 'Ícone selecionado';
  foreach ($opcoesIcones as $op) {
    if ($op['classe'] === $iconeAtual) {
      $nomeIconeAtual = $op['nome'];
      break;
    }
  }
  ?>

  <main class="main-content form-page">
    <header class="form-intro">
      <span class="form-eyebrow">Redes Sociais</span>
      <h1><?= !empty($id) ? 'Editar Redes' : 'Cadastrar Redes' ?></h1>
      <p>Acesso às redes sociais</p>
      <span class="form-intro-line" aria-hidden="true"></span>
    </header>

    <form action="/htdocs/sgs/index.php?resource=redes_sociais&action=store" method="POST" class="social-form-card">
      <?php if (!empty($id)): ?>
        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?>">
      <?php endif; ?>

      <div class="form-grid">
        <div class="form-group">
          <label for="icone">Selecionar Ícone *</label>
          <input type="hidden" id="icone" name="icone" value="<?= htmlspecialchars($iconeAtual, ENT_QUOTES, 'UTF-8') ?>"
            required>

          <div class="icon-picker-wrapper" id="iconPicker">
            <button type="button" class="icon-picker-trigger" id="iconPickerTrigger" aria-expanded="false">
              <span class="icon-picker-selected">
                <span class="icon-picker-badge">
                  <i id="iconPreviewIcon" class="<?= htmlspecialchars($iconeAtual, ENT_QUOTES, 'UTF-8') ?>"
                    aria-hidden="true"></i>
                </span>
                <span class="icon-picker-label" id="iconPreviewLabel">
                  <?= htmlspecialchars($nomeIconeAtual, ENT_QUOTES, 'UTF-8') ?>
                </span>
              </span>
              <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
            </button>

            <div class="icon-picker-dropdown" id="iconPickerDropdown" role="listbox">
              <?php foreach ($opcoesIcones as $op): ?>
                <?php $ativo = ($op['classe'] === $iconeAtual); ?>
                <button type="button" class="icon-option-btn <?= $ativo ? 'is-active' : '' ?>"
                  data-value="<?= htmlspecialchars($op['classe'], ENT_QUOTES, 'UTF-8') ?>"
                  data-label="<?= htmlspecialchars($op['nome'], ENT_QUOTES, 'UTF-8') ?>">
                  <i class="<?= htmlspecialchars($op['classe'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i>
                  <span><?= htmlspecialchars($op['nome'], ENT_QUOTES, 'UTF-8') ?></span>
                </button>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label for="nome_socialmidia">Rede Social *</label>
          <input type="text" id="nome_socialmidia" name="nome_socialmidia"
            value="<?= htmlspecialchars((string) $nome_socialmidia, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ex: Facebook"
            required>
        </div>

        <div class="form-group form-group-full">
          <label for="link_pagina">URL da página *</label>
          <div class="input-group">
            <span class="input-group-text">https://</span>
            <input type="text" class="form-control" id="link_pagina" name="link_pagina"
              placeholder="Ex: facebook.com/user"
              value="<?= htmlspecialchars((string) $linkExibicao, ENT_QUOTES, 'UTF-8') ?>" required>
          </div>
        </div>
      </div>

      <div class="form-actions">
        <a href="/htdocs/sgs/index.php?resource=perfil" class="btn-form-secondary">
          <i class="fa-solid fa-arrow-left"></i> Voltar
        </a>
        <a href="/htdocs/sgs/index.php?resource=redes_sociais&action=admin" class="btn-form-secondary">
          <i class="fa-solid fa-list"></i> Editar
        </a>
        <button type="submit" class="btn-form-primary">
          <i class="fa-solid fa-floppy-disk"></i> Salvar
        </button>
      </div>
    </form>
  </main>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const picker = document.getElementById('iconPicker');
      const trigger = document.getElementById('iconPickerTrigger');
      const dropdown = document.getElementById('iconPickerDropdown');
      const hiddenInput = document.getElementById('icone');
      const previewIcon = document.getElementById('iconPreviewIcon');
      const previewLabel = document.getElementById('iconPreviewLabel');
      const options = dropdown.querySelectorAll('.icon-option-btn');

      trigger.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = dropdown.classList.toggle('is-open');
        trigger.setAttribute('aria-expanded', String(isOpen));
      });

      options.forEach((btn) => {
        btn.addEventListener('click', () => {
          const val = btn.dataset.value || '';
          const label = btn.dataset.label || '';

          hiddenInput.value = val;
          previewIcon.className = val;
          previewLabel.textContent = label;

          options.forEach((item) => item.classList.remove('is-active'));
          btn.classList.add('is-active');

          dropdown.classList.remove('is-open');
          trigger.setAttribute('aria-expanded', 'false');
        });
      });

      document.addEventListener('click', (e) => {
        if (!picker.contains(e.target)) {
          dropdown.classList.remove('is-open');
          trigger.setAttribute('aria-expanded', 'false');
        }
      });
    });
  </script>
</body>

</html>