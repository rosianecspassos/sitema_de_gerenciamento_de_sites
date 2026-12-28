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
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projetos | Administração</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
  <link rel="stylesheet" href="/htdocs/sgs/public/css/style.css">
  <link rel="stylesheet" href="/htdocs/sgs/public/css/projetos.css">
  <link rel="stylesheet" href="/htdocs/sgs/public/css/form.css">
</head>

<body>
  <main class="main-content projetos-page">
    <header class="projetos-intro">
      <span class="projetos-eyebrow">ADMINISTRAÇÃO</span>
      <h1>Gerenciar Projetos</h1>
      <p>Mesma visualização do portfólio com ações de alterar e excluir</p>
      <span class="projetos-intro-line" aria-hidden="true"></span>
    </header>

    <div class="form-actions" style="margin-bottom: 24px;">
      <a href="/htdocs/sgs/index.php?resource=dashboard" class="btn-form-secondary">
        <i class="fa-solid fa-arrow-left"></i> Voltar ao Painel
      </a>
      <a href="/htdocs/sgs/index.php?resource=projetos&action=create" class="btn-form-primary">
        <i class="fa-solid fa-folder-plus"></i> Novo Projeto
      </a>
    </div>

    <?php if (empty($projetos)): ?>
      <p class="empty-msg">Nenhum projeto cadastrado.</p>
    <?php else: ?>
      <div class="projetos-grid">
        <?php foreach ($projetos as $projeto): ?>
          <?php
            if (is_array($projeto)) {
                $projetoId        = $projeto['id'] ?? null;
                $nomeProjeto      = trim((string) ($projeto['nome_projeto'] ?? 'Projeto sem título'));
                $descricaoProjeto = trim((string) ($projeto['descricao_projeto'] ?? ''));
                $imagemProjeto    = trim((string) ($projeto['imagem'] ?? ''));
                $urlProjetoRaw    = trim((string) ($projeto['url_projeto'] ?? ''));
                $urlGitHubRaw     = trim((string) ($projeto['url_github'] ?? ''));
            } else {
                $projetoId        = method_exists($projeto, 'getId') ? $projeto->getId() : null;
                $nomeProjeto      = method_exists($projeto, 'getNomeProjeto') ? trim($projeto->getNomeProjeto()) : 'Projeto sem título';
                $descricaoProjeto = method_exists($projeto, 'getDescricaoProjeto') ? trim($projeto->getDescricaoProjeto()) : '';
                $imagemProjeto    = method_exists($projeto, 'getImagem') ? trim($projeto->getImagem()) : '';
                $urlProjetoRaw    = method_exists($projeto, 'getUrlProjeto') ? trim($projeto->getUrlProjeto()) : '';
                $urlGitHubRaw     = method_exists($projeto, 'getUrlGitHub') ? trim($projeto->getUrlGitHub()) : '';
            }

            if ($nomeProjeto === '') {
                $nomeProjeto = 'Projeto sem título';
            }

            $imagemInvalida = $imagemProjeto === ''
                || in_array(strtolower($imagemProjeto), ['default.jpg', 'default.png', 'null', 'undefined'], true);

            $urlProjeto = $normalizarUrl($urlProjetoRaw);
            $urlGitHub  = $normalizarUrl($urlGitHubRaw);
          ?>

          <article class="projeto-card">
            <div class="projeto-thumb">
              <?php if (!$imagemInvalida): ?>
                <img
                  src="<?= htmlspecialchars($imagemProjeto, ENT_QUOTES, 'UTF-8') ?>"
                  alt="<?= htmlspecialchars($nomeProjeto, ENT_QUOTES, 'UTF-8') ?>"
                  loading="lazy"
                >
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
                    <a href="<?= htmlspecialchars($urlGitHub, ENT_QUOTES, 'UTF-8') ?>"
                      target="_blank" rel="noopener noreferrer"
                      class="projeto-btn projeto-btn-secondary">
                      <i class="fa-brands fa-github"></i> GitHub
                    </a>
                  <?php endif; ?>

                  <?php if ($urlProjeto !== ''): ?>
                    <a href="<?= htmlspecialchars($urlProjeto, ENT_QUOTES, 'UTF-8') ?>"
                      target="_blank" rel="noopener noreferrer"
                      class="projeto-btn projeto-btn-primary">
                      <i class="fa-solid fa-arrow-up-right-from-square"></i> Ver
                    </a>
                  <?php endif; ?>
                </div>
              <?php endif; ?>

              <?php if ($projetoId !== null): ?>
                <div class="projeto-acoes" style="margin-top: 12px;">
                  <a href="/htdocs/sgs/index.php?resource=projetos&action=create&id=<?= (int) $projetoId ?>"
                    class="btn-form-secondary">
                    <i class="fa-solid fa-pen"></i> Alterar
                  </a>

                  <form action="/htdocs/sgs/index.php?resource=projetos&action=delete" method="POST"
                    style="display:inline;"
                    onsubmit="return confirm('Deseja realmente excluir este projeto?');">
                    <input type="hidden" name="id" value="<?= (int) $projetoId ?>">
                    <button type="submit" class="btn-form-secondary">
                      <i class="fa-solid fa-trash"></i> Excluir
                    </button>
                  </form>
                </div>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
</body>

</html>