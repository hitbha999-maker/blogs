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
<meta property="og:title" content="<?= e($page_title) ?>">
<meta property="og:description" content="<?= e($page_desc) ?>">
<meta property="og:type" content="website">
<link rel="icon" href="data:image/svg+xml,<?= rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" rx="22" fill="#6d28d9"/><text x="50" y="70" font-size="60" text-anchor="middle" fill="#fff" font-family="Georgia,serif">'.substr(SITE_NAME,0,1).'</text></svg>') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;1,6..72,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
<script>
/* Set theme before paint to avoid a flash of the wrong theme. */
(function () {
  try {
    var t = localStorage.getItem('theme');
    if (!t) t = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    document.documentElement.setAttribute('data-theme', t);
  } catch (e) {}
})();
</script>
</head>
<body class="<?= e($body_class) ?>">
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <a class="brand" href="<?= $base ?>index.php" aria-label="<?= e(SITE_NAME) ?> home">
      <span class="brand-mark"><?= e(substr(SITE_NAME, 0, 1)) ?></span>
      <span class="brand-name"><?= e(SITE_NAME) ?></span>
    </a>

    <nav class="site-nav" aria-label="Primary">
      <a href="<?= $base ?>index.php">Home</a>
      <a href="<?= $base ?>index.php#posts">Articles</a>
      <?php if (is_logged_in()): ?>
        <a href="<?= $base ?>admin/index.php">Dashboard</a>
      <?php endif; ?>
    </nav>

    <div class="header-actions">
      <button class="icon-btn theme-toggle" id="themeToggle" type="button"
              aria-label="Toggle dark mode" title="Toggle theme">
        <svg class="ic-sun"  viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><circle cx="12" cy="12" r="4.2"/><path d="M12 2v2.5M12 19.5V22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M2 12h2.5M19.5 12H22M4.9 19.1l1.8-1.8M17.3 6.7l1.8-1.8"/></svg>
        <svg class="ic-moon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M21 12.8A8.5 8.5 0 1 1 11.2 3a6.6 6.6 0 0 0 9.8 9.8z"/></svg>
      </button>
      <?php if (is_logged_in()): ?>
        <a class="btn btn-ghost btn-sm" href="<?= $base ?>admin/logout.php">Sign out</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<main id="main">
