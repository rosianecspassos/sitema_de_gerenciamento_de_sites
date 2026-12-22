<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | Usuários</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="/htdocs/site_pessoal/public/css/form.css">
</head>

<body>
    <?php
    $id = $id ?? ($usuario?->getId() ?? '');
    $nome_usuario = $nome_usuario ?? ($usuario?->getNomeUsuario() ?? '');
    $email = $email ?? ($usuario?->getEmailUser() ?? '');
    $isEdicao = !empty($id);
    ?>
    <main class="main-content form-page">
        <header class="form-intro">
            <span class="form-eyebrow">CADASTRAR USUÁRIOS</span>
            <h1><?= $isEdicao ? 'Editar Usuário' : 'Cadastrar Usuário' ?></h1>
            <p>Dados do usuário e informações de acesso</p>
            <span class="form-intro-line" aria-hidden="true"></span>
        </header>

        <form action="/htdocs/site_pessoal/index.php?resource=usuarios&action=store" method="POST"
            enctype="multipart/form-data" class="user-form-card">
            <?php if ($isEdicao): ?>
                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>

            <div class="form-group w-100">
                <label for="nome_usuario">Nome *</label>
                <input type="text" id="nome_usuario" name="nome_usuario"
                    value="<?= htmlspecialchars((string) $nome_usuario, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Ex: Rosiane Passos" required>
            </div> <br>

            <div class="form-grid w-100">
                <div class="form-group w-100">
                    <label for="email">E-mail *</label>
                    <input type="email" id="email" name="email"
                        value="<?= htmlspecialchars((string) $email, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="form-group w-100">
                    <label for="senha_hash">
                        <?= $isEdicao ? 'Nova senha (deixe em branco para manter)' : 'Senha *' ?>
                    </label>
                    <input type="password" id="senha_hash" name="senha_hash" minlength="8"
                        autocomplete="new-password" <?= $isEdicao ? '' : 'required' ?>>
                </div> <br>
            </div>

            <div class="form-actions">
                <a href="/htdocs/site_pessoal/index.php?resource=usuarios" class="btn-form-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Voltar
                </a>
                <button type="submit" class="btn-form-primary">
                    <i class="fa-solid fa-floppy-disk"></i> <?= $isEdicao ? 'Salvar alterações' : 'Cadastrar' ?>
                </button>
            </div>
        </form>
    </main>
</body>

</html>[cite: 3]