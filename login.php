<?php
declare(strict_types=1);

require_once __DIR__ . '/php/auth.php';
require_once __DIR__ . '/php/csrf.php';
require_once __DIR__ . '/php/funcoes.php';

if (estaLogado()) {
    redirecionar('admin.php');
}

$erro = null;
$usuarioInformado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarioInformado = trim((string) ($_POST['usuario'] ?? ''));
    $senha = (string) ($_POST['senha'] ?? '');

    if (validarCsrf($_POST['csrf_token'] ?? null)) {
        try {
            if (fazerLogin($usuarioInformado, $senha)) {
                redirecionar('admin.php');
            }
        } catch (Throwable $erroInterno) {
            error_log('Falha no login administrativo: ' . $erroInterno->getMessage());
        }
    }

    $erro = 'Usuário ou senha inválidos.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>Login Administrativo | Jota Imóveis</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="icon" type="image/png" href="assets/icons/favicon.png">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
  <main class="login-shell">
    <section class="login-card" aria-labelledby="login-title">
      <a href="index.php" class="login-logo" aria-label="Jota Imóveis - Página inicial">
        <span class="brand-logo-mark" aria-hidden="true"><img src="assets/images/logo-light.png" alt=""></span>
        <span class="logo-text">Jota <span>Imóveis</span></span>
      </a>

      <div class="login-heading">
        <span class="section-tag">Área restrita</span>
        <h1 id="login-title">Painel Administrativo</h1>
        <p>Entre com suas credenciais para acessar o painel.</p>
      </div>

      <?php if ($erro !== null): ?>
        <div class="login-alert" role="alert">
          <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
          <span><?= e($erro) ?></span>
        </div>
      <?php endif; ?>

      <form method="post" action="login.php" class="login-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <div class="form-group">
          <label for="usuario">Usuário</label>
          <div class="login-input-wrap">
            <i class="fa-solid fa-user" aria-hidden="true"></i>
            <input type="text" id="usuario" name="usuario" value="<?= e($usuarioInformado) ?>" maxlength="80" autocomplete="username" required autofocus>
          </div>
        </div>

        <div class="form-group">
          <label for="senha">Senha</label>
          <div class="login-input-wrap">
            <i class="fa-solid fa-lock" aria-hidden="true"></i>
            <input type="password" id="senha" name="senha" autocomplete="current-password" required>
          </div>
        </div>

        <button type="submit" class="btn btn-primary login-submit">
          Entrar <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </button>
      </form>

      <a href="index.php" class="login-back"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Voltar ao site</a>
    </section>
  </main>
</body>
</html>
