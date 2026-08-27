<?php
require_once __DIR__ . '/includes/functions.php';

$base = '';
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
$post = $slug !== '' ? get_post($slug) : null;

if ($post && empty($post['published']) && !is_logged_in()) {
    $post = null;
}

if (!$post) {
    http_response_code(404);
    $page_title = 'Not found — ' . SITE_NAME;
    require __DIR__ . '/includes/header.php';
    echo '<section class="container"><div class="empty-state"><div class="empty-ico">' . icon('compass', 34) . '</div>'
       . '<h2>Post not found</h2><p>The article you are looking for doesn’t exist or was moved.</p>'
       . '<a class="btn btn-primary" href="index.php">Back to home ' . icon('arrow-right', 17) . '</a></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$all = published_posts();
$related = [];
foreach ($all as $p) {
    if ($p['slug'] === $post['slug']) continue;
    if (array_intersect($p['tags'] ?? [], $post['tags'] ?? [])) $related[] = $p;
}
if (!$related) {
    foreach ($all as $p) { if ($p['slug'] !== $post['slug']) $related[] = $p; }
}
$related = array_slice($related, 0, 3);

$page_title = $post['title'] . ' — ' . SITE_NAME;
$page_desc  = excerpt($post, 155);
require __DIR__ . '/includes/header.php';
?>

<article class="article">
  <div class="reading-progress" id="readProgress" aria-hidden="true"></div>

  <header class="article-head container-narrow">
    <a class="back-link" href="index.php"><?= icon('arrow-left', 16) ?> All articles</a>
    <?php if (!empty($post['tags'])): ?>
      <div class="article-tags">
        <?php foreach ($post['tags'] as $t): ?>
          <a class="chip" href="index.php?tag=<?= urlencode($t) ?>"><?= icon('tag', 13) ?> <?= e($t) ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <h1 class="article-title"><?= e($post['title']) ?></h1>
    <div class="article-meta">
      <span class="avatar" aria-hidden="true"><?= e(strtoupper(substr(OWNER_NAME, 0, 1))) ?></span>
      <div>
        <div class="article-author"><?= e(OWNER_NAME) ?></div>
        <div class="post-meta">
          <span><?= icon('calendar', 14) ?> <?= e(fmt_date($post['created'], 'F j, Y')) ?></span>
          <span><?= icon('clock', 14) ?> <?= e(reading_time($post['content'] ?? '')) ?></span>
          <?php if (empty($post['published'])): ?><span class="badge-draft"><?= icon('eye-off', 13) ?> Draft</span><?php endif; ?>
        </div>
      </div>
    </div>
  </header>

  <?php if (!empty($post['cover'])): ?>
    <figure class="article-cover container-wide reveal">
      <img src="<?= e($post['cover']) ?>" alt="<?= e($post['title']) ?>">
    </figure>
  <?php else: ?>
    <div class="container-narrow"><div class="article-rule reveal"><span style="background:<?= e(gradient_for($post['slug'])) ?>"></span></div></div>
  <?php endif; ?>

  <div class="article-body container-narrow prose">
    <?= $post['content'] ?? '' ?>
  </div>

  <footer class="article-foot container-narrow">
    <div class="foot-share">
      <span class="foot-label">Enjoyed this?</span>
      <button class="btn btn-ghost btn-sm" type="button" data-share data-title="<?= e($post['title']) ?>"><?= icon('share', 16) ?> Share</button>
      <?php if (is_logged_in()): ?>
        <a class="btn btn-ghost btn-sm" href="admin/edit.php?id=<?= urlencode($post['id']) ?>"><?= icon('edit', 16) ?> Edit</a>
      <?php endif; ?>
    </div>
    <a class="btn btn-ghost btn-sm" href="index.php"><?= icon('arrow-left', 16) ?> Back to all</a>
  </footer>
</article>

<?php if ($related): ?>
<section class="container related">
  <div class="section-head reveal">
    <div>
      <span class="kicker"><?= icon('book', 14) ?> More to read</span>
      <h2 class="section-title">Keep reading</h2>
    </div>
  </div>
  <div class="post-grid">
    <?php foreach ($related as $n => $p):
        $href = 'post.php?slug=' . urlencode($p['slug']); ?>
      <article class="post-card reveal" data-tilt>
        <a class="card-link" href="<?= $href ?>" aria-label="<?= e($p['title']) ?>"></a>
        <div class="card-media">
          <?php if (!empty($p['cover'])): ?>
            <img src="<?= e($p['cover']) ?>" alt="" loading="lazy">
          <?php else: ?>
            <div class="media-fallback" style="background:<?= e(gradient_for($p['slug'])) ?>">
              <span class="media-mono"><?= e(strtoupper(substr($p['title'], 0, 1))) ?></span>
            </div>
          <?php endif; ?>
          <span class="card-num"><?= sprintf('%02d', $n + 1) ?></span>
        </div>
        <div class="card-body">
          <?php if (!empty($p['tags'][0])): ?><span class="kicker"><?= e($p['tags'][0]) ?></span><?php endif; ?>
          <h3 class="card-title"><?= e($p['title']) ?></h3>
          <div class="card-foot">
            <span class="post-meta"><span><?= icon('calendar', 13) ?> <?= e(fmt_date($p['created'])) ?></span></span>
            <span class="card-arrow"><?= icon('arrow-up-right', 18) ?></span>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
