<?php
require_once __DIR__ . '/../includes/functions.php';

$base  = '../';
$error = '';

if (is_logged_in()) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf'] ?? '')) {
        $error = 'Session expired. Please try again.';
    } else {
        $user = trim($_POST['username'] ?? '');
        $pass = (string)($_POST['password'] ?? '');
        if (hash_equals(ADMIN_USERNAME, $user) && password_verify($pass, ADMIN_PASSWORD_HASH)) {
            session_regenerate_id(true);
            $_SESSION['logged_in'] = true;
            $_SESSION['user']      = $user;
            header('Location: index.php');
            exit;
        }
        $error = 'Incorrect username or password.';
        usleep(400000);
    }
}

$page_title = 'Owner login — ' . SITE_NAME;
$body_class = 'auth-page';
require __DIR__ . '/../includes/header.php';
?>
<section class="container auth-wrap">
  <div class="auth-aurora" aria-hidden="true"><span class="orb orb-1"></span><span class="orb orb-2"></span></div>
  <div class="auth-card reveal">
    <div class="auth-head">
      <span class="brand-mark lg"><?= e(substr(SITE_NAME, 0, 1)) ?></span>
      <h1>Welcome back</h1>
      <p>Sign in to manage <?= e(SITE_NAME) ?>.</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= icon('eye-off', 16) ?> <?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form" autocomplete="off">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <label class="field">
        <span><?= icon('user', 15) ?> Username</span>
        <input type="text" name="username" required autofocus value="<?= e($_POST['username'] ?? '') ?>">
      </label>
      <label class="field">
        <span><?= icon('lock', 15) ?> Password</span>
        <span class="input-wrap">
          <input type="password" name="password" id="pw" required>
          <button type="button" class="pw-toggle" data-pw-toggle="pw" aria-label="Show password"><?= icon('eye', 18) ?></button>
        </span>
      </label>
      <button class="btn btn-primary btn-block" type="submit">Sign in <?= icon('arrow-right', 17) ?></button>
    </form>

    <p class="auth-hint">Default: <code>admin</code> / <code>admin123</code> — change it in <code>includes/config.php</code>.</p>
    <a class="auth-back" href="../index.php"><?= icon('arrow-left', 15) ?> Back to site</a>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
