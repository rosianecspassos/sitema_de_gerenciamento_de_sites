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
  $id = $id ?? ($competencia?->getId() ?? '');
  $titulo_competencia = $titulo_competencia ?? ($competencia?->getTituloCompetencia() ?? '');
  ?>

  <main class="main-content form-page">
    <header class="form-intro">
      <span class="form-eyebrow">COMPETÊNCIAS</span>
      <h1><?= !empty($id) ? 'Editar Competência' : 'Cadastrar Competência' ?></h1>
      <p>Informações de Competências</p>
      <span class="form-intro-line" aria-hidden="true"></span>
    </header>

    <form action="/htdocs/sgs/index.php?resource=competencias&action=store" method="POST"
      class="competencia-form-card">
      <?php if (!empty($id)): ?>
        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?>">
      <?php endif; ?>
        <div class="form-group w-50">
          <label for="titulo_competencia">Adicionar Competência *</label>
          <input type="text" id="titulo_competencia" name="titulo_competencia"
            value="<?= htmlspecialchars((string) $titulo_competencia, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Ex: Desenvolvimento Web" required>
        </div>
      <div class="form-actions">
        <a href="/htdocs/sgs/index.php?resource=perfil" class="btn-form-secondary">
          <i class="fa-solid fa-arrow-left"></i> Voltar
        </a>
         <a href="/htdocs/sgs/index.php?resource=competencias&action=admin" class="btn-form-secondary">
          <i class="fa-solid fa-list"></i> Editar
        </a>
        <button type="submit" class="btn-form-primary">
          <i class="fa-solid fa-floppy-disk"></i> Salvar
        </button>
      </div>
    </form>
  </main>
</body>

</html>