<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$base   = '../';
$notice = '';

// Handle delete (POST + CSRF).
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

// Toggle publish state.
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

$posts     = load_posts();
$published  = array_filter($posts, fn($p) => !empty($p['published']));
$drafts     = count($posts) - count($published);

$page_title = 'Dashboard — ' . SITE_NAME;
$body_class = 'admin-page';
require __DIR__ . '/../includes/header.php';
?>
<section class="container admin-wrap">
  <div class="admin-top">
    <div>
      <h1 class="page-title">Dashboard</h1>
      <p class="muted">Signed in as <strong><?= e($_SESSION['user'] ?? 'admin') ?></strong></p>
    </div>
    <a class="btn btn-primary" href="edit.php">＋ New post</a>
  </div>

  <?php if ($notice): ?><div class="alert alert-ok"><?= e($notice) ?></div><?php endif; ?>

  <div class="stat-row">
    <div class="stat"><span class="stat-num"><?= count($posts) ?></span><span class="stat-label">Total posts</span></div>
    <div class="stat"><span class="stat-num"><?= count($published) ?></span><span class="stat-label">Published</span></div>
    <div class="stat"><span class="stat-num"><?= $drafts ?></span><span class="stat-label">Drafts</span></div>
  </div>

  <?php if (!$posts): ?>
    <div class="empty-state">
      <div class="empty-emoji">🪄</div>
      <h2>Write your first post</h2>
      <p>Your published articles will appear on the homepage.</p>
      <a class="btn btn-primary" href="edit.php">Create a post</a>
    </div>
  <?php else: ?>
    <div class="table-card">
      <table class="posts-table">
        <thead><tr><th>Title</th><th>Status</th><th>Date</th><th class="ta-right">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($posts as $p): ?>
          <tr>
            <td class="pt-title">
              <a href="../post.php?slug=<?= urlencode($p['slug']) ?>" target="_blank" rel="noopener"><?= e($p['title']) ?></a>
              <?php if (!empty($p['tags'])): ?><div class="pt-tags"><?= e(implode(' · ', $p['tags'])) ?></div><?php endif; ?>
            </td>
            <td>
              <span class="pill <?= !empty($p['published']) ? 'pill-ok' : 'pill-muted' ?>">
                <?= !empty($p['published']) ? 'Published' : 'Draft' ?>
              </span>
            </td>
            <td class="muted"><?= e(fmt_date($p['created'])) ?></td>
            <td class="ta-right pt-actions">
              <form method="post" class="inline">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="toggle">
                <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                <button class="btn btn-ghost btn-xs" type="submit" title="Toggle publish">
                  <?= !empty($p['published']) ? 'Unpublish' : 'Publish' ?>
                </button>
              </form>
              <a class="btn btn-ghost btn-xs" href="edit.php?id=<?= urlencode($p['id']) ?>">Edit</a>
              <form method="post" class="inline" onsubmit="return confirm('Delete “<?= e(addslashes($p['title'])) ?>”? This cannot be undone.');">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                <button class="btn btn-danger btn-xs" type="submit">Delete</button>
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
