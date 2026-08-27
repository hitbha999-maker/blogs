</main>

<footer class="site-footer">
  <div class="footer-cta container">
    <div class="footer-cta-inner">
      <span class="eyebrow"><?= icon('feather', 15) ?> <?= e(SITE_NAME) ?></span>
      <h2 class="footer-cta-title">Words worth<br><span class="grad">coming back for.</span></h2>
      <a class="btn btn-primary" href="<?= $base ?>index.php#posts">Browse the archive <?= icon('arrow-right', 18) ?></a>
    </div>
  </div>

  <div class="container footer-inner">
    <div class="footer-brand">
      <a class="brand" href="<?= $base ?>index.php">
        <span class="brand-mark"><?= e(substr(SITE_NAME, 0, 1)) ?></span>
        <span class="brand-name"><?= e(SITE_NAME) ?></span>
      </a>
      <p class="footer-tag"><?= e(SITE_TAGLINE) ?></p>
    </div>

    <nav class="footer-links" aria-label="Footer">
      <a href="<?= $base ?>index.php"><?= icon('home', 15) ?> Home</a>
      <a href="<?= $base ?>index.php#posts"><?= icon('book', 15) ?> Articles</a>
      <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= icon('mail', 15) ?> Contact</a>
      <?php if (!is_logged_in()): ?>
        <a href="<?= $base ?>admin/login.php"><?= icon('lock', 15) ?> Owner login</a>
      <?php else: ?>
        <a href="<?= $base ?>admin/index.php"><?= icon('grid', 15) ?> Dashboard</a>
      <?php endif; ?>
    </nav>
  </div>

  <div class="container footer-base">
    <span>&copy; <?= date('Y') ?> <?= e(OWNER_NAME) ?>. All rights reserved.</span>
    <span class="footer-made">Crafted with care · <?= e(SITE_NAME) ?></span>
  </div>
</footer>

<button class="to-top" id="toTop" type="button" aria-label="Back to top"><?= icon('arrow-up', 20) ?></button>

<script src="<?= $base ?>assets/js/main.js?v=<?= @filemtime(__DIR__ . '/../assets/js/main.js') ?: '1' ?>"></script>
</body>
</html>
