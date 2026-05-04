<?php
// ============================================
// config.php - Database Configuration
// ============================================

define('DB_FILE', __DIR__ . '/database.sqlite');
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin123'); // Change this!
define('SITE_NAME', 'My Portfolio');
define('SITE_TAGLINE', 'Creative Professional & Digital Expert');
define('UPLOAD_DIR', __DIR__ . '/uploads/');

function getDB() {
    static $db = null;
    if ($db === null) {
        $db = new PDO('sqlite:' . DB_FILE);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        initDB($db);
    }
    return $db;
}

function initDB($db) {
    $db->exec("CREATE TABLE IF NOT EXISTS services (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        description TEXT,
        icon TEXT DEFAULT '⚡',
        price TEXT,
        sort_order INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS projects (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        description TEXT,
        category TEXT,
        image TEXT,
        link TEXT,
        tags TEXT,
        sort_order INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS settings (
        key TEXT PRIMARY KEY,
        value TEXT
    )");

    // Default settings
    $defaults = [
        'hero_name'    => 'Your Name',
        'hero_title'   => 'Full Stack Developer & Designer',
        'hero_bio'     => 'I create beautiful digital experiences that make a difference.',
        'about_text'   => 'Passionate professional with years of experience delivering top-quality results.',
        'email'        => 'hello@yoursite.com',
        'phone'        => '+1 234 567 890',
        'location'     => 'Your City, Country',
        'twitter'      => '#',
        'linkedin'     => '#',
        'github'       => '#',
        'instagram'    => '#',
        'primary_color'=> '#c9a96e',
    ];
    foreach ($defaults as $k => $v) {
        $db->exec("INSERT OR IGNORE INTO settings (key, value) VALUES ('$k', '$v')");
    }
}

function getSetting($key) {
    $db = getDB();
    $stmt = $db->prepare("SELECT value FROM settings WHERE key = ?");
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    return $row ? $row['value'] : '';
}

function setSetting($key, $value) {
    $db = getDB();
    $stmt = $db->prepare("INSERT OR REPLACE INTO settings (key, value) VALUES (?, ?)");
    $stmt->execute([$key, $value]);
}

session_start();
function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}
