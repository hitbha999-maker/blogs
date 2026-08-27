<?php
require_once __DIR__ . '/includes/functions.php';

$base  = '';
$posts = published_posts();

// Optional tag filter: index.php?tag=design
$activeTag = isset($_GET['tag']) ? trim($_GET['tag']) : '';
if ($activeTag !== '') {
    $posts = array_values(array_filter($posts, function ($p) use ($activeTag) {
        foreach ($p['tags'] ?? [] as $t) {
            if (strcasecmp($t, $activeTag) === 0) return true;
        }
        return false;
    }));
}

$featured = (!$activeTag && count($posts)) ? $posts[0] : null;
$rest     = $featured ? array_slice($posts, 1) : $posts;

$page_title = SITE_NAME . ' — ' . SITE_TAGLINE;
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="container">
    <span class="eyebrow">✦ Welcome to <?= e(SITE_NAME) ?></span>
    <h1 class="hero-title"><?= e(SITE_TAGLINE) ?></h1>
    <p class="hero-sub">A personal collection of essays, notes and stories — written and curated by <?= e(OWNER_NAME) ?>.</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="#posts">Read the latest</a>
      <?php if (!is_logged_in()): ?>
        <a class="btn btn-ghost" href="admin/login.php">Owner login</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="hero-glow" aria-hidden="true"></div>
</section>

<?php $tags = all_tags(); if ($tags): ?>
<div class="container">
  <nav class="tagbar" aria-label="Filter by tag">
    <a class="chip <?= $activeTag === '' ? 'is-active' : '' ?>" href="index.php#posts">All</a>
    <?php foreach ($tags as $tag => $count): ?>
      <a class="chip <?= strcasecmp($activeTag, $tag) === 0 ? 'is-active' : '' ?>"
         href="index.php?tag=<?= urlencode($tag) ?>#posts"><?= e($tag) ?> <span class="chip-count"><?= $count ?></span></a>
    <?php endforeach; ?>
  </nav>
</div>
<?php endif; ?>

<section class="container" id="posts">

  <?php if (!$posts): ?>
    <div class="empty-state">
      <div class="empty-emoji">✍️</div>
      <h2>No posts yet</h2>
      <p><?= $activeTag ? 'No articles tagged “' . e($activeTag) . '”.' : 'The story starts here. Sign in to publish your first article.' ?></p>
      <?php if (!is_logged_in()): ?><a class="btn btn-primary" href="admin/login.php">Get started</a><?php endif; ?>
    </div>
  <?php endif; ?>

  <?php if ($featured):
      $fslug = urlencode($featured['slug']);
      $fhref = 'post.php?slug=' . $fslug; ?>
    <a class="feature-card" href="<?= $fhref ?>">
      <div class="feature-media">
        <?php if (!empty($featured['cover'])): ?>
          <img src="<?= e($featured['cover']) ?>" alt="" loading="eager">
        <?php else: ?>
          <div class="media-fallback" style="background:<?= e(gradient_for($featured['slug'])) ?>"></div>
        <?php endif; ?>
        <span class="feature-badge">Latest</span>
      </div>
      <div class="feature-body">
        <?php if (!empty($featured['tags'][0])): ?><span class="kicker"><?= e($featured['tags'][0]) ?></span><?php endif; ?>
        <h2 class="feature-title"><?= e($featured['title']) ?></h2>
        <p class="feature-excerpt"><?= e(excerpt($featured, 220)) ?></p>
        <div class="post-meta">
          <span><?= e(OWNER_NAME) ?></span><span class="dot">·</span>
          <span><?= e(fmt_date($featured['created'])) ?></span><span class="dot">·</span>
          <span><?= e(reading_time($featured['content'] ?? '')) ?></span>
        </div>
      </div>
    </a>
  <?php endif; ?>

  <?php if ($rest): ?>
    <div class="post-grid">
      <?php foreach ($rest as $p):
          $href = 'post.php?slug=' . urlencode($p['slug']); ?>
        <article class="post-card">
          <a class="card-link" href="<?= $href ?>" aria-label="<?= e($p['title']) ?>"></a>
          <div class="card-media">
            <?php if (!empty($p['cover'])): ?>
              <img src="<?= e($p['cover']) ?>" alt="" loading="lazy">
            <?php else: ?>
              <div class="media-fallback" style="background:<?= e(gradient_for($p['slug'])) ?>"></div>
            <?php endif; ?>
          </div>
          <div class="card-body">
            <?php if (!empty($p['tags'][0])): ?><span class="kicker"><?= e($p['tags'][0]) ?></span><?php endif; ?>
            <h3 class="card-title"><?= e($p['title']) ?></h3>
            <p class="card-excerpt"><?= e(excerpt($p, 120)) ?></p>
            <div class="post-meta">
              <span><?= e(fmt_date($p['created'])) ?></span><span class="dot">·</span>
              <span><?= e(reading_time($p['content'] ?? '')) ?></span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
