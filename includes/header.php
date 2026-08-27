<?php
require_once __DIR__ . '/functions.php';
/**
 * Expected before include:
 *   $base       relative path to site root ('' for root pages, '../' for admin)
 *   $page_title (optional) title override
 *   $page_desc  (optional) meta description
 *   $body_class (optional) extra class on <body>
 */
$base       = $base       ?? '';
$page_title = $page_title ?? SITE_NAME;
$page_desc  = $page_desc  ?? SITE_TAGLINE;
$body_class = $body_class ?? '';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<meta name="color-scheme" content="light dark">
<meta name="theme-color" content="#0a0a0f">
<meta property="og:title" content="<?= e($page_title) ?>">
<meta property="og:description" content="<?= e($page_desc) ?>">
<meta property="og:type" content="website">
<link rel="icon" href="data:image/svg+xml,<?= rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#8b5cf6"/><stop offset="1" stop-color="#e0489e"/></linearGradient></defs><rect width="100" height="100" rx="24" fill="url(#g)"/><text x="50" y="71" font-size="60" text-anchor="middle" fill="#fff" font-family="Georgia,serif" font-style="italic">'.substr(SITE_NAME,0,1).'</text></svg>') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Newsreader:ital,opsz,wght@0,6..72,300;0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?>assets/css/style.css?v=<?= @filemtime(__DIR__ . '/../assets/css/style.css') ?: '1' ?>">
<script>
/* Set theme + js flag before paint to avoid flashes. */
(function () {
  var r = document.documentElement;
  r.classList.add('js');
  try {
    var t = localStorage.getItem('theme');
    if (!t) t = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    r.setAttribute('data-theme', t);
  } catch (e) {}
})();
</script>
</head>
<body class="<?= e($body_class) ?>">
<a class="skip-link" href="#main">Skip to content</a>
<div class="page-ambient" aria-hidden="true"></div>
<div class="grain" aria-hidden="true"></div>
<div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <a class="brand" href="<?= $base ?>index.php" aria-label="<?= e(SITE_NAME) ?> home">
      <span class="brand-mark"><?= e(substr(SITE_NAME, 0, 1)) ?></span>
      <span class="brand-name"><?= e(SITE_NAME) ?></span>
    </a>

    <nav class="site-nav" id="siteNav" aria-label="Primary">
      <a href="<?= $base ?>index.php"><?= icon('home', 17) ?><span>Home</span></a>
      <a href="<?= $base ?>index.php#posts"><?= icon('book', 17) ?><span>Articles</span></a>
      <?php if (is_logged_in()): ?>
        <a href="<?= $base ?>admin/index.php"><?= icon('grid', 17) ?><span>Dashboard</span></a>
      <?php endif; ?>
    </nav>

    <div class="header-actions">
      <button class="icon-btn theme-toggle" id="themeToggle" type="button"
              aria-label="Toggle dark mode" title="Toggle theme">
        <span class="toggle-track">
          <?= icon('sun', 18, 'ic-sun') ?>
          <?= icon('moon', 18, 'ic-moon') ?>
        </span>
      </button>
      <?php if (is_logged_in()): ?>
        <a class="btn btn-ghost btn-sm hide-sm" href="<?= $base ?>admin/logout.php"><?= icon('log-out', 16) ?><span>Sign out</span></a>
      <?php endif; ?>
      <button class="icon-btn nav-toggle" id="navToggle" type="button" aria-label="Menu" aria-expanded="false">
        <?= icon('menu', 20, 'ic-menu') ?>
        <?= icon('x', 20, 'ic-close') ?>
      </button>
    </div>
  </div>
</header>

<main id="main">
