<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$user = currentUser();

$jsKeys = [
    'js_enter_barcode', 'js_looking_up', 'js_found', 'js_not_found', 'js_network_error',
    'js_scanner_load_fail', 'js_camera_ready', 'js_camera_denied', 'js_camera_stopped',
    'no_description', 'status_active', 'status_inactive', 'status_waiting',
];
?>
<!DOCTYPE html>
<html lang="<?= e(currentLang()) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e(t('scan_title')) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700;1,9..40,400&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
  <?= i18nScript($jsKeys) ?>
  <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js" defer></script>
  <script src="assets/js/scanner.js" defer></script>
</head>
<body class="page-scan">
  <header class="topbar">
    <div class="topbar-brand">
      <span class="logo-dot" aria-hidden="true"></span>
      <strong><?= e(t('app_name')) ?></strong>
    </div>
    <nav class="topbar-nav">
      <?= langSwitcherHtml() ?>
      <a class="is-current" href="index.php"><?= e(t('nav_scanner')) ?></a>
      <a href="manual.php"><?= e(t('nav_manual')) ?></a>
      <?php if ($user): ?>
        <a href="admin/products.php"><?= e(t('nav_products')) ?></a>
        <a href="logout.php"><?= e(t('nav_logout')) ?></a>
      <?php else: ?>
        <a href="login.php"><?= e(t('nav_admin')) ?></a>
      <?php endif; ?>
    </nav>
  </header>

  <main class="scan-layout">
    <section class="scan-hero">
      <h1><?= e(t('scan_heading')) ?></h1>
      <p class="lede"><?= e(t('scan_lede')) ?></p>

      <div class="scan-panel">
        <div id="reader" class="reader" aria-label="<?= e(t('scan_camera_aria')) ?>"></div>
        <div class="scan-controls">
          <button type="button" id="btnStart" class="btn btn-primary"><?= e(t('btn_start_camera')) ?></button>
          <button type="button" id="btnStop" class="btn btn-ghost" disabled><?= e(t('btn_stop_camera')) ?></button>
        </div>

        <form id="manualForm" class="manual-form" autocomplete="off">
          <label for="barcodeInput"><?= e(t('label_barcode')) ?></label>
          <div class="input-row">
            <input type="text" id="barcodeInput" name="barcode" placeholder="<?= e(t('placeholder_barcode')) ?>" inputmode="numeric" autofocus>
            <button type="submit" class="btn btn-primary"><?= e(t('btn_lookup')) ?></button>
          </div>
        </form>
      </div>
    </section>

    <section class="result-panel" aria-live="polite">
      <div id="statusBox" class="status-box idle">
        <?= e(t('status_waiting')) ?>
      </div>
      <article id="productCard" class="product-card hidden">
        <header class="product-card-head">
          <h2 id="productName">—</h2>
          <span id="productStatus" class="badge"><?= e(t('status_active')) ?></span>
        </header>
        <dl class="product-meta">
          <div>
            <dt><?= e(t('label_barcode')) ?></dt>
            <dd id="productBarcode">—</dd>
          </div>
          <div>
            <dt><?= e(t('label_category')) ?></dt>
            <dd id="productCategory">—</dd>
          </div>
          <div>
            <dt><?= e(t('label_price')) ?></dt>
            <dd id="productPrice">—</dd>
          </div>
          <div>
            <dt><?= e(t('label_stock')) ?></dt>
            <dd id="productStock">—</dd>
          </div>
        </dl>
        <p id="productDescription" class="product-desc"></p>
      </article>
    </section>
  </main>

  <?= siteFooterHtml(
      '<span>' . e(t('footer_try_sample')) . ' <button type="button" class="linkish" data-demo="1234567890128">1234567890128</button></span>'
      . ' · <a href="manual.php">' . e(t('nav_manual')) . '</a>'
  ) ?>
</body>
</html>
