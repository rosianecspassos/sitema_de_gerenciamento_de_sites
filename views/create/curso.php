<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro | Cursos</title>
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
  $id = $id ?? ($curso?->getId() ?? '');
  $nome_curso = $nome_curso ?? ($curso?->getNomeCurso() ?? '');
  $nome_instituicao = $nome_instituicao ?? ($curso?->getNomeInstituicao() ?? '');
  $descricao_curso = $descricao_curso ?? ($curso?->getDescricaoCurso() ?? '');
  $certificacao = $certificacao ?? ($curso?->getCertificacao() ?? '');

  $opcoesIcones = [
    ['classe' => 'fa-solid fa-book-open', 'nome' => 'Estudo / Livro'],
    ['classe' => 'fa-brands fa-linux', 'nome' => 'Linux'],
    ['classe' => 'fa-solid fa-database', 'nome' => 'Banco de Dados'],
    ['classe' => 'fa-solid fa-desktop', 'nome' => 'Computador'],
    ['classe' => 'fa-solid fa-code', 'nome' => 'Programação'],
    ['classe' => 'fa-solid fa-mobile-alt', 'nome' => 'Mobile'],
    ['classe' => 'fa-brands fa-html5', 'nome' => 'HTML5'],
    ['classe' => 'fa-solid fa-chart-pie', 'nome' => 'Gráfico / Dados'],
    ['classe' => 'fa-solid fa-bullseye', 'nome' => 'Marketing'],
    ['classe' => 'fa-solid fa-graduation-cap', 'nome' => 'Certificado'],
    ['classe' => 'fas fa-car-alt', 'nome' => 'Veiculo'],
    ['classe' => 'fas fa-globe', 'nome' => 'Globo'],
    ['classe' => 'fas fa-shield-alt', 'nome' => 'Securite'],
    ['classe' => 'fas fa-sitemap', 'nome' => 'Mapa Site'],
    ['classe' => 'fas fa-laptop-code', 'nome' => 'Code Laptop'],
    ['classe' => 'fas fa-calculator', 'nome' => 'Calculadora'],
    ['classe' => 'fas fa-award', 'nome' => 'Mérito'],
    ['classe' => 'fas fa-wifi', 'nome' => 'Wi-Fi'],
    ['classe' => 'fab fa-android', 'nome' => 'Android'],
    ['classe' => 'fab fa-css3-al', 'nome' => 'CSS3'],
    ['classe' => 'fab fa-git', 'nome' => 'Git'],
    ['classe' => '	fab fa-github-alt', 'nome' => 'Github'],
    ['classe' => 'fab fa-laravel', 'nome' => 'Laravel'],
    ['classe' => '	fa fa-file-word-o', 'nome' => 'Word'],
    ['classe' => '	fas fa-pen-fancy', 'nome' => 'Caneta'],



  ];

  $iconeAtual = trim((string) ($icone ?? ($curso?->getIcone() ?? '')));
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
      <span class="form-eyebrow">CURSOS E CERTIFICAÇÕES</span>
      <h1><?= !empty($id) ? 'Editar Curso' : 'Cadastrar Curso' ?></h1>
      <p>Informações de cursos e certificados</p>
      <span class="form-intro-line" aria-hidden="true"></span>
    </header>

    <form action="/htdocs/sgs/index.php?resource=cursos&action=store" method="POST" class="curso-form-card">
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
          <label for="nome_curso">Nome do Curso *</label>
          <input type="text" id="nome_curso" name="nome_curso"
            value="<?= htmlspecialchars((string) $nome_curso, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ex: Pacote Office"
            required>
        </div>

        <div class="form-group">
          <label for="nome_instituicao">Instituição do Curso *</label>
          <input type="text" id="nome_instituicao" name="nome_instituicao"
            value="<?= htmlspecialchars((string) $nome_instituicao, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Ex: Atual Informática" required>
        </div>

        <div class="form-group">
          <label for="certificacao">Nome da Certificação</label>
          <input type="text" id="certificacao" name="certificacao"
            value="<?= htmlspecialchars((string) $certificacao, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ex: ISO">
        </div>

        <div class="form-group form-group-full">
          <label for="descricao_curso">Descrição do Curso *</label>
          <textarea id="descricao_curso" name="descricao_curso" placeholder="Ex: Word, Excel e PowerPoint avançados"
            required><?= htmlspecialchars((string) $descricao_curso, ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>
      </div>

      <div class="form-actions">
        <a href="/htdocs/sgs/index.php?resource=perfil" class="btn-form-secondary">
          <i class="fa-solid fa-arrow-left"></i> Voltar
        </a>
        <a href="/htdocs/sgs/index.php?resource=cursos&action=admin" class="btn-form-secondary">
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