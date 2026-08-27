<?php
require_once __DIR__ . '/config.php';

/** Escape output for safe HTML. */
function e($str) {
    return htmlspecialchars((string)($str ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Load all posts (newest first). */
function load_posts(): array {
    if (!file_exists(DATA_FILE)) return [];
    $data = json_decode((string)file_get_contents(DATA_FILE), true);
    if (!is_array($data)) return [];
    usort($data, fn($a, $b) => strcmp($b['created'] ?? '', $a['created'] ?? ''));
    return $data;
}

/** Only posts marked published (for the public site). */
function published_posts(): array {
    return array_values(array_filter(load_posts(), fn($p) => !empty($p['published'])));
}

/** Persist the full posts array to disk. */
function save_posts(array $posts): bool {
    $dir = dirname(DATA_FILE);
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $json = json_encode(
        array_values($posts),
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    return file_put_contents(DATA_FILE, $json, LOCK_EX) !== false;
}

/** Find one post by its slug. */
function get_post(string $slug): ?array {
    foreach (load_posts() as $post) {
        if (($post['slug'] ?? '') === $slug) return $post;
    }
    return null;
}

/** Find one post by its id. */
function get_post_by_id(string $id): ?array {
    foreach (load_posts() as $post) {
        if (($post['id'] ?? '') === $id) return $post;
    }
    return null;
}

/**
 * Validate & store an uploaded image.
 * Returns ['ok'=>true,'url'=>relative-url] or ['ok'=>false,'error'=>message].
 */
function save_upload(array $file): array {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Upload failed (code ' . ($file['error'] ?? '?') . ').'];
    }
    if (($file['size'] ?? 0) > 6 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Image is too large (max 6 MB).'];
    }
    if (!is_uploaded_file($file['tmp_name'] ?? '')) {
        return ['ok' => false, 'error' => 'Invalid upload.'];
    }
    $info = @getimagesize($file['tmp_name']);
    if ($info === false) {
        return ['ok' => false, 'error' => 'That file is not a valid image.'];
    }
    $allowed = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
        IMAGETYPE_WEBP => 'webp',
    ];
    if (!isset($allowed[$info[2]])) {
        return ['ok' => false, 'error' => 'Use JPG, PNG, GIF or WEBP.'];
    }
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0775, true);
    $ext  = $allowed[$info[2]];
    $name = date('Ymd') . '-' . bin2hex(random_bytes(5)) . '.' . $ext;
    $dest = rtrim(UPLOAD_DIR, '/') . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['ok' => false, 'error' => 'Could not save the image on the server.'];
    }
    @chmod($dest, 0644);
    return ['ok' => true, 'url' => UPLOAD_URL . '/' . $name];
}

/** Turn a title into a URL-friendly slug. */
function slugify(string $text): string {
    $text = strtolower(trim($text));
    if (function_exists('iconv')) {
        $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        if ($t !== false) $text = $t;
    }
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim((string)$text, '-');
    return $text !== '' ? $text : 'post-' . time();
}

/** Ensure a slug is unique across all posts (ignoring $ignoreId). */
function unique_slug(string $slug, string $ignoreId = ''): string {
    $existing = [];
    foreach (load_posts() as $p) {
        if (($p['id'] ?? '') !== $ignoreId) $existing[] = $p['slug'] ?? '';
    }
    $base = $slug; $i = 2;
    while (in_array($slug, $existing, true)) {
        $slug = $base . '-' . $i++;
    }
    return $slug;
}

/** Short plain-text summary from HTML content. */
function excerpt(array $post, int $len = 165): string {
    if (!empty($post['excerpt'])) return $post['excerpt'];
    $text = trim(preg_replace('/\s+/', ' ', strip_tags($post['content'] ?? '')));
    if (mb_strlen($text) <= $len) return $text;
    return rtrim(mb_substr($text, 0, $len), " .,;:") . '…';
}

/** Estimated reading time. */
function reading_time(string $html): string {
    $words = max(1, str_word_count(strip_tags($html)));
    return max(1, (int)ceil($words / 200)) . ' min read';
}

/** Human friendly date. */
function fmt_date(?string $date, string $format = 'M j, Y'): string {
    if (!$date) return '';
    $ts = strtotime($date);
    return $ts ? date($format, $ts) : '';
}

/** All tags used across published posts, with counts. */
function all_tags(): array {
    $tags = [];
    foreach (published_posts() as $p) {
        foreach ($p['tags'] ?? [] as $t) {
            $t = trim($t);
            if ($t === '') continue;
            $tags[$t] = ($tags[$t] ?? 0) + 1;
        }
    }
    ksort($tags, SORT_NATURAL | SORT_FLAG_CASE);
    return $tags;
}

/** Deterministic, on-brand gradient for a post cover placeholder. */
function gradient_for(string $seed): string {
    // A curated palette of refined, muted gradients (no garish colors).
    $palette = [
        ['#7c3aed', '#4f46e5'], // violet → indigo
        ['#8b5cf6', '#6d28d9'], // lilac → violet
        ['#6366f1', '#0ea5b7'], // indigo → teal
        ['#a855f7', '#6d28d9'], // orchid → violet
        ['#4f46e5', '#0f766e'], // indigo → deep teal
        ['#db2777', '#7c3aed'], // rose → violet
        ['#0ea5e9', '#4f46e5'], // sky → indigo
        ['#f59e0b', '#db2777'], // amber → rose
    ];
    $pair = $palette[abs(crc32($seed)) % count($palette)];
    return "linear-gradient(135deg, {$pair[0]}, {$pair[1]})";
}

/** True if the owner is logged in. */
function is_logged_in(): bool {
    return !empty($_SESSION['logged_in']);
}

/** Guard an admin page — redirect to login if not authenticated. */
function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/** Generate / fetch a CSRF token for forms. */
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Validate a submitted CSRF token. */
function check_csrf(?string $token): bool {
    return !empty($token) && !empty($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $token);
}
