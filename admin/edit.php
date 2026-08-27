<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$base   = '../';
$errors = [];

$id   = $_GET['id'] ?? ($_POST['id'] ?? '');
$post = $id !== '' ? get_post_by_id($id) : null;
$isNew = !$post;

// Defaults for the form.
$form = [
    'id'        => $post['id']        ?? '',
    'title'     => $post['title']     ?? '',
    'content'   => $post['content']   ?? '',
    'excerpt'   => $post['excerpt']   ?? '',
    'tags'      => isset($post['tags']) ? implode(', ', $post['tags']) : '',
    'cover'     => $post['cover']      ?? '',
    'published' => $post['published']  ?? true,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    if (!check_csrf($_POST['csrf'] ?? '')) {
        $errors[] = 'Session expired. Please submit again.';
    }
    $form['title']     = trim($_POST['title'] ?? '');
    $form['content']   = trim($_POST['content'] ?? '');
    $form['excerpt']   = trim($_POST['excerpt'] ?? '');
    $form['tags']      = trim($_POST['tags'] ?? '');
    $form['published'] = isset($_POST['published']);
    $form['cover']     = $_POST['existing_cover'] ?? $form['cover'];

    if ($form['title'] === '')   $errors[] = 'A title is required.';
    if ($form['content'] === '') $errors[] = 'Content cannot be empty.';

    // Remove cover if requested.
    if (!empty($_POST['remove_cover'])) {
        if ($form['cover'] && strpos($form['cover'], UPLOAD_URL) === 0) {
            @unlink(__DIR__ . '/../' . $form['cover']);
        }
        $form['cover'] = '';
    }

    // Handle a new cover upload.
    if (!empty($_FILES['cover']['name']) && $_FILES['cover']['error'] !== UPLOAD_ERR_NO_FILE) {
        $up = save_upload($_FILES['cover']);
        if ($up['ok']) {
            if ($form['cover'] && strpos($form['cover'], UPLOAD_URL) === 0) {
                @unlink(__DIR__ . '/../' . $form['cover']);
            }
            $form['cover'] = $up['url'];
        } else {
            $errors[] = $up['error'];
        }
    }

    if (!$errors) {
        $tags = array_values(array_filter(array_map('trim', explode(',', $form['tags'])), fn($t) => $t !== ''));
        $now  = date('Y-m-d H:i:s');

        if ($isNew) {
            $newId = 'p' . bin2hex(random_bytes(6));
            $slug  = unique_slug(slugify($form['title']));
            $record = [
                'id'        => $newId,
                'slug'      => $slug,
                'title'     => $form['title'],
                'excerpt'   => $form['excerpt'],
                'content'   => $form['content'],
                'cover'     => $form['cover'],
                'tags'      => $tags,
                'published' => $form['published'],
                'created'   => $now,
                'updated'   => $now,
            ];
            $posts   = load_posts();
            $posts[] = $record;
            save_posts($posts);
        } else {
            $posts = load_posts();
            foreach ($posts as &$p) {
                if (($p['id'] ?? '') === $post['id']) {
                    // Keep slug stable unless the title changed.
                    if (($p['title'] ?? '') !== $form['title']) {
                        $p['slug'] = unique_slug(slugify($form['title']), $p['id']);
                    }
                    $p['title']     = $form['title'];
                    $p['excerpt']   = $form['excerpt'];
                    $p['content']   = $form['content'];
                    $p['cover']     = $form['cover'];
                    $p['tags']      = $tags;
                    $p['published'] = $form['published'];
                    $p['updated']   = $now;
                }
            }
            unset($p);
            save_posts($posts);
        }
        header('Location: index.php');
        exit;
    }
}

$page_title = ($isNew ? 'New post' : 'Edit post') . ' — ' . SITE_NAME;
$body_class = 'admin-page editor-page';
require __DIR__ . '/../includes/header.php';
?>
<section class="container editor-wrap">
  <div class="admin-top">
    <div>
      <a class="back-link" href="index.php"><?= icon('arrow-left', 16) ?> Dashboard</a>
      <h1 class="page-title"><?= $isNew ? 'Write a new post' : 'Edit post' ?></h1>
    </div>
  </div>

  <?php if ($errors): ?>
    <div class="alert alert-error"><ul><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="editor-form" id="editorForm">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= e($form['id']) ?>">
    <input type="hidden" name="existing_cover" value="<?= e($form['cover']) ?>">

    <div class="editor-grid">
      <div class="editor-main">
        <label class="field">
          <span>Title</span>
          <input type="text" name="title" class="input-title" placeholder="An unforgettable headline"
                 value="<?= e($form['title']) ?>" required>
        </label>

        <div class="field">
          <div class="editor-toolbar" id="toolbar" role="toolbar" aria-label="Formatting">
            <button type="button" data-cmd="h2"     title="Heading"><?= icon('heading', 17) ?></button>
            <button type="button" data-cmd="bold"   title="Bold"><?= icon('bold', 17) ?></button>
            <button type="button" data-cmd="italic" title="Italic"><?= icon('italic', 17) ?></button>
            <button type="button" data-cmd="link"   title="Link"><?= icon('link', 17) ?></button>
            <button type="button" data-cmd="quote"  title="Quote"><?= icon('quote', 17) ?></button>
            <button type="button" data-cmd="ul"     title="Bulleted list"><?= icon('list', 17) ?></button>
            <button type="button" data-cmd="ol"     title="Numbered list"><?= icon('list-ol', 17) ?></button>
            <button type="button" data-cmd="code"   title="Code"><?= icon('code', 17) ?></button>
            <button type="button" data-cmd="hr"     title="Divider"><?= icon('minus', 17) ?></button>
            <span class="tb-sep"></span>
            <button type="button" id="insertImage" class="tb-text" title="Insert image"><?= icon('image', 16) ?> Image</button>
            <span class="tb-flex"></span>
            <button type="button" id="previewToggle" class="tb-toggle" aria-pressed="false"><?= icon('eye', 16) ?> Preview</button>
          </div>
          <textarea name="content" id="content" class="input-content"
                    placeholder="Tell your story…  You can use the toolbar or write HTML directly."><?= e($form['content']) ?></textarea>
          <div class="content-preview prose" id="preview" hidden></div>
          <p class="field-hint">Tip: the toolbar wraps your selected text. You can also paste plain HTML.</p>
        </div>
      </div>

      <aside class="editor-side">
        <div class="side-card">
          <h3><?= icon('eye', 15) ?> Publish</h3>
          <label class="switch">
            <input type="checkbox" name="published" <?= !empty($form['published']) ? 'checked' : '' ?>>
            <span class="switch-track"><span class="switch-thumb"></span></span>
            <span class="switch-label">Visible on site</span>
          </label>
          <div class="side-actions">
            <button class="btn btn-primary btn-block" type="submit"><?= icon('check', 17) . ' ' . ($isNew ? 'Publish post' : 'Save changes') ?></button>
            <a class="btn btn-ghost btn-block" href="index.php">Cancel</a>
          </div>
        </div>

        <div class="side-card">
          <h3><?= icon('image', 15) ?> Cover image</h3>
          <div class="cover-preview" id="coverPreview">
            <?php if (!empty($form['cover'])): ?>
              <img src="../<?= e($form['cover']) ?>" alt="Cover">
            <?php else: ?>
              <div class="cover-empty">No cover yet</div>
            <?php endif; ?>
          </div>
          <label class="btn btn-ghost btn-block file-btn">
            <input type="file" name="cover" accept="image/*" id="coverInput" hidden>
            <?= icon('image', 16) ?> Choose image
          </label>
          <?php if (!empty($form['cover'])): ?>
            <label class="check-remove">
              <input type="checkbox" name="remove_cover" value="1"> Remove current cover
            </label>
          <?php endif; ?>
        </div>

        <div class="side-card">
          <h3><?= icon('tag', 15) ?> Tags</h3>
          <input type="text" name="tags" class="input" placeholder="design, life, notes"
                 value="<?= e($form['tags']) ?>">
          <p class="field-hint">Comma separated. The first tag is shown as the category.</p>
        </div>

        <div class="side-card">
          <h3><?= icon('feather', 15) ?> Excerpt <span class="opt">(optional)</span></h3>
          <textarea name="excerpt" class="input" rows="3"
                    placeholder="A short summary for cards & previews."><?= e($form['excerpt']) ?></textarea>
        </div>
      </aside>
    </div>
  </form>
</section>

<script src="../assets/js/editor.js?v=<?= @filemtime(__DIR__ . '/../assets/js/editor.js') ?: '1' ?>"></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
