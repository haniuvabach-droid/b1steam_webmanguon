<?php
/**
 * B1sTeam WebMaNguon V4 — Head Include
 * Phát Triển Bởi: Nguyễn Hoàng Bách | 083.3399.553 | B1sTeam
 */

// Only load DB if not already loaded
function ExcludedDatabase(): bool {
    $a = ['profile/', 'user/', 'view-code/', 'post/', 't/'];
    foreach ($a as $b) {
        if (!preg_match("~^/{$b}~", $_SERVER['REQUEST_URI'])) return true;
    }
    return false;
}
if (ExcludedDatabase()) {
    require_once($_SERVER['DOCUMENT_ROOT'] . '/config/Database.php');
}
?>
<!DOCTYPE html>
<html lang="vi-VN" data-theme="<?= ($TD->Setting('skin-theme') === 'dark' || empty($TD->Setting('skin-theme'))) ? 'dark' : 'light' ?>">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, viewport-fit=cover">
  <meta name="robots" content="index,follow,max-image-preview:large">
  <meta name="theme-color" content="#0a0c10">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

  <!-- SEO -->
  <title><?= $options_header['title'] ?? $TD->Setting('title') ?></title>
  <meta name="description" content="<?= $options_header['description'] ?? $TD->Setting('description') ?>">
  <meta name="keywords" content="<?= $options_header['keywords'] ?? $TD->Setting('keywords') ?>">
  <meta name="author" content="<?= $TD->Setting('author') ?>">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= $databaseWs->getFullURL() ?>">
  <meta property="og:title" content="<?= $options_header['title'] ?? $TD->Setting('title') ?>">
  <meta property="og:description" content="<?= $options_header['description'] ?? $TD->Setting('description') ?>">
  <meta property="og:image" content="<?= $options_header['og:image'] ?? ($TD->Setting('og:image') ?: '/' . __IMG__ . '/banner.png') ?>">
  <meta property="og:locale" content="vi_VN">
  <meta property="og:site_name" content="<?= $TD->Setting('name-site') ?>">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= $options_header['title'] ?? $TD->Setting('title') ?>">
  <meta name="twitter:description" content="<?= $options_header['description'] ?? $TD->Setting('description') ?>">
  <meta name="twitter:image" content="<?= $options_header['og:image'] ?? '/' . __IMG__ . '/banner.png' ?>">

  <!-- Canonical -->
  <link rel="canonical" href="https://<?= $domain ?>">

  <!-- Favicon -->
  <link rel="shortcut icon" href="/<?= __IMG__ ?>/favicon.png" type="image/png">
  <link rel="icon" href="/<?= __IMG__ ?>/favicon.png" type="image/png">
  <link rel="apple-touch-icon" href="/<?= __IMG__ ?>/favicon.png">

  <!-- Fonts: Inter + Be Vietnam Pro + JetBrains Mono -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">

  <!-- Icons: Remix Icons -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.min.css" rel="stylesheet">

  <!-- Core Styles V4 -->
  <link rel="stylesheet" href="/<?= __CSS__ ?>/v4.css?v=<?= B1S_V4 ?>">
  <!-- Font Awesome (legacy support) -->
  <link rel="stylesheet" href="/<?= __CSS__ ?>/font-awesome.min.css">
  <!-- Swiper -->
  <link rel="stylesheet" href="/<?= __LIBRARY__ ?>/swiper@11.1.1/swiper.min.css">
  <!-- Custom overrides -->
  <link rel="stylesheet" href="/<?= __CSS__ ?>/custom.css?v=<?= $TD->Setting('cache') ?>">

  <!-- Performance: DNS prefetch -->
  <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
  <link rel="dns-prefetch" href="//challenges.cloudflare.com">
  <link rel="dns-prefetch" href="//fonts.googleapis.com">

  <!-- B1sTeam V4 Config -->
  <script>
    window.__B1S__ = {
      version:      '<?= B1S_V4 ?>',
      author:       'B1sTeam | Nguyễn Hoàng Bách',
      uri:          '/public/src/vtd',
      ajax_user:    '/ajax/users/global.users',
      ajax_admin:   '/ajax/admin/global.admin',
      site_name:    '<?= $TD->Setting('name-site') ?>',
      csrf:         '<?= B1sSecurity::generateCSRF() ?>',
      cf_turnstile: '<?= $TD->Setting('cf-turnstile-key') ?>',
      pqc_enabled:  <?= $TD->Setting('pqc-enabled') ? 'true' : 'false' ?>,
      is_login:     <?= $isLogin->TD($taikhoan, $user) ? 'true' : 'false' ?>,
      username:     '<?= THANHDIEU($taikhoan ?? '') ?>',
      theme:        '<?= $TD->Setting('skin-theme') ?: 'dark' ?>',
      sign_type:    'modal',
      signin_url:   '/user-sign?tab=signin',
      signup_url:   '/user-sign?tab=signup',
      imgbox:       true,
      upload_img_size: 15,
      ver:          '<?= $TD->Setting('cache') ?>',
    };
    // PQC Timer start
    window.__B1S_PAGE_START__ = performance.now();
  </script>
</head>
<body class="b1s-body <?= isMobile() ? 'is-mobile' : 'is-desktop' ?> theme-<?= $TD->Setting('skin-theme') ?: 'dark' ?>">

<!-- Page progress bar -->
<div class="b1s-progress-bar" id="b1s-progress" role="progressbar" aria-valuemin="0" aria-valuemax="100"></div>

<!-- Toast container -->
<div class="b1s-toast-container" id="b1s-toasts" aria-live="polite" aria-atomic="true"></div>
