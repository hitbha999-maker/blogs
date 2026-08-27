</main>

<footer class="site-footer">
  <div class="container footer-inner">
    <div class="footer-brand">
      <a class="brand" href="<?= $base ?>index.php">
        <span class="brand-mark"><?= e(substr(SITE_NAME, 0, 1)) ?></span>
        <span class="brand-name"><?= e(SITE_NAME) ?></span>
      </a>
      <p class="footer-tag"><?= e(SITE_TAGLINE) ?></p>
    </div>
    <div class="footer-meta">
      <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
      <span>&copy; <?= date('Y') ?> <?= e(OWNER_NAME) ?>. All rights reserved.</span>
      <?php if (!is_logged_in()): ?>
        <a class="footer-admin" href="<?= $base ?>admin/login.php">Owner login</a>
      <?php endif; ?>
    </div>
  </div>
</footer>

<script src="<?= $base ?>assets/js/main.js"></script>
</body>
</html>
