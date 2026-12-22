<?php
$usuarios = $usuarios ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Usuários | Listagem</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
  <link rel="stylesheet" href="/htdocs/site_pessoal/public/css/form.css">
</head>

<body>
  <main class="main-content form-page">
    <header class="form-intro">
      <span class="form-eyebrow">ADMINISTRAÇÃO</span>
      <h1>Usuários Cadastrados</h1>
      <p>Gestão de contas e acessos do sistema</p>
      <span class="form-intro-line" aria-hidden="true"></span>
    </header>

    <div class="form-actions" style="margin-bottom: 16px;">
      <a href="/htdocs/site_pessoal/index.php?resource=dashboard" class="btn-form-secondary">
        <i class="fa-solid fa-arrow-left"></i> Voltar
      </a>
      <a href="/htdocs/site_pessoal/index.php?resource=usuarios&action=create" class="btn-form-primary">
        <i class="fa-solid fa-user-plus"></i> Novo Usuário
      </a>
    </div>

    <?php if (empty($usuarios)): ?>
      <p>Nenhum usuário cadastrado.</p>
    <?php else: ?>
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($usuarios as $usuario): ?>
            <?php $usuarioId = $usuario->getId(); ?>
            <tr>
              <td><?= htmlspecialchars((string) ($usuarioId ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($usuario->getNomeUsuario(), ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($usuario->getEmailUser(), ENT_QUOTES, 'UTF-8') ?></td>
              <td>
                <?php if ($usuarioId !== null): ?>
                  <a href="/htdocs/site_pessoal/index.php?resource=usuarios&action=create&id=<?= (int) $usuarioId ?>"
                    class="btn-form-secondary">
                    <i class="fa-solid fa-pen"></i> Editar
                  </a>

                  <form action="/htdocs/site_pessoal/index.php?resource=usuarios&action=delete" method="POST"
                    style="display:inline;" onsubmit="return confirm('Deseja realmente excluir este usuário?');">
                    <input type="hidden" name="id" value="<?= (int) $usuarioId ?>">
                    <button type="submit" class="btn-form-secondary">
                      <i class="fa-solid fa-trash"></i> Excluir
                    </button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </main>
</body>

</html>