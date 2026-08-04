<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

$error = '';

if (isLoggedIn()) {
    redirect(url('admin/products.php'));
}

$presetUser = DEFAULT_ADMIN_USERNAME;
$presetPass = DEFAULT_ADMIN_PASSWORD;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = t('login_error_empty');
    } elseif (attemptLogin($username, $password)) {
        redirect(url('admin/products.php'));
    } else {
        $error = t('login_error_invalid');
    }
}

// Prefill with preset credentials unless user just submitted something else
$formUser = $_POST['username'] ?? $presetUser;
$formPass = array_key_exists('password', $_POST) ? (string) $_POST['password'] : $presetPass;
?>
<!DOCTYPE html>
<html lang="<?= e(currentLang()) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e(t('login_title')) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700;1,9..40,400&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
</head>
<body class="page-auth">
  <div class="auth-lang"><?= langSwitcherHtml() ?></div>
  <main class="auth-card">
    <p class="brand-mark"><?= e(t('app_name')) ?></p>
    <h1><?= e(t('login_heading')) ?></h1>
    <p class="auth-hint"><?= e(t('login_hint')) ?></p>

    <div class="preset-box">
      <strong><?= e(t('login_preset_title')) ?></strong>
      <div class="preset-row">
        <span><?= e(t('login_preset_user')) ?>: <code><?= e($presetUser) ?></code></span>
        <span><?= e(t('login_preset_pass')) ?>: <code><?= e($presetPass) ?></code></span>
      </div>
    </div>

    <?php if ($error !== ''): ?>
      <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" class="stack-form" autocomplete="on">
      <label>
        <?= e(t('login_username')) ?>
        <input type="text" name="username" required autofocus value="<?= e($formUser) ?>">
      </label>
      <label>
        <?= e(t('login_password')) ?>
        <input type="text" name="password" required value="<?= e($formPass) ?>">
      </label>
      <button type="submit" class="btn btn-primary btn-block"><?= e(t('login_submit')) ?></button>
    </form>

    <p class="auth-footer">
      <a href="index.php"><?= e(t('login_back')) ?></a>
      · <a href="manual.php"><?= e(t('nav_manual')) ?></a>
    </p>
  </main>
  <?= siteFooterHtml() ?>
</body>
</html>
