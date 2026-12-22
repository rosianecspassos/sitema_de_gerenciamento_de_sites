<?php
$erro = $erro ?? '';
$emailAntigo = $emailAntigo ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Painel de Gestão</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/htdocs/site_pessoal/public/css/acesso.css">
</head>

<body>
    <main class="login-page">
        <div class="login-card">
            <header class="login-header">
                <span class="login-eyebrow">ÁREA RESTRITA</span>
                <h1>Entrar no Painel</h1>
                <p>Informe seu e-mail e senha para acessar o sistema</p>
                <span class="login-line" aria-hidden="true"></span>
            </header>

            <?php if ($erro !== ''): ?>
                <div class="login-alert" role="alert">
                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                    <span><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            <?php endif; ?>

            <form action="/htdocs/site_pessoal/index.php?resource=login&action=auth" method="POST" class="login-form">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        <input type="email" id="email" name="email" placeholder="seu@email.com"
                            value="<?= htmlspecialchars($emailAntigo, ENT_QUOTES, 'UTF-8') ?>"
                            autocomplete="email" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-lock" aria-hidden="true"></i>
                        <input type="password" id="senha" name="senha" placeholder="Digite sua senha"
                            autocomplete="current-password" required>
                    </div>
                </div>

                <button type="submit" class="btn-login-primary">
                    <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Entrar
                </button>
            </form>

            <footer class="login-footer">
                <a href="/htdocs/site_pessoal/index.php?resource=perfil" class="login-back-link">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Voltar ao currículo
                </a>
            </footer>
        </div>
    </main>
</body>

</html>