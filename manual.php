<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="<?= e(currentLang()) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e(t('manual_title')) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700;1,9..40,400&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
</head>
<body class="page-manual">
  <header class="topbar">
    <div class="topbar-brand">
      <span class="logo-dot" aria-hidden="true"></span>
      <strong><?= e(t('app_name')) ?></strong>
    </div>
    <nav class="topbar-nav">
      <?= langSwitcherHtml() ?>
      <a href="index.php"><?= e(t('nav_scanner')) ?></a>
      <a class="is-current" href="manual.php"><?= e(t('nav_manual')) ?></a>
      <?php if ($user): ?>
        <a href="admin/products.php"><?= e(t('nav_products')) ?></a>
        <a href="logout.php"><?= e(t('nav_logout')) ?></a>
      <?php else: ?>
        <a href="login.php"><?= e(t('nav_admin')) ?></a>
      <?php endif; ?>
    </nav>
  </header>

  <div class="manual-shell">
    <aside class="manual-toc" aria-label="<?= e(t('manual_toc')) ?>">
      <h2><?= e(t('manual_toc')) ?></h2>
      <ol>
        <li><a href="#overview"><?= e(t('manual_toc_overview')) ?></a></li>
        <li><a href="#features"><?= e(t('manual_toc_features')) ?></a></li>
        <li><a href="#scan"><?= e(t('manual_toc_scan')) ?></a></li>
        <li><a href="#admin"><?= e(t('manual_toc_admin')) ?></a></li>
        <li><a href="#lang"><?= e(t('manual_toc_lang')) ?></a></li>
        <li><a href="#tips"><?= e(t('manual_toc_tips')) ?></a></li>
      </ol>
      <div class="manual-toc-actions">
        <a class="btn btn-primary" href="index.php"><?= e(t('manual_back_scan')) ?></a>
        <a class="btn btn-ghost" href="login.php"><?= e(t('manual_go_admin')) ?></a>
      </div>
    </aside>

    <main class="manual-content">
      <header class="manual-hero">
        <h1><?= e(t('manual_heading')) ?></h1>
        <p class="lede"><?= e(t('manual_lede')) ?></p>
      </header>

      <section id="overview" class="manual-section">
        <h2><?= e(t('manual_overview_title')) ?></h2>
        <p><?= e(t('manual_overview_p1')) ?></p>
        <p><?= e(t('manual_overview_p2')) ?></p>
      </section>

      <section id="features" class="manual-section">
        <h2><?= e(t('manual_features_title')) ?></h2>
        <div class="feature-grid">
          <article class="feature-preview">
            <div class="feature-visual feature-visual-scan" aria-hidden="true">
              <span class="fv-cam"></span>
              <span class="fv-line"></span>
            </div>
            <h3><?= e(t('manual_feat_scan_title')) ?></h3>
            <p><?= e(t('manual_feat_scan_desc')) ?></p>
          </article>
          <article class="feature-preview">
            <div class="feature-visual feature-visual-card" aria-hidden="true">
              <span class="fv-title"></span>
              <span class="fv-row"></span>
              <span class="fv-row short"></span>
            </div>
            <h3><?= e(t('manual_feat_result_title')) ?></h3>
            <p><?= e(t('manual_feat_result_desc')) ?></p>
          </article>
          <article class="feature-preview">
            <div class="feature-visual feature-visual-admin" aria-hidden="true">
              <span class="fv-bar"></span>
              <span class="fv-bar"></span>
              <span class="fv-bar"></span>
            </div>
            <h3><?= e(t('manual_feat_admin_title')) ?></h3>
            <p><?= e(t('manual_feat_admin_desc')) ?></p>
          </article>
          <article class="feature-preview">
            <div class="feature-visual feature-visual-lang" aria-hidden="true">
              <span class="fv-pill">中</span>
              <span class="fv-pill">EN</span>
            </div>
            <h3><?= e(t('manual_feat_lang_title')) ?></h3>
            <p><?= e(t('manual_feat_lang_desc')) ?></p>
          </article>
        </div>
      </section>

      <section id="scan" class="manual-section">
        <h2><?= e(t('manual_scan_title')) ?></h2>
        <ol class="step-list">
          <li>
            <strong><?= e(t('manual_scan_step1_title')) ?></strong>
            <p><?= e(t('manual_scan_step1_desc')) ?></p>
          </li>
          <li>
            <strong><?= e(t('manual_scan_step2_title')) ?></strong>
            <p><?= e(t('manual_scan_step2_desc')) ?></p>
          </li>
          <li>
            <strong><?= e(t('manual_scan_step3_title')) ?></strong>
            <p><?= e(t('manual_scan_step3_desc')) ?></p>
          </li>
          <li>
            <strong><?= e(t('manual_scan_step4_title')) ?></strong>
            <p><?= e(t('manual_scan_step4_desc')) ?></p>
          </li>
        </ol>
        <div class="manual-note">
          <strong><?= e(t('manual_scan_sample_title')) ?></strong>
          <p><?= e(t('manual_scan_sample_desc')) ?></p>
          <ul class="sample-codes">
            <li><code>1234567890128</code></li>
            <li><code>8901030865563</code></li>
            <li><code>4902102072618</code></li>
          </ul>
        </div>
      </section>

      <section id="admin" class="manual-section">
        <h2><?= e(t('manual_admin_title')) ?></h2>
        <div class="manual-pairs">
          <div>
            <h3><?= e(t('manual_admin_login_title')) ?></h3>
            <p><?= e(t('manual_admin_login_desc')) ?></p>
          </div>
          <div>
            <h3><?= e(t('manual_admin_add_title')) ?></h3>
            <p><?= e(t('manual_admin_add_desc')) ?></p>
          </div>
          <div>
            <h3><?= e(t('manual_admin_edit_title')) ?></h3>
            <p><?= e(t('manual_admin_edit_desc')) ?></p>
          </div>
          <div>
            <h3><?= e(t('manual_admin_search_title')) ?></h3>
            <p><?= e(t('manual_admin_search_desc')) ?></p>
          </div>
        </div>
      </section>

      <section id="lang" class="manual-section">
        <h2><?= e(t('manual_lang_title')) ?></h2>
        <p><?= e(t('manual_lang_desc')) ?></p>
      </section>

      <section id="tips" class="manual-section">
        <h2><?= e(t('manual_tips_title')) ?></h2>
        <div class="manual-pairs">
          <div>
            <h3><?= e(t('manual_tip1_title')) ?></h3>
            <p><?= e(t('manual_tip1_desc')) ?></p>
          </div>
          <div>
            <h3><?= e(t('manual_tip2_title')) ?></h3>
            <p><?= e(t('manual_tip2_desc')) ?></p>
          </div>
          <div>
            <h3><?= e(t('manual_tip3_title')) ?></h3>
            <p><?= e(t('manual_tip3_desc')) ?></p>
          </div>
          <div>
            <h3><?= e(t('manual_tip4_title')) ?></h3>
            <p><?= e(t('manual_tip4_desc')) ?></p>
          </div>
        </div>
      </section>
    </main>
  </div>

  <?= siteFooterHtml() ?>
</body>
</html>
