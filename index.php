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
$tags     = all_tags();

$page_title = SITE_NAME . ' — ' . SITE_TAGLINE;
require __DIR__ . '/includes/header.php';
?>

<section class="hero" id="hero" data-spotlight>
  <div class="hero-bg" aria-hidden="true">
    <span class="orb orb-1"></span>
    <span class="orb orb-2"></span>
    <span class="orb orb-3"></span>
    <div class="hero-spot"></div>
    <div class="hero-veil"></div>
  </div>

  <div class="container hero-inner">
    <span class="eyebrow reveal"><span class="pulse"></span><?= icon('sparkle', 14) ?> Welcome to <?= e(SITE_NAME) ?></span>

    <h1 class="hero-title">
      <?php
      $words = preg_split('/\s+/', trim(SITE_TAGLINE));
      $last  = count($words) - 1;
      foreach ($words as $i => $w):
          $cls = ($i >= $last) ? 'w grad' : 'w'; ?>
        <span class="<?= $cls ?>" style="--i:<?= $i ?>"><?= e($w) ?></span>
      <?php endforeach; ?>
    </h1>

    <p class="hero-sub reveal">A personal collection of essays, notes and stories — written and curated by <?= e(OWNER_NAME) ?>.</p>

    <div class="hero-actions reveal">
      <a class="btn btn-primary btn-lg" href="#posts">Read the latest <?= icon('arrow-right', 18) ?></a>
      <?php if (!is_logged_in()): ?>
        <a class="btn btn-ghost btn-lg" href="admin/login.php"><?= icon('lock', 17) ?> Owner login</a>
      <?php endif; ?>
    </div>

    <div class="hero-stats reveal">
      <div class="hstat"><span class="hstat-num" data-count="<?= count(published_posts()) ?>">0</span><span class="hstat-label">Articles</span></div>
      <div class="hstat-div"></div>
      <div class="hstat"><span class="hstat-num" data-count="<?= max(1, count($tags)) ?>">0</span><span class="hstat-label">Topics</span></div>
      <div class="hstat-div"></div>
      <div class="hstat"><span class="hstat-num">∞</span><span class="hstat-label">Curiosity</span></div>
    </div>
  </div>

  <a href="#posts" class="scroll-cue" aria-label="Scroll to articles"><span></span></a>
</section>

<?php if ($tags): ?>
<div class="container">
  <nav class="tagbar reveal" aria-label="Filter by tag">
    <a class="chip <?= $activeTag === '' ? 'is-active' : '' ?>" href="index.php#posts"><?= icon('grid', 15) ?> All</a>
    <?php foreach ($tags as $tag => $count): ?>
      <a class="chip <?= strcasecmp($activeTag, $tag) === 0 ? 'is-active' : '' ?>"
         href="index.php?tag=<?= urlencode($tag) ?>#posts"><?= icon('tag', 14) ?> <?= e($tag) ?> <span class="chip-count"><?= $count ?></span></a>
    <?php endforeach; ?>
  </nav>
</div>
<?php endif; ?>

<section class="container" id="posts">

  <div class="section-head reveal">
    <div>
      <span class="kicker"><?= icon('compass', 14) ?> The archive</span>
      <h2 class="section-title"><?= $activeTag ? 'Tagged “' . e($activeTag) . '”' : 'Latest writing' ?></h2>
    </div>
    <?php if ($activeTag): ?><a class="btn btn-ghost btn-sm" href="index.php#posts"><?= icon('arrow-left', 16) ?> All articles</a><?php endif; ?>
  </div>

  <?php if (!$posts): ?>
    <div class="empty-state reveal">
      <div class="empty-ico"><?= icon('feather', 34) ?></div>
      <h2>No posts yet</h2>
      <p><?= $activeTag ? 'No articles tagged “' . e($activeTag) . '”.' : 'The story starts here. Sign in to publish your first article.' ?></p>
      <?php if (!is_logged_in()): ?><a class="btn btn-primary" href="admin/login.php">Get started <?= icon('arrow-right', 17) ?></a><?php endif; ?>
    </div>
  <?php endif; ?>

  <?php if ($featured):
      $fhref = 'post.php?slug=' . urlencode($featured['slug']); ?>
    <a class="feature-card reveal" href="<?= $fhref ?>">
      <div class="feature-media">
        <?php if (!empty($featured['cover'])): ?>
          <img src="<?= e($featured['cover']) ?>" alt="" loading="eager">
        <?php else: ?>
          <div class="media-fallback" style="background:<?= e(gradient_for($featured['slug'])) ?>">
            <span class="media-mono"><?= e(strtoupper(substr($featured['title'], 0, 1))) ?></span>
          </div>
        <?php endif; ?>
        <span class="feature-badge"><?= icon('star', 13) ?> Featured</span>
      </div>
      <div class="feature-body">
        <?php if (!empty($featured['tags'][0])): ?><span class="kicker"><?= icon('tag', 13) ?> <?= e($featured['tags'][0]) ?></span><?php endif; ?>
        <h2 class="feature-title"><?= e($featured['title']) ?></h2>
        <p class="feature-excerpt"><?= e(excerpt($featured, 220)) ?></p>
        <div class="post-meta">
          <span><?= icon('user', 14) ?> <?= e(OWNER_NAME) ?></span>
          <span><?= icon('calendar', 14) ?> <?= e(fmt_date($featured['created'])) ?></span>
          <span><?= icon('clock', 14) ?> <?= e(reading_time($featured['content'] ?? '')) ?></span>
        </div>
        <span class="feature-more">Read article <?= icon('arrow-right', 17) ?></span>
      </div>
    </a>
  <?php endif; ?>

  <?php if ($rest): ?>
    <div class="post-grid">
      <?php foreach ($rest as $n => $p):
          $href = 'post.php?slug=' . urlencode($p['slug']); ?>
        <article class="post-card reveal" data-tilt style="--d:<?= ($n % 3) * 80 ?>ms">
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
            <p class="card-excerpt"><?= e(excerpt($p, 118)) ?></p>
            <div class="card-foot">
              <span class="post-meta"><span><?= icon('clock', 13) ?> <?= e(reading_time($p['content'] ?? '')) ?></span></span>
              <span class="card-arrow"><?= icon('arrow-up-right', 18) ?></span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
