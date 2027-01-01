<?php
$projetos = $projetos ?? [];

$normalizarUrl = static function (string $url): string {
  $url = trim($url);
  if ($url === '') {
    return '';
  }

  $ehRelativaOuAncora = str_starts_with($url, '/')
    || str_starts_with($url, './')
    || str_starts_with($url, '../')
    || str_starts_with($url, '?')
    || str_starts_with($url, '#');

  if ($ehRelativaOuAncora || preg_match('#^https?://#i', $url)) {
    return $url;
  }

  return 'https://' . $url;
};
?>
<main class="main-content projetos-page">
  <header class="projetos-intro">
    <span class="projetos-eyebrow">PORTFÓLIO DE DESENVOLVIMENTO</span>
    <h1>Projetos</h1>
    <p>Aplicações, sistemas e soluções desenvolvidas</p>
    <span class="projetos-intro-line" aria-hidden="true"></span>
  </header>

  <?php if (!empty($projetos)): ?>
    <div class="projetos-grid">
    <?php foreach ($projetos as $projeto): ?>
      <?php
      if (is_array($projeto)) {
        $nomeProjeto = trim((string) ($projeto['nome_projeto'] ?? 'Projeto sem título'));
        $descricaoProjeto = trim((string) ($projeto['descricao_projeto'] ?? ''));
        $imagemProjeto = trim((string) ($projeto['imagem'] ?? ''));
        $urlProjetoRaw = trim((string) ($projeto['url_projeto'] ?? ''));
        $urlGitHubRaw = trim((string) ($projeto['url_github'] ?? ''));
      } else {
        $nomeProjeto = method_exists($projeto, 'getNomeProjeto') ? trim($projeto->getNomeProjeto()) : 'Projeto sem título';
        $descricaoProjeto = method_exists($projeto, 'getDescricaoProjeto') ? trim($projeto->getDescricaoProjeto()) : '';
        $imagemProjeto = method_exists($projeto, 'getImagem') ? trim($projeto->getImagem()) : '';
        $urlProjetoRaw = method_exists($projeto, 'getUrlProjeto') ? trim($projeto->getUrlProjeto()) : '';
        $urlGitHubRaw = method_exists($projeto, 'getUrlGitHub') ? trim($projeto->getUrlGitHub()) : '';
      }

      if ($nomeProjeto === '') {
        $nomeProjeto = 'Projeto sem título';
      }

      $imagemInvalida = $imagemProjeto === ''
        || in_array(strtolower($imagemProjeto), ['default.jpg', 'default.png', 'null', 'undefined'], true);

      $urlProjeto = $normalizarUrl($urlProjetoRaw);
      $urlGitHub = $normalizarUrl($urlGitHubRaw);
      ?>

      <article class="projeto-card">
        <div class="projeto-thumb">
      <?php if (!$imagemInvalida): ?>
        <img src="<?= htmlspecialchars($imagemProjeto, ENT_QUOTES, 'UTF-8') ?>"
          alt="<?= htmlspecialchars($nomeProjeto, ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
      <?php else: ?>
        <div class="projeto-thumb-placeholder" aria-hidden="true">
          <i class="fa-solid fa-code"></i>
        </div>
      <?php endif; ?>
        </div>

        <div class="projeto-body">
          <h2 class="projeto-titulo"><?= htmlspecialchars($nomeProjeto, ENT_QUOTES, 'UTF-8') ?></h2>

      <?php if ($descricaoProjeto !== ''): ?>
        <p class="projeto-descricao"><?= nl2br(htmlspecialchars($descricaoProjeto, ENT_QUOTES, 'UTF-8')) ?></p>
      <?php endif; ?>

      <?php if ($urlGitHub !== '' || $urlProjeto !== ''): ?>
        <div class="projeto-acoes">
        <?php if ($urlGitHub !== ''): ?>
          <a href="<?= htmlspecialchars($urlGitHub, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"
            class="projeto-btn projeto-btn-secondary">
            <i class="fa-brands fa-github"></i> GitHub
          </a>
        <?php endif; ?>

        <?php if ($urlProjeto !== ''): ?>
          <a href="<?= htmlspecialchars($urlProjeto, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"
            class="projeto-btn projeto-btn-primary">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Ver
          </a>
        <?php endif; ?>
        </div>
      <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
    </div>
  <?php endif; ?>


  </div>
</main>