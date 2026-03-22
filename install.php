<?php
/**
 * Food to Web — Installer
 *
 * Creates all database tables and seeds starter content.
 * DELETE THIS FILE after successful installation.
 */

require __DIR__ . '/config.php';

$messages = [];
$success  = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['install'])) {
    try {
        $pdo = db_connect();

        // ── Create tables ───────────────────────────────────────────

        $pdo->exec("CREATE TABLE IF NOT EXISTS `settings` (
            `key`   VARCHAR(100) NOT NULL,
            `value` TEXT,
            PRIMARY KEY (`key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `blocks` (
            `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `block_key`  VARCHAR(50) NOT NULL,
            `label`      VARCHAR(100) NOT NULL,
            `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
            `visible`    TINYINT(1) NOT NULL DEFAULT 1,
            UNIQUE KEY (`block_key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `menu_categories` (
            `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `name`       VARCHAR(100) NOT NULL,
            `subtitle`   VARCHAR(255) DEFAULT '',
            `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
            `visible`    TINYINT(1) NOT NULL DEFAULT 1
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `menu_items` (
            `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `category_id` INT UNSIGNED NOT NULL,
            `name`        VARCHAR(150) NOT NULL,
            `description` TEXT,
            `price`       DECIMAL(8,2) NOT NULL DEFAULT 0.00,
            `image_path`  VARCHAR(255) DEFAULT NULL,
            `visible`     TINYINT(1) NOT NULL DEFAULT 1,
            `sort_order`  INT UNSIGNED NOT NULL DEFAULT 0,
            FOREIGN KEY (`category_id`) REFERENCES `menu_categories`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `gallery_images` (
            `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `image_path` VARCHAR(255) NOT NULL,
            `caption`    VARCHAR(255) DEFAULT NULL,
            `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
            `visible`    TINYINT(1) NOT NULL DEFAULT 1
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `hours` (
            `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `day_name`   VARCHAR(20) NOT NULL,
            `open_time`  TIME DEFAULT NULL,
            `close_time` TIME DEFAULT NULL,
            `is_closed`  TINYINT(1) NOT NULL DEFAULT 0,
            `sort_order` INT UNSIGNED NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `social_links` (
            `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `platform_name` VARCHAR(50) NOT NULL,
            `url`           VARCHAR(500) DEFAULT '',
            `icon_class`    VARCHAR(100) DEFAULT '',
            `visible`       TINYINT(1) NOT NULL DEFAULT 1,
            `sort_order`    INT UNSIGNED NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `cta_buttons` (
            `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `label`      VARCHAR(100) NOT NULL,
            `url`        VARCHAR(500) NOT NULL DEFAULT '#',
            `style`      ENUM('primary','secondary','outline') NOT NULL DEFAULT 'primary',
            `visible`    TINYINT(1) NOT NULL DEFAULT 1,
            `sort_order` INT UNSIGNED NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `featured_items` (
            `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `name`        VARCHAR(150) NOT NULL,
            `description` TEXT,
            `price`       DECIMAL(8,2) NOT NULL DEFAULT 0.00,
            `image_path`  VARCHAR(255) DEFAULT NULL,
            `visible`     TINYINT(1) NOT NULL DEFAULT 1,
            `sort_order`  INT UNSIGNED NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `section_images` (
            `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `section_key` VARCHAR(50) NOT NULL,
            `image_path`  VARCHAR(255) NOT NULL,
            `caption`     VARCHAR(255) DEFAULT NULL,
            `visible`     TINYINT(1) NOT NULL DEFAULT 1,
            UNIQUE KEY (`section_key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `testimonials` (
            `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `author`     VARCHAR(100) NOT NULL,
            `role`       VARCHAR(100) DEFAULT '',
            `content`    TEXT NOT NULL,
            `rating`     TINYINT UNSIGNED NOT NULL DEFAULT 5,
            `visible`    TINYINT(1) NOT NULL DEFAULT 1,
            `sort_order` INT UNSIGNED NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `contact_submissions` (
            `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `name`       VARCHAR(100) NOT NULL,
            `email`      VARCHAR(255) NOT NULL,
            `phone`      VARCHAR(30) DEFAULT '',
            `message`    TEXT NOT NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `is_read`    TINYINT(1) NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $messages[] = 'Tables created successfully.';

        // ── Seed blocks (10 blocks in default order) ─────────────────

        $blocks = [
            ['hero',           'Hero / Header',           1, 1],
            ['about',          'About Us',                2, 1],
            ['featured',       'Featured Items',          3, 1],
            ['menu',           'Menu',                    4, 1],
            ['gallery',        'Photo Gallery',           5, 1],
            ['hours_location', 'Hours & Location',        6, 1],
            ['testimonials',   'Testimonials',            7, 1],
            ['cta_banner',     'Call to Action Banner',   8, 1],
            ['social',         'Social & Order Links',    9, 1],
            ['contact',        'Contact Form',           10, 1],
        ];
        $bStmt = $pdo->prepare("INSERT INTO `blocks` (`block_key`, `label`, `sort_order`, `visible`) VALUES (:key, :label, :sort, :vis) ON DUPLICATE KEY UPDATE `label` = :label2");
        foreach ($blocks as $b) {
            $bStmt->execute(['key' => $b[0], 'label' => $b[1], 'sort' => $b[2], 'vis' => $b[3], 'label2' => $b[1]]);
        }
        $messages[] = 'Blocks seeded.';

        // ── Seed settings ───────────────────────────────────────────

        $settings = [
            'site_name'           => 'My Restaurant',
            'template'            => 'bold',
            'hero_title'          => 'My Restaurant',
            'hero_tagline'        => 'Fresh • Hot • Made to Order',
            'hero_image'          => '',
            'hero_logo_image'     => '',
            'hero_call_ribbon'    => '',
            'about_heading'       => 'About Us',
            'about_subtitle'      => 'Our Story',
            'about_body'          => 'Tell your customers about your restaurant here. Share your story, your passion, and what makes your food special.',
            'about_image'         => '',
            'about_image_caption' => '',
            'contact_email'       => '',
            'contact_phone'       => '',
            'menu_heading'        => 'Our Menu',
            'gallery_heading'     => 'Gallery',
            'hours_heading'       => 'Hours & Location',
            'address'             => '123 Main Street, Your City, State 00000',
            'google_maps_embed'   => '',
            'footer_text'         => '© ' . date('Y') . ' My Restaurant. All rights reserved.',
            'footer_tagline'      => 'Fresh • Hot • Made to Order',
            'social_heading'      => 'Connect & Order',
            'featured_heading'    => "Today's Specials",
            'testimonials_heading'=> 'What People Say',
            'cta_banner_heading'  => 'Ready to Order?',
            'cta_banner_text'     => 'Call us now or order online for pickup and delivery.',
            'cta_banner_btn_text' => 'Order Now',
            'cta_banner_btn_url'  => '#connect',
            'contact_heading'     => 'Get in Touch',
            'contact_success_msg' => 'Thank you! We\'ll get back to you soon.',
        ];

        $stmt = $pdo->prepare("INSERT INTO `settings` (`key`, `value`) VALUES (:k, :v) ON DUPLICATE KEY UPDATE `value` = :v2");
        foreach ($settings as $k => $v) {
            $stmt->execute(['k' => $k, 'v' => $v, 'v2' => $v]);
        }
        $messages[] = 'Settings seeded.';

        // ── Seed sample menu ────────────────────────────────────────

        $categories = [
            ['name' => 'Entrees', 'subtitle' => 'Served with choice of 2 sides', 'sort_order' => 1, 'items' => [
                ['name' => 'Grilled Chicken',  'description' => '', 'price' => 14.99],
                ['name' => 'Fried Fish',       'description' => '', 'price' => 13.99],
            ]],
            ['name' => 'Sandwiches', 'subtitle' => 'Served with fries', 'sort_order' => 2, 'items' => [
                ['name' => 'Classic Burger',   'description' => 'Lettuce, tomato, onion', 'price' => 12.99],
                ['name' => 'Chicken Sandwich', 'description' => 'Grilled or fried',       'price' => 11.99],
            ]],
            ['name' => 'Sides', 'subtitle' => '', 'sort_order' => 3, 'items' => [
                ['name' => 'French Fries',     'description' => '', 'price' => 4.50],
                ['name' => 'Coleslaw',         'description' => '', 'price' => 3.50],
                ['name' => 'Mac & Cheese',     'description' => '', 'price' => 5.00],
            ]],
            ['name' => 'Drinks', 'subtitle' => '', 'sort_order' => 4, 'items' => [
                ['name' => 'Soda',             'description' => '', 'price' => 2.50],
                ['name' => 'Iced Tea',         'description' => '', 'price' => 2.50],
            ]],
        ];

        $catStmt  = $pdo->prepare("INSERT INTO `menu_categories` (`name`, `subtitle`, `sort_order`, `visible`) VALUES (:name, :sub, :sort, 1)");
        $itemStmt = $pdo->prepare("INSERT INTO `menu_items` (`category_id`, `name`, `description`, `price`, `visible`, `sort_order`) VALUES (:cid, :name, :desc, :price, 1, :sort)");

        foreach ($categories as $cat) {
            $catStmt->execute(['name' => $cat['name'], 'sub' => $cat['subtitle'], 'sort' => $cat['sort_order']]);
            $catId = $pdo->lastInsertId();
            foreach ($cat['items'] as $i => $item) {
                $itemStmt->execute([
                    'cid'   => $catId,
                    'name'  => $item['name'],
                    'desc'  => $item['description'],
                    'price' => $item['price'],
                    'sort'  => $i + 1,
                ]);
            }
        }
        $messages[] = 'Sample menu seeded.';

        // ── Seed hours ──────────────────────────────────────────────

        $days = [
            ['Monday',    '11:00:00', '21:00:00', 0, 1],
            ['Tuesday',   '11:00:00', '21:00:00', 0, 2],
            ['Wednesday', '11:00:00', '21:00:00', 0, 3],
            ['Thursday',  '11:00:00', '21:00:00', 0, 4],
            ['Friday',    '11:00:00', '22:00:00', 0, 5],
            ['Saturday',  '11:00:00', '22:00:00', 0, 6],
            ['Sunday',    '12:00:00', '20:00:00', 0, 7],
        ];
        $hourStmt = $pdo->prepare("INSERT INTO `hours` (`day_name`, `open_time`, `close_time`, `is_closed`, `sort_order`) VALUES (:day, :open, :close, :closed, :sort)");
        foreach ($days as $d) {
            $hourStmt->execute(['day' => $d[0], 'open' => $d[1], 'close' => $d[2], 'closed' => $d[3], 'sort' => $d[4]]);
        }
        $messages[] = 'Hours seeded.';

        // ── Seed sample testimonials ─────────────────────────────────

        $testimonials = [
            ['author' => 'Happy Customer', 'role' => 'Regular', 'content' => 'Best food in town! Always fresh and delicious.', 'rating' => 5],
            ['author' => 'Food Lover', 'role' => 'First Visit', 'content' => 'Amazing atmosphere and incredible menu. Will definitely be back!', 'rating' => 5],
        ];
        $testStmt = $pdo->prepare("INSERT INTO `testimonials` (`author`, `role`, `content`, `rating`, `visible`, `sort_order`) VALUES (:author, :role, :content, :rating, 1, :sort)");
        foreach ($testimonials as $i => $t) {
            $testStmt->execute(['author' => $t['author'], 'role' => $t['role'], 'content' => $t['content'], 'rating' => $t['rating'], 'sort' => $i + 1]);
        }
        $messages[] = 'Testimonials seeded.';

        // ── Seed CTA buttons ────────────────────────────────────────

        $ctas = [
            ['View Menu', '#menu', 'outline', 1, 1],
        ];
        $ctaStmt = $pdo->prepare("INSERT INTO `cta_buttons` (`label`, `url`, `style`, `visible`, `sort_order`) VALUES (:label, :url, :style, :vis, :sort)");
        foreach ($ctas as $c) {
            $ctaStmt->execute(['label' => $c[0], 'url' => $c[1], 'style' => $c[2], 'vis' => $c[3], 'sort' => $c[4]]);
        }
        $messages[] = 'CTA buttons seeded.';

        // ── Create uploads directory ────────────────────────────────
        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }

        $success = true;
        $messages[] = 'Installation complete! You should now DELETE this file (install.php) from your server.';
        @unlink(__FILE__);

    } catch (PDOException $e) {
        $messages[] = 'Database error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food to Web — Installer</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, sans-serif; background: #111; color: #e0e0e0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .container { background: #0a0a0a; padding: 3rem; max-width: 560px; width: 90%; border: 2px solid #ff5e00; border-radius: 4px; }
        .logo { font-size: .7rem; font-weight: 900; text-transform: uppercase; letter-spacing: .3em; color: #ff5e00; margin-bottom: .5rem; }
        h1 { color: #fff; margin-bottom: .5rem; font-size: 1.8rem; }
        p { margin-bottom: 1.5rem; color: #999; }
        .msg { padding: .75rem 1rem; margin-bottom: .75rem; font-size: .9rem; border-radius: 4px; }
        .msg.ok { background: #1a3a1a; color: #6ddf6d; border: 1px solid #2a5a2a; }
        .msg.err { background: #3a1a1a; color: #df6d6d; border: 1px solid #5a2a2a; }
        button { background: #ff5e00; color: #000; border: none; padding: .9rem 2.5rem; font-size: 1.1rem; font-weight: 700; cursor: pointer; width: 100%; margin-top: 1rem; text-transform: uppercase; letter-spacing: .05em; border-radius: 4px; }
        button:hover { background: #ff7a2e; }
        .warning-box { background: #3a1a1a; border: 2px solid #ff4444; padding: 1.5rem; margin-top: 1.5rem; text-align: center; border-radius: 4px; }
        .warning-box strong { color: #ff4444; font-size: 1.2rem; }
        code { background: #222; padding: 2px 6px; border-radius: 3px; font-size: .85em; }
    </style>
</head>
<body>
<div class="container">
    <div class="logo">Food to Web</div>
    <h1>Installer</h1>
    <p>Creates all database tables and seeds starter content for your restaurant website.</p>
    <?php foreach ($messages as $m): ?>
        <div class="msg <?= $success ? 'ok' : 'err' ?>"><?= htmlspecialchars($m) ?></div>
    <?php endforeach; ?>
    <?php if ($success): ?>
        <div class="warning-box"><strong>DELETE install.php NOW!</strong><br><br>Remove this file from your server immediately.</div>
    <?php else: ?>
        <form method="POST">
            <p style="color:#bbb; font-size:.85rem;">Edit <code>config.php</code> with your database credentials first.</p>
            <button type="submit" name="install" value="1">Install Food to Web</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
