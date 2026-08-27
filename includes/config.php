<?php
/**
 * ============================================================
 *  SITE CONFIGURATION  —  edit the values below
 * ============================================================
 */

// ---- Branding -------------------------------------------------
define('SITE_NAME',    'Lumen');                       // your blog name
define('SITE_TAGLINE', 'Ideas worth keeping.');        // short tagline
define('OWNER_NAME',   'The Author');                  // your name (footer / author)
define('SITE_EMAIL',   'hello@example.com');           // contact email (footer)

// ---- Admin login ----------------------------------------------
// Default login  ->  username: admin   password: admin123
// CHANGE THE PASSWORD: open a terminal and run
//     php -r "echo password_hash('YOUR-NEW-PASSWORD', PASSWORD_DEFAULT);"
// then paste the result between the quotes of ADMIN_PASSWORD_HASH below.
define('ADMIN_USERNAME',      'admin');
define('ADMIN_PASSWORD_HASH', '$2y$12$V9Dwsy3e0lffdVTwCYbUVeaxIcVOb6un5XJgc9h03wkBLofJA6tw2');

// ---- Storage (no database needed) -----------------------------
define('DATA_FILE',  __DIR__ . '/../data/posts.json');
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads');
define('UPLOAD_URL', 'assets/uploads');

// ---- System ---------------------------------------------------
date_default_timezone_set('UTC');   // e.g. 'America/New_York', 'Asia/Kolkata'
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
