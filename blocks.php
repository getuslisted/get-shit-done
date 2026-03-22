<?php
/**
 * Food to Web — Block Renderers
 *
 * 10 homepage blocks. Each function renders its HTML section.
 * All output uses htmlspecialchars() for safety.
 * Blocks read from DB and settings — no globals, just PDO.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/templates.php';

// ── Helpers ───────────────────────────────────────────────────────────

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function setting(PDO $pdo, string $key, string $default = ''): string {
    static $cache = [];
    if (empty($cache)) {
        $rows = $pdo->query("SELECT `key`, `value` FROM `settings`")->fetchAll();
        foreach ($rows as $r) {
            $cache[$r['key']] = $r['value'] ?? '';
        }
    }
    return $cache[$key] ?? $default;
}

function get_section_image(PDO $pdo, string $sectionKey): ?array {
    $stmt = $pdo->prepare("SELECT image_path, caption, visible FROM section_images WHERE section_key = :k");
    $stmt->execute(['k' => $sectionKey]);
    $row = $stmt->fetch();
    return ($row && $row['visible']) ? $row : null;
}

function render_section_header(PDO $pdo, string $sectionKey): string {
    $img = get_section_image($pdo, $sectionKey);
    if (!$img || !$img['image_path']) return '';
    $src = e(UPLOAD_URL . $img['image_path']);
    $cap = $img['caption'] ? '<div class="section-img-caption"><span>' . e($img['caption']) . '</span></div>' : '';
    return '<div class="section-img-header"><img src="' . $src . '" alt="" loading="lazy">' . $cap . '</div>';
}


// ═══════════════════════════════════════════════════════════════════════
// BLOCK 1: HERO
// ═══════════════════════════════════════════════════════════════════════

function render_hero(PDO $pdo): string {
    $title      = setting($pdo, 'hero_title', 'My Restaurant');
    $tagline    = setting($pdo, 'hero_tagline', '');
    $heroImg    = setting($pdo, 'hero_image', '');
    $logoImg    = setting($pdo, 'hero_logo_image', '');
    $ribbon     = setting($pdo, 'hero_call_ribbon', '');
    $phone      = setting($pdo, 'contact_phone', '');
    $template   = setting($pdo, 'template', 'bold');
    $isDark     = is_dark_template($template);

    // CTA buttons
    $btns = $pdo->query("SELECT label, url, style FROM cta_buttons WHERE visible = 1 ORDER BY sort_order ASC")->fetchAll();

    // Social links for order dropdown
    $socials = $pdo->query("SELECT platform_name, url FROM social_links WHERE visible = 1 AND url != '' ORDER BY sort_order ASC")->fetchAll();

    $bgStyle = '';
    if ($heroImg) {
        $bgStyle = ' style="background-image: url(\'' . e(UPLOAD_URL . $heroImg) . '\')"';
    }

    $html = '<section id="hero" class="block-hero' . ($isDark ? ' hero-dark' : ' hero-light') . '"' . $bgStyle . '>';
    $html .= '<div class="hero-overlay"></div>';
    $html .= '<div class="hero-content">';

    // Logo
    if ($logoImg) {
        $html .= '<img src="' . e(UPLOAD_URL . $logoImg) . '" alt="' . e($title) . '" class="hero-logo">';
    }

    // Title
    $html .= '<h1 class="hero-title">' . e($title) . '</h1>';

    // Tagline
    if ($tagline) {
        $html .= '<p class="hero-tagline">' . e($tagline) . '</p>';
    }

    // CTA Buttons
    if ($btns) {
        $html .= '<div class="hero-buttons">';
        foreach ($btns as $btn) {
            $cls = 'btn btn-' . e($btn['style'] ?? 'primary');
            $html .= '<a href="' . e($btn['url']) . '" class="' . $cls . '">' . e($btn['label']) . '</a>';
        }

        // Order dropdown
        if ($socials) {
            $html .= '<div class="order-dropdown">';
            $html .= '<button class="btn btn-primary order-dropdown-toggle" type="button">Order Online &#9662;</button>';
            $html .= '<div class="order-dropdown-menu">';
            foreach ($socials as $s) {
                $html .= '<a href="' . e($s['url']) . '" target="_blank" rel="noopener">' . e($s['platform_name']) . '</a>';
            }
            $html .= '</div></div>';
        }

        $html .= '</div>';
    }

    $html .= '</div>'; // .hero-content

    // Call ribbon
    if ($ribbon && $phone) {
        $html .= '<a href="tel:' . e(preg_replace('/[^0-9+]/', '', $phone)) . '" class="hero-ribbon">' . e($ribbon) . '</a>';
    }

    $html .= '</section>';
    return $html;
}


// ═══════════════════════════════════════════════════════════════════════
// BLOCK 2: ABOUT
// ═══════════════════════════════════════════════════════════════════════

function render_about(PDO $pdo): string {
    $heading  = setting($pdo, 'about_heading', 'About Us');
    $subtitle = setting($pdo, 'about_subtitle', '');
    $body     = setting($pdo, 'about_body', '');
    $image    = setting($pdo, 'about_image', '');
    $caption  = setting($pdo, 'about_image_caption', '');
    $phone    = setting($pdo, 'contact_phone', '');
    $email    = setting($pdo, 'contact_email', '');

    $html = '<section id="about" class="block-about">';
    $html .= render_section_header($pdo, 'about');
    $html .= '<div class="container about-grid">';

    // Image column
    if ($image) {
        $html .= '<div class="about-image-col">';
        $html .= '<img src="' . e(UPLOAD_URL . $image) . '" alt="' . e($heading) . '" loading="lazy">';
        if ($caption) {
            $html .= '<p class="about-caption">' . e($caption) . '</p>';
        }
        $html .= '</div>';
    }

    // Text column
    $html .= '<div class="about-text-col">';
    if ($subtitle) {
        $html .= '<span class="section-label">' . e($subtitle) . '</span>';
    }
    $html .= '<h2>' . e($heading) . '</h2>';
    if ($body) {
        $html .= '<div class="about-body">' . nl2br(e($body)) . '</div>';
    }

    // Contact buttons
    if ($phone || $email) {
        $html .= '<div class="about-actions">';
        if ($phone) {
            $html .= '<a href="tel:' . e(preg_replace('/[^0-9+]/', '', $phone)) . '" class="btn btn-primary">Call Us</a>';
        }
        if ($email) {
            $html .= '<a href="mailto:' . e($email) . '" class="btn btn-outline">Email Us</a>';
        }
        $html .= '</div>';
    }

    $html .= '</div>'; // .about-text-col
    $html .= '</div>'; // .container .about-grid
    $html .= '</section>';
    return $html;
}


// ═══════════════════════════════════════════════════════════════════════
// BLOCK 3: FEATURED ITEMS
// ═══════════════════════════════════════════════════════════════════════

function render_featured(PDO $pdo): string {
    $heading = setting($pdo, 'featured_heading', "Today's Specials");
    $items = $pdo->query("SELECT name, description, price, image_path FROM featured_items WHERE visible = 1 ORDER BY sort_order ASC")->fetchAll();

    if (empty($items)) return '';

    $html = '<section id="featured" class="block-featured">';
    $html .= render_section_header($pdo, 'featured');
    $html .= '<div class="container">';
    $html .= '<h2 class="section-title"><span class="fire-icon">&#x1F525;</span> ' . e($heading) . '</h2>';
    $html .= '<div class="featured-grid">';

    foreach ($items as $item) {
        $html .= '<div class="featured-card">';
        if ($item['image_path']) {
            $html .= '<div class="featured-img"><img src="' . e(UPLOAD_URL . $item['image_path']) . '" alt="' . e($item['name']) . '" loading="lazy"></div>';
        }
        $html .= '<div class="featured-info">';
        $html .= '<h3>' . e($item['name']) . '</h3>';
        if ($item['description']) {
            $html .= '<p>' . e($item['description']) . '</p>';
        }
        if ($item['price'] > 0) {
            $html .= '<span class="featured-price">$' . number_format($item['price'], 2) . '</span>';
        }
        $html .= '</div></div>';
    }

    $html .= '</div></div></section>';
    return $html;
}


// ═══════════════════════════════════════════════════════════════════════
// BLOCK 4: MENU
// ═══════════════════════════════════════════════════════════════════════

function render_menu(PDO $pdo): string {
    $heading = setting($pdo, 'menu_heading', 'Our Menu');
    $categories = $pdo->query("SELECT id, name, subtitle FROM menu_categories WHERE visible = 1 ORDER BY sort_order ASC")->fetchAll();

    if (empty($categories)) return '';

    // Pre-fetch all items grouped by category
    $allItems = $pdo->query("SELECT category_id, name, description, price, image_path FROM menu_items WHERE visible = 1 ORDER BY sort_order ASC")->fetchAll();
    $grouped = [];
    foreach ($allItems as $item) {
        $grouped[$item['category_id']][] = $item;
    }

    $html = '<section id="menu" class="block-menu">';
    $html .= render_section_header($pdo, 'menu');
    $html .= '<div class="container">';
    $html .= '<h2 class="section-title">' . e($heading) . '</h2>';
    $html .= '<div class="menu-columns">';

    // Split categories into 2 columns
    $half = (int) ceil(count($categories) / 2);
    $cols = [array_slice($categories, 0, $half), array_slice($categories, $half)];

    foreach ($cols as $col) {
        $html .= '<div class="menu-col">';
        foreach ($col as $cat) {
            $html .= '<div class="menu-category">';
            $html .= '<h3 class="menu-cat-name">' . e($cat['name']) . '</h3>';
            if ($cat['subtitle']) {
                $html .= '<p class="menu-cat-sub">' . e($cat['subtitle']) . '</p>';
            }
            $html .= '<div class="menu-items">';

            $items = $grouped[$cat['id']] ?? [];
            foreach ($items as $item) {
                $html .= '<div class="menu-item">';
                if ($item['image_path']) {
                    $html .= '<img src="' . e(UPLOAD_URL . $item['image_path']) . '" alt="' . e($item['name']) . '" class="menu-item-img" loading="lazy">';
                }
                $html .= '<div class="menu-item-info">';
                $html .= '<div class="menu-item-header">';
                $html .= '<span class="menu-item-name">' . e($item['name']) . '</span>';
                $html .= '<span class="menu-item-dots"></span>';
                $html .= '<span class="menu-item-price">$' . number_format($item['price'], 2) . '</span>';
                $html .= '</div>';
                if ($item['description']) {
                    $html .= '<p class="menu-item-desc">' . e($item['description']) . '</p>';
                }
                $html .= '</div></div>';
            }

            $html .= '</div></div>'; // .menu-items, .menu-category
        }
        $html .= '</div>'; // .menu-col
    }

    $html .= '</div></div></section>';
    return $html;
}


// ═══════════════════════════════════════════════════════════════════════
// BLOCK 5: GALLERY
// ═══════════════════════════════════════════════════════════════════════

function render_gallery(PDO $pdo): string {
    $heading = setting($pdo, 'gallery_heading', 'Gallery');
    $images = $pdo->query("SELECT image_path, caption FROM gallery_images WHERE visible = 1 ORDER BY sort_order ASC")->fetchAll();

    if (empty($images)) return '';

    $html = '<section id="gallery" class="block-gallery">';
    $html .= render_section_header($pdo, 'gallery');
    $html .= '<div class="container">';
    $html .= '<h2 class="section-title">' . e($heading) . '</h2>';
    $html .= '<div class="gallery-grid">';

    foreach ($images as $img) {
        $html .= '<div class="gallery-item">';
        $html .= '<img src="' . e(UPLOAD_URL . $img['image_path']) . '" alt="' . e($img['caption'] ?? '') . '" loading="lazy">';
        if ($img['caption']) {
            $html .= '<div class="gallery-caption">' . e($img['caption']) . '</div>';
        }
        $html .= '</div>';
    }

    $html .= '</div></div></section>';
    return $html;
}


// ═══════════════════════════════════════════════════════════════════════
// BLOCK 6: HOURS & LOCATION
// ═══════════════════════════════════════════════════════════════════════

function render_hours_location(PDO $pdo): string {
    $heading = setting($pdo, 'hours_heading', 'Hours & Location');
    $address = setting($pdo, 'address', '');
    $mapEmbed = setting($pdo, 'google_maps_embed', '');
    $phone   = setting($pdo, 'contact_phone', '');

    $hours = $pdo->query("SELECT day_name, open_time, close_time, is_closed FROM hours ORDER BY sort_order ASC")->fetchAll();

    $html = '<section id="hours" class="block-hours">';
    $html .= render_section_header($pdo, 'hours_location');
    $html .= '<div class="container">';
    $html .= '<h2 class="section-title">' . e($heading) . '</h2>';
    $html .= '<div class="hours-grid">';

    // Hours table
    $html .= '<div class="hours-table-wrap">';
    if ($hours) {
        $html .= '<table class="hours-table">';
        foreach ($hours as $h) {
            $html .= '<tr>';
            $html .= '<td class="hours-day">' . e($h['day_name']) . '</td>';
            if ($h['is_closed']) {
                $html .= '<td class="hours-time hours-closed">Closed</td>';
            } else {
                $open  = date('g:i A', strtotime($h['open_time']));
                $close = date('g:i A', strtotime($h['close_time']));
                $html .= '<td class="hours-time">' . e($open) . ' – ' . e($close) . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</table>';
    }

    if ($address) {
        $html .= '<div class="hours-address">';
        $html .= '<p>' . nl2br(e($address)) . '</p>';
        if ($phone) {
            $html .= '<p><a href="tel:' . e(preg_replace('/[^0-9+]/', '', $phone)) . '">' . e($phone) . '</a></p>';
        }
        $html .= '</div>';
    }
    $html .= '</div>'; // .hours-table-wrap

    // Map
    if ($mapEmbed) {
        $html .= '<div class="hours-map">' . $mapEmbed . '</div>';
    }

    $html .= '</div></div></section>';
    return $html;
}


// ═══════════════════════════════════════════════════════════════════════
// BLOCK 7: TESTIMONIALS
// ═══════════════════════════════════════════════════════════════════════

function render_testimonials(PDO $pdo): string {
    $heading = setting($pdo, 'testimonials_heading', 'What People Say');
    $testimonials = $pdo->query("SELECT author, role, content, rating FROM testimonials WHERE visible = 1 ORDER BY sort_order ASC")->fetchAll();

    if (empty($testimonials)) return '';

    $html = '<section id="testimonials" class="block-testimonials">';
    $html .= render_section_header($pdo, 'testimonials');
    $html .= '<div class="container">';
    $html .= '<h2 class="section-title">' . e($heading) . '</h2>';
    $html .= '<div class="testimonials-grid">';

    foreach ($testimonials as $t) {
        $html .= '<div class="testimonial-card">';

        // Star rating
        $stars = (int) $t['rating'];
        $html .= '<div class="testimonial-stars">';
        for ($i = 0; $i < $stars; $i++) {
            $html .= '<span class="star">&#9733;</span>';
        }
        $html .= '</div>';

        $html .= '<blockquote>' . e($t['content']) . '</blockquote>';
        $html .= '<div class="testimonial-author">';
        $html .= '<strong>' . e($t['author']) . '</strong>';
        if ($t['role']) {
            $html .= '<span>' . e($t['role']) . '</span>';
        }
        $html .= '</div></div>';
    }

    $html .= '</div></div></section>';
    return $html;
}


// ═══════════════════════════════════════════════════════════════════════
// BLOCK 8: CTA BANNER
// ═══════════════════════════════════════════════════════════════════════

function render_cta_banner(PDO $pdo): string {
    $heading = setting($pdo, 'cta_banner_heading', 'Ready to Order?');
    $text    = setting($pdo, 'cta_banner_text', '');
    $btnText = setting($pdo, 'cta_banner_btn_text', 'Order Now');
    $btnUrl  = setting($pdo, 'cta_banner_btn_url', '#');

    $html = '<section id="cta-banner" class="block-cta-banner">';
    $html .= '<div class="container cta-banner-inner">';
    $html .= '<h2>' . e($heading) . '</h2>';
    if ($text) {
        $html .= '<p>' . e($text) . '</p>';
    }
    if ($btnText) {
        $html .= '<a href="' . e($btnUrl) . '" class="btn btn-primary btn-lg">' . e($btnText) . '</a>';
    }
    $html .= '</div></section>';
    return $html;
}


// ═══════════════════════════════════════════════════════════════════════
// BLOCK 9: SOCIAL & ORDER LINKS
// ═══════════════════════════════════════════════════════════════════════

function render_social(PDO $pdo): string {
    $heading = setting($pdo, 'social_heading', 'Connect & Order');
    $links = $pdo->query("SELECT platform_name, url, icon_class FROM social_links WHERE visible = 1 AND url != '' ORDER BY sort_order ASC")->fetchAll();

    if (empty($links)) return '';

    // Default icons for known platforms (inline SVG paths)
    $platformIcons = [
        'facebook'  => '<svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
        'instagram' => '<svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>',
        'twitter'   => '<svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
        'doordash'  => '<svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28"><path d="M23.071 8.409a6.09 6.09 0 00-5.396-3.228H.584A.589.589 0 000 5.768a9.378 9.378 0 009.391 9.384h4.396a1.561 1.561 0 010 3.121H2.691a.59.59 0 00-.584.587A5.145 5.145 0 007.247 24h6.615a9.378 9.378 0 009.387-9.384 9.299 9.299 0 00-1.178-4.537z"/></svg>',
        'ubereats'  => '<svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28"><circle cx="12" cy="12" r="10"/><text x="12" y="16" text-anchor="middle" fill="var(--bg)" font-size="10" font-weight="bold">UE</text></svg>',
        'grubhub'   => '<svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28"><circle cx="12" cy="12" r="10"/><text x="12" y="16" text-anchor="middle" fill="var(--bg)" font-size="10" font-weight="bold">GH</text></svg>',
        'yelp'      => '<svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28"><path d="M20.16 12.594l-4.995 1.433a.752.752 0 01-.96-.717V5.586c0-.87 1.044-1.326 1.691-.738l4.264 3.87a1.497 1.497 0 010 2.201zm-7.842 3.483l3.563 3.564a.748.748 0 01-.205 1.198l-5.575 2.784a.749.749 0 01-1.054-.793l2.218-6.349a.753.753 0 011.053-.404zM3.84 2.4l5.523 8.427a.748.748 0 01-.63 1.149H2.4a.747.747 0 01-.72-.94L3.12 2.4a.748.748 0 01.72-.554z"/></svg>',
        'google'    => '<svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>',
        'tiktok'    => '<svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>',
        'website'   => '<svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>',
    ];

    $html = '<section id="connect" class="block-social">';
    $html .= render_section_header($pdo, 'social');
    $html .= '<div class="container">';
    $html .= '<h2 class="section-title">' . e($heading) . '</h2>';
    $html .= '<div class="social-grid">';

    foreach ($links as $link) {
        $platform = strtolower($link['platform_name']);
        $icon = '';
        foreach ($platformIcons as $key => $svg) {
            if (strpos($platform, $key) !== false) {
                $icon = $svg;
                break;
            }
        }
        if (!$icon && $link['icon_class']) {
            $icon = '<i class="' . e($link['icon_class']) . '"></i>';
        }
        if (!$icon) {
            $icon = $platformIcons['website'];
        }

        $html .= '<a href="' . e($link['url']) . '" target="_blank" rel="noopener" class="social-card">';
        $html .= '<span class="social-icon">' . $icon . '</span>';
        $html .= '<span class="social-name">' . e($link['platform_name']) . '</span>';
        $html .= '</a>';
    }

    $html .= '</div></div></section>';
    return $html;
}


// ═══════════════════════════════════════════════════════════════════════
// BLOCK 10: CONTACT FORM
// ═══════════════════════════════════════════════════════════════════════

function render_contact(PDO $pdo): string {
    $heading    = setting($pdo, 'contact_heading', 'Get in Touch');
    $successMsg = setting($pdo, 'contact_success_msg', 'Thank you! We\'ll get back to you soon.');

    // Handle form submission
    $submitted = false;
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
        $name    = trim($_POST['contact_name'] ?? '');
        $email   = trim($_POST['contact_email'] ?? '');
        $phone   = trim($_POST['contact_phone'] ?? '');
        $message = trim($_POST['contact_message'] ?? '');

        if ($name && $email && $message) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } else {
                $stmt = $pdo->prepare("INSERT INTO contact_submissions (name, email, phone, message) VALUES (:name, :email, :phone, :msg)");
                $stmt->execute(['name' => $name, 'email' => $email, 'phone' => $phone, 'msg' => $message]);
                $submitted = true;
            }
        } else {
            $error = 'Please fill in all required fields.';
        }
    }

    $html = '<section id="contact" class="block-contact">';
    $html .= render_section_header($pdo, 'contact');
    $html .= '<div class="container">';
    $html .= '<h2 class="section-title">' . e($heading) . '</h2>';

    if ($submitted) {
        $html .= '<div class="contact-success"><p>' . e($successMsg) . '</p></div>';
    } else {
        if ($error) {
            $html .= '<div class="contact-error"><p>' . e($error) . '</p></div>';
        }
        $html .= '<form method="POST" class="contact-form" action="#contact">';
        $html .= '<div class="form-row">';
        $html .= '<div class="form-group"><label for="contact_name">Name *</label><input type="text" id="contact_name" name="contact_name" required value="' . e($_POST['contact_name'] ?? '') . '"></div>';
        $html .= '<div class="form-group"><label for="contact_email">Email *</label><input type="email" id="contact_email" name="contact_email" required value="' . e($_POST['contact_email'] ?? '') . '"></div>';
        $html .= '</div>';
        $html .= '<div class="form-group"><label for="contact_phone">Phone</label><input type="tel" id="contact_phone" name="contact_phone" value="' . e($_POST['contact_phone'] ?? '') . '"></div>';
        $html .= '<div class="form-group"><label for="contact_message">Message *</label><textarea id="contact_message" name="contact_message" rows="5" required>' . e($_POST['contact_message'] ?? '') . '</textarea></div>';
        $html .= '<button type="submit" name="contact_submit" value="1" class="btn btn-primary">Send Message</button>';
        $html .= '</form>';
    }

    $html .= '</div></section>';
    return $html;
}


// ═══════════════════════════════════════════════════════════════════════
// MASTER RENDERER — renders all visible blocks in order
// ═══════════════════════════════════════════════════════════════════════

function render_all_blocks(PDO $pdo): string {
    $blocks = $pdo->query("SELECT block_key FROM blocks WHERE visible = 1 ORDER BY sort_order ASC")->fetchAll();

    $renderers = [
        'hero'           => 'render_hero',
        'about'          => 'render_about',
        'featured'       => 'render_featured',
        'menu'           => 'render_menu',
        'gallery'        => 'render_gallery',
        'hours_location' => 'render_hours_location',
        'testimonials'   => 'render_testimonials',
        'cta_banner'     => 'render_cta_banner',
        'social'         => 'render_social',
        'contact'        => 'render_contact',
    ];

    $html = '';
    foreach ($blocks as $b) {
        $key = $b['block_key'];
        if (isset($renderers[$key])) {
            $html .= $renderers[$key]($pdo);
        }
    }
    return $html;
}
