<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$base   = '../';
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (check_csrf($_POST['csrf'] ?? '')) {
        $id    = $_POST['id'] ?? '';
        $posts = load_posts();
        $kept  = [];
        foreach ($posts as $p) {
            if (($p['id'] ?? '') === $id) {
                if (!empty($p['cover']) && strpos($p['cover'], UPLOAD_URL) === 0) {
                    @unlink(__DIR__ . '/../' . $p['cover']);
                }
                continue;
            }
            $kept[] = $p;
        }
        save_posts($kept);
        $notice = 'Post deleted.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle') {
    if (check_csrf($_POST['csrf'] ?? '')) {
        $id    = $_POST['id'] ?? '';
        $posts = load_posts();
        foreach ($posts as &$p) {
            if (($p['id'] ?? '') === $id) { $p['published'] = empty($p['published']); }
        }
        unset($p);
        save_posts($posts);
        $notice = 'Post updated.';
    }
}

$posts      = load_posts();
$published  = array_filter($posts, fn($p) => !empty($p['published']));
$drafts     = count($posts) - count($published);

$page_title = 'Dashboard — ' . SITE_NAME;
$body_class = 'admin-page';
require __DIR__ . '/../includes/header.php';
?>
<section class="container admin-wrap">
  <div class="admin-top reveal">
    <div>
      <span class="kicker"><?= icon('grid', 14) ?> Owner area</span>
      <h1 class="page-title">Dashboard</h1>
      <p class="muted">Signed in as <strong><?= e($_SESSION['user'] ?? 'admin') ?></strong></p>
    </div>
    <a class="btn btn-primary" href="edit.php"><?= icon('plus', 18) ?> New post</a>
  </div>

  <?php if ($notice): ?><div class="alert alert-ok reveal"><?= icon('check', 16) ?> <?= e($notice) ?></div><?php endif; ?>

  <div class="stat-row reveal">
    <div class="stat">
      <span class="stat-ico"><?= icon('book', 20) ?></span>
      <div><span class="stat-num" data-count="<?= count($posts) ?>">0</span><span class="stat-label">Total posts</span></div>
    </div>
    <div class="stat">
      <span class="stat-ico ok"><?= icon('eye', 20) ?></span>
      <div><span class="stat-num" data-count="<?= count($published) ?>">0</span><span class="stat-label">Published</span></div>
    </div>
    <div class="stat">
      <span class="stat-ico muted"><?= icon('edit', 20) ?></span>
      <div><span class="stat-num" data-count="<?= $drafts ?>">0</span><span class="stat-label">Drafts</span></div>
    </div>
  </div>

  <?php if (!$posts): ?>
    <div class="empty-state reveal">
      <div class="empty-ico"><?= icon('feather', 34) ?></div>
      <h2>Write your first post</h2>
      <p>Your published articles will appear on the homepage.</p>
      <a class="btn btn-primary" href="edit.php"><?= icon('plus', 17) ?> Create a post</a>
    </div>
  <?php else: ?>
    <div class="table-card reveal">
      <table class="posts-table">
        <thead><tr><th>Title</th><th>Status</th><th>Date</th><th class="ta-right">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($posts as $p): ?>
          <tr>
            <td class="pt-title">
              <a href="../post.php?slug=<?= urlencode($p['slug']) ?>" target="_blank" rel="noopener"><?= e($p['title']) ?></a>
              <?php if (!empty($p['tags'])): ?><div class="pt-tags"><?= icon('tag', 12) ?> <?= e(implode(' · ', $p['tags'])) ?></div><?php endif; ?>
            </td>
            <td>
              <span class="pill <?= !empty($p['published']) ? 'pill-ok' : 'pill-muted' ?>">
                <span class="pill-dot"></span><?= !empty($p['published']) ? 'Published' : 'Draft' ?>
              </span>
            </td>
            <td class="muted"><?= e(fmt_date($p['created'])) ?></td>
            <td class="ta-right pt-actions">
              <form method="post" class="inline">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="toggle">
                <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                <button class="btn btn-ghost btn-xs" type="submit" title="Toggle publish">
                  <?= !empty($p['published']) ? icon('eye-off', 14) . ' Unpublish' : icon('eye', 14) . ' Publish' ?>
                </button>
              </form>
              <a class="btn btn-ghost btn-xs" href="edit.php?id=<?= urlencode($p['id']) ?>"><?= icon('edit', 14) ?> Edit</a>
              <form method="post" class="inline" onsubmit="return confirm('Delete “<?= e(addslashes($p['title'])) ?>”? This cannot be undone.');">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                <button class="btn btn-danger btn-xs" type="submit"><?= icon('trash', 14) ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
