<?php
require_once __DIR__ . '/config.php';

/** Escape output for safe HTML. */
function e($str) {
    return htmlspecialchars((string)($str ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Inline SVG icon (feather-style stroke icons). Inherits currentColor.
 * Usage: echo icon('arrow-right');  echo icon('clock', 16);
 */
function icon(string $name, int $size = 20, string $extraClass = ''): string {
    static $paths = [
        'sun'          => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        'moon'         => '<path d="M21 12.8A8.5 8.5 0 1 1 11.2 3a6.6 6.6 0 0 0 9.8 9.8z"/>',
        'arrow-right'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'arrow-left'   => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
        'arrow-up-right' => '<path d="M7 17 17 7M8 7h9v9"/>',
        'arrow-up'     => '<path d="M12 19V5M6 11l6-6 6 6"/>',
        'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
        'clock'        => '<circle cx="12" cy="12" r="9"/><path d="M12 7.5V12l3 2"/>',
        'calendar'     => '<rect x="3" y="4.5" width="18" height="16" rx="2.5"/><path d="M3 9.5h18M8 2.5v4M16 2.5v4"/>',
        'tag'          => '<path d="M3.5 12.5V4.5a1 1 0 0 1 1-1h8l8 8-9 9z"/><circle cx="7.8" cy="7.8" r="1.3"/>',
        'user'         => '<circle cx="12" cy="8" r="4"/><path d="M4.5 20.5a7.5 7.5 0 0 1 15 0"/>',
        'share'        => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.6 13.6 6.8 3.8M15.4 6.6 8.6 10.4"/>',
        'edit'         => '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/>',
        'trash'        => '<path d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2M6 6l1 14a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-14"/>',
        'plus'         => '<path d="M12 5v14M5 12h14"/>',
        'eye'          => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>',
        'eye-off'      => '<path d="M9.9 5.2A9.8 9.8 0 0 1 12 5c6.4 0 10 7 10 7a17.6 17.6 0 0 1-2.8 3.5M6.6 6.6A17.6 17.6 0 0 0 2 12s3.6 7 10 7a9.8 9.8 0 0 0 3.6-.7M3 3l18 18"/>',
        'menu'         => '<path d="M3 6h18M3 12h18M3 18h18"/>',
        'x'            => '<path d="M18 6 6 18M6 6l12 12"/>',
        'mail'         => '<rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m3.5 7 8.5 6 8.5-6"/>',
        'sparkle'      => '<path d="M12 3l1.9 5.6a3 3 0 0 0 1.9 1.9L21.4 12l-5.6 1.9a3 3 0 0 0-1.9 1.9L12 21.4l-1.9-5.6a3 3 0 0 0-1.9-1.9L2.6 12l5.6-1.9a3 3 0 0 0 1.9-1.9z"/>',
        'check'        => '<path d="M20 6 9 17l-5-5"/>',
        'lock'         => '<rect x="4.5" y="10.5" width="15" height="10.5" rx="2.5"/><path d="M8 10.5V7a4 4 0 0 1 8 0v3.5"/>',
        'log-out'      => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'home'         => '<path d="M3 10.5 12 3l9 7.5M5.5 9.5V21h13V9.5"/>',
        'grid'         => '<rect x="3" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.5"/>',
        'layout'       => '<rect x="3" y="3" width="18" height="18" rx="2.5"/><path d="M3 9h18M9 21V9"/>',
        'bold'         => '<path d="M7 4h6.5a4 4 0 0 1 0 8H7zM7 12h7.5a4 4 0 0 1 0 8H7z"/>',
        'italic'       => '<path d="M19 4h-8M13 20H5M15 4 9 20"/>',
        'code'         => '<path d="m16 18 6-6-6-6M8 6l-6 6 6 6"/>',
        'image'        => '<rect x="3" y="3" width="18" height="18" rx="2.5"/><circle cx="8.5" cy="8.5" r="1.6"/><path d="m21 15-5-5L5 21"/>',
        'heading'      => '<path d="M6 4v16M18 4v16M6 12h12"/>',
        'link'         => '<path d="M10 13a5 5 0 0 0 7 0l2.5-2.5a5 5 0 0 0-7-7L11 5M14 11a5 5 0 0 0-7 0l-2.5 2.5a5 5 0 0 0 7 7L13 19"/>',
        'quote'        => '<path d="M7 7A4 4 0 0 0 3 11v6h6v-6H6a3 3 0 0 1 1-2zM18 7a4 4 0 0 0-4 4v6h6v-6h-3a3 3 0 0 1 1-2z"/>',
        'list'         => '<path d="M8.5 6H21M8.5 12H21M8.5 18H21M3.5 6h.01M3.5 12h.01M3.5 18h.01"/>',
        'list-ol'      => '<path d="M10 6h11M10 12h11M10 18h11M4 4v4M3 8h2M3.5 12.5h1.8L3.5 15h2"/>',
        'minus'        => '<path d="M5 12h14"/>',
        'feather'      => '<path d="M20.2 3.8a5.5 5.5 0 0 0-7.8 0L4 12.2V20h7.8l8.4-8.4a5.5 5.5 0 0 0 0-7.8zM16 8 4 20M15 5l4 4"/>',
        'book'         => '<path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2zM19 3v16"/>',
        'pen'          => '<path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/>',
        'star'         => '<path d="m12 3 2.7 5.5 6 .9-4.3 4.2 1 6-5.4-2.8L6.6 22.8l1-6L3.3 12.6l6-.9z"/>',
        'compass'      => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/>',
    ];
    $p = $paths[$name] ?? '';
    $cls = trim('icon icon-' . $name . ($extraClass ? ' ' . $extraClass : ''));
    return '<svg class="' . $cls . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" '
         . 'fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" '
         . 'stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p . '</svg>';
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
