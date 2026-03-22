<?php
/**
 * Food to Web — Template Definitions
 *
 * Each template defines: colors, fonts, style parameters.
 * Templates are pure CSS themes — same HTML structure, different look.
 */

function get_templates(): array {
    return [
        'bold' => [
            'name'        => 'Bold & Bold',
            'description' => 'High-contrast orange on black. Perfect for soul food, BBQ, and bold brands.',
            'category'    => 'Soul Food / BBQ',
            'colors'      => [
                'primary'      => '#ff5e00',
                'primary_light'=> '#ff7a2e',
                'bg'           => '#1a1a1a',
                'surface'      => '#111111',
                'black'        => '#0a0a0a',
                'border'       => '#222222',
                'text'         => '#ffffff',
                'text_muted'   => '#999999',
                'text_dim'     => '#666666',
            ],
            'fonts' => [
                'heading' => "'Archivo Black', sans-serif",
                'body'    => "'Archivo', sans-serif",
                'url'     => 'https://fonts.googleapis.com/css2?family=Archivo+Black&family=Archivo:wght@400;700;900&display=swap',
            ],
            'style' => [
                'skew'           => '-15deg',
                'border_radius'  => '0px',
                'hero_style'     => 'dark',
                'button_skew'    => '-5deg',
            ],
        ],

        'diner' => [
            'name'        => 'Classic Diner',
            'description' => 'Retro red and cream. Great for diners, burger joints, and comfort food.',
            'category'    => 'Diner / Burgers',
            'colors'      => [
                'primary'      => '#d32f2f',
                'primary_light'=> '#ef5350',
                'bg'           => '#faf3e0',
                'surface'      => '#fff8e7',
                'black'        => '#2c1810',
                'border'       => '#e0d5c0',
                'text'         => '#2c1810',
                'text_muted'   => '#8b7355',
                'text_dim'     => '#b09070',
            ],
            'fonts' => [
                'heading' => "'Fredoka One', sans-serif",
                'body'    => "'Nunito', sans-serif",
                'url'     => 'https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;700;900&display=swap',
            ],
            'style' => [
                'skew'           => '0deg',
                'border_radius'  => '12px',
                'hero_style'     => 'light',
                'button_skew'    => '0deg',
            ],
        ],

        'fresh' => [
            'name'        => 'Fresh & Clean',
            'description' => 'Green and white minimalism. Ideal for salad bars, juice shops, and health food.',
            'category'    => 'Health Food / Salads',
            'colors'      => [
                'primary'      => '#2e7d32',
                'primary_light'=> '#4caf50',
                'bg'           => '#f5f9f5',
                'surface'      => '#ffffff',
                'black'        => '#1b2e1b',
                'border'       => '#c8e6c9',
                'text'         => '#1b2e1b',
                'text_muted'   => '#689f6a',
                'text_dim'     => '#97c299',
            ],
            'fonts' => [
                'heading' => "'Poppins', sans-serif",
                'body'    => "'Inter', sans-serif",
                'url'     => 'https://fonts.googleapis.com/css2?family=Poppins:wght@700;900&family=Inter:wght@400;700&display=swap',
            ],
            'style' => [
                'skew'           => '0deg',
                'border_radius'  => '16px',
                'hero_style'     => 'light',
                'button_skew'    => '0deg',
            ],
        ],

        'pizzeria' => [
            'name'        => 'Pizzeria',
            'description' => 'Warm red and dark tones. Made for pizza shops and Italian eateries.',
            'category'    => 'Pizza / Italian',
            'colors'      => [
                'primary'      => '#c62828',
                'primary_light'=> '#e53935',
                'bg'           => '#1a1210',
                'surface'      => '#2a1f1a',
                'black'        => '#0d0a08',
                'border'       => '#3d2e25',
                'text'         => '#ffeedd',
                'text_muted'   => '#c4a882',
                'text_dim'     => '#7a6050',
            ],
            'fonts' => [
                'heading' => "'Passion One', sans-serif",
                'body'    => "'Open Sans', sans-serif",
                'url'     => 'https://fonts.googleapis.com/css2?family=Passion+One:wght@400;700;900&family=Open+Sans:wght@400;700&display=swap',
            ],
            'style' => [
                'skew'           => '-8deg',
                'border_radius'  => '4px',
                'hero_style'     => 'dark',
                'button_skew'    => '-3deg',
            ],
        ],

        'subshop' => [
            'name'        => 'Sub Shop',
            'description' => 'Yellow and navy energy. Built for sub shops, delis, and sandwich spots.',
            'category'    => 'Subs / Deli',
            'colors'      => [
                'primary'      => '#ffc107',
                'primary_light'=> '#ffd54f',
                'bg'           => '#0d1b2a',
                'surface'      => '#1b2838',
                'black'        => '#060e18',
                'border'       => '#2a3f55',
                'text'         => '#ffffff',
                'text_muted'   => '#8899aa',
                'text_dim'     => '#556677',
            ],
            'fonts' => [
                'heading' => "'Oswald', sans-serif",
                'body'    => "'Source Sans 3', sans-serif",
                'url'     => 'https://fonts.googleapis.com/css2?family=Oswald:wght@700&family=Source+Sans+3:wght@400;700;900&display=swap',
            ],
            'style' => [
                'skew'           => '-10deg',
                'border_radius'  => '6px',
                'hero_style'     => 'dark',
                'button_skew'    => '-5deg',
            ],
        ],

        'finedining' => [
            'name'        => 'Fine Dining',
            'description' => 'Elegant gold on charcoal. For upscale restaurants and wine bars.',
            'category'    => 'Upscale / Wine Bar',
            'colors'      => [
                'primary'      => '#c9a84c',
                'primary_light'=> '#e0c068',
                'bg'           => '#1c1c1c',
                'surface'      => '#262626',
                'black'        => '#111111',
                'border'       => '#333333',
                'text'         => '#f0e8d8',
                'text_muted'   => '#a09080',
                'text_dim'     => '#665544',
            ],
            'fonts' => [
                'heading' => "'Playfair Display', serif",
                'body'    => "'Lato', sans-serif",
                'url'     => 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Lato:wght@400;700&display=swap',
            ],
            'style' => [
                'skew'           => '0deg',
                'border_radius'  => '2px',
                'hero_style'     => 'dark',
                'button_skew'    => '0deg',
            ],
        ],

        'taqueria' => [
            'name'        => 'Taqueria',
            'description' => 'Warm terracotta and earthy tones. Perfect for Mexican restaurants and taquerias.',
            'category'    => 'Mexican / Latin',
            'colors'      => [
                'primary'      => '#e65100',
                'primary_light'=> '#ff8a50',
                'bg'           => '#fff3e0',
                'surface'      => '#ffe0b2',
                'black'        => '#3e2723',
                'border'       => '#d7ccc8',
                'text'         => '#3e2723',
                'text_muted'   => '#8d6e63',
                'text_dim'     => '#bcaaa4',
            ],
            'fonts' => [
                'heading' => "'Alfa Slab One', serif",
                'body'    => "'Roboto', sans-serif",
                'url'     => 'https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=Roboto:wght@400;700&display=swap',
            ],
            'style' => [
                'skew'           => '-5deg',
                'border_radius'  => '8px',
                'hero_style'     => 'light',
                'button_skew'    => '0deg',
            ],
        ],

        'seafood' => [
            'name'        => 'Seafood Shack',
            'description' => 'Coastal blue and sandy white. For seafood restaurants and fish markets.',
            'category'    => 'Seafood / Fish Market',
            'colors'      => [
                'primary'      => '#0277bd',
                'primary_light'=> '#039be5',
                'bg'           => '#f5f5f0',
                'surface'      => '#ffffff',
                'black'        => '#0d2137',
                'border'       => '#b0c4d8',
                'text'         => '#0d2137',
                'text_muted'   => '#5b7b95',
                'text_dim'     => '#90a8bc',
            ],
            'fonts' => [
                'heading' => "'Patua One', serif",
                'body'    => "'Merriweather Sans', sans-serif",
                'url'     => 'https://fonts.googleapis.com/css2?family=Patua+One&family=Merriweather+Sans:wght@400;700&display=swap',
            ],
            'style' => [
                'skew'           => '0deg',
                'border_radius'  => '10px',
                'hero_style'     => 'light',
                'button_skew'    => '0deg',
            ],
        ],

        'cafe' => [
            'name'        => 'Cafe & Bakery',
            'description' => 'Warm brown and cream. Ideal for coffee shops, bakeries, and brunch spots.',
            'category'    => 'Cafe / Bakery',
            'colors'      => [
                'primary'      => '#6d4c41',
                'primary_light'=> '#8d6e63',
                'bg'           => '#fdf8f0',
                'surface'      => '#fff5e6',
                'black'        => '#3e2723',
                'border'       => '#d7ccc8',
                'text'         => '#3e2723',
                'text_muted'   => '#8d6e63',
                'text_dim'     => '#bcaaa4',
            ],
            'fonts' => [
                'heading' => "'Cormorant Garamond', serif",
                'body'    => "'Nunito Sans', sans-serif",
                'url'     => 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Nunito+Sans:wght@400;700&display=swap',
            ],
            'style' => [
                'skew'           => '0deg',
                'border_radius'  => '20px',
                'hero_style'     => 'light',
                'button_skew'    => '0deg',
            ],
        ],

        'asian' => [
            'name'        => 'Asian Fusion',
            'description' => 'Bold red and dark. For Asian restaurants, sushi bars, and noodle shops.',
            'category'    => 'Asian / Sushi',
            'colors'      => [
                'primary'      => '#b71c1c',
                'primary_light'=> '#e53935',
                'bg'           => '#121212',
                'surface'      => '#1e1e1e',
                'black'        => '#0a0a0a',
                'border'       => '#2c2c2c',
                'text'         => '#f5f5f5',
                'text_muted'   => '#9e9e9e',
                'text_dim'     => '#616161',
            ],
            'fonts' => [
                'heading' => "'Bebas Neue', sans-serif",
                'body'    => "'Noto Sans', sans-serif",
                'url'     => 'https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Noto+Sans:wght@400;700&display=swap',
            ],
            'style' => [
                'skew'           => '-12deg',
                'border_radius'  => '0px',
                'hero_style'     => 'dark',
                'button_skew'    => '-5deg',
            ],
        ],
    ];
}

/**
 * Get CSS custom properties for a given template key.
 */
function get_template_css(string $templateKey): string {
    $templates = get_templates();
    $t = $templates[$templateKey] ?? $templates['bold'];
    $c = $t['colors'];
    $st = $t['style'];

    return ":root {
    --primary: {$c['primary']};
    --primary-light: {$c['primary_light']};
    --bg: {$c['bg']};
    --surface: {$c['surface']};
    --black: {$c['black']};
    --border: {$c['border']};
    --text: {$c['text']};
    --text-muted: {$c['text_muted']};
    --text-dim: {$c['text_dim']};
    --font-heading: {$t['fonts']['heading']};
    --font-body: {$t['fonts']['body']};
    --skew: {$st['skew']};
    --radius: {$st['border_radius']};
    --btn-skew: {$st['button_skew']};
}";
}

/**
 * Get the Google Fonts URL for a template.
 */
function get_template_font_url(string $templateKey): string {
    $templates = get_templates();
    $t = $templates[$templateKey] ?? $templates['bold'];
    return $t['fonts']['url'];
}

/**
 * Check if template has dark hero.
 */
function is_dark_template(string $templateKey): bool {
    $templates = get_templates();
    $t = $templates[$templateKey] ?? $templates['bold'];
    return ($t['style']['hero_style'] ?? 'dark') === 'dark';
}
