<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
requireLogin();
$user = currentUser();

$jsKeys = [
    'admin_loading', 'admin_empty', 'admin_failed_load', 'admin_network_error',
    'admin_add', 'admin_edit', 'admin_edit_btn', 'admin_delete_btn',
    'admin_confirm_delete', 'admin_cannot_open', 'admin_save_failed', 'admin_saved',
    'admin_delete_failed', 'admin_deleted', 'status_active', 'status_inactive',
];
?>
<!DOCTYPE html>
<html lang="<?= e(currentLang()) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e(t('admin_title')) ?></title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700;1,9..40,400&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
  <?= i18nScript($jsKeys) ?>
  <script src="../assets/js/admin.js" defer></script>
</head>
<body class="page-admin">
  <header class="topbar">
    <div class="topbar-brand">
      <span class="logo-dot" aria-hidden="true"></span>
      <strong><?= e(t('app_name')) ?></strong>
    </div>
    <nav class="topbar-nav">
      <?= langSwitcherHtml() ?>
      <a href="../index.php"><?= e(t('nav_scanner')) ?></a>
      <a href="../manual.php"><?= e(t('nav_manual')) ?></a>
      <a class="is-current" href="products.php"><?= e(t('nav_products')) ?></a>
      <span class="nav-user"><?= e($user['display_name'] ?: $user['username']) ?></span>
      <a href="../logout.php"><?= e(t('nav_logout')) ?></a>
    </nav>
  </header>

  <main class="admin-layout">
    <section class="admin-toolbar">
      <div>
        <h1><?= e(t('admin_heading')) ?></h1>
        <p class="lede"><?= e(t('admin_lede')) ?></p>
      </div>
      <div class="toolbar-actions">
        <input type="search" id="searchInput" placeholder="<?= e(t('admin_search_placeholder')) ?>">
        <button type="button" id="btnNew" class="btn btn-primary"><?= e(t('admin_add')) ?></button>
      </div>
    </section>

    <div id="adminAlert" class="alert hidden" role="status"></div>

    <div class="table-wrap">
      <table class="data-table" id="productsTable">
        <thead>
          <tr>
            <th><?= e(t('admin_th_barcode')) ?></th>
            <th><?= e(t('admin_th_name')) ?></th>
            <th><?= e(t('admin_th_category')) ?></th>
            <th><?= e(t('admin_th_price')) ?></th>
            <th><?= e(t('admin_th_stock')) ?></th>
            <th><?= e(t('admin_th_status')) ?></th>
            <th></th>
          </tr>
        </thead>
        <tbody id="productsBody">
          <tr><td colspan="7" class="muted"><?= e(t('admin_loading')) ?></td></tr>
        </tbody>
      </table>
    </div>
  </main>

  <dialog id="productDialog" class="modal">
    <form id="productForm" method="dialog" class="stack-form">
      <h2 id="dialogTitle"><?= e(t('admin_add')) ?></h2>
      <input type="hidden" id="productId" name="id" value="">

      <label>
        <?= e(t('admin_field_barcode')) ?>
        <input type="text" id="fBarcode" name="barcode" required>
      </label>
      <label>
        <?= e(t('admin_field_name')) ?>
        <input type="text" id="fName" name="name" required>
      </label>
      <label>
        <?= e(t('admin_field_category')) ?>
        <input type="text" id="fCategory" name="category">
      </label>
      <div class="form-grid">
        <label>
          <?= e(t('admin_field_price')) ?>
          <input type="number" id="fPrice" name="price" min="0" step="0.01" value="0">
        </label>
        <label>
          <?= e(t('admin_field_stock')) ?>
          <input type="number" id="fStock" name="stock" min="0" step="1" value="0">
        </label>
      </div>
      <label>
        <?= e(t('admin_field_image')) ?>
        <input type="url" id="fImage" name="image_url" placeholder="https://…">
      </label>
      <label>
        <?= e(t('admin_field_description')) ?>
        <textarea id="fDescription" name="description" rows="3"></textarea>
      </label>
      <label>
        <?= e(t('admin_field_status')) ?>
        <select id="fStatus" name="status">
          <option value="active"><?= e(t('status_active')) ?></option>
          <option value="inactive"><?= e(t('status_inactive')) ?></option>
        </select>
      </label>

      <div class="modal-actions">
        <button type="button" class="btn btn-ghost" id="btnCancel"><?= e(t('admin_cancel')) ?></button>
        <button type="submit" class="btn btn-primary"><?= e(t('admin_save')) ?></button>
      </div>
    </form>
  </dialog>

  <?= siteFooterHtml() ?>
</body>
</html>
