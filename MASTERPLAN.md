# Food to Web — Master Plan

## What It Is
A self-hosted PHP restaurant website builder. One upload to shared hosting, run the installer, pick a template, toggle blocks on/off, fill in your content — done. Zero frameworks, zero dependencies beyond PHP 8+ and MySQL.

---

## Architecture

```
foodtoweb/
  config.php          — DB creds, admin password, upload settings, PDO helper
  install.php         — Creates all tables, seeds sample data, self-deletes
  templates.php       — 10 template definitions (colors, fonts, style params)
  blocks.php          — 10 block rendering functions (HTML output)
  index.php           — Public site engine: loads template CSS + renders blocks in order
  admin.php           — Admin dashboard: manage everything from one page
  uploads/
    .htaccess         — Security: blocks script execution, allows only images
```

### Why This Structure
- **Single folder upload** — works on any cPanel/Hostinger shared host
- **No router, no framework** — index.php IS the site, admin.php IS the dashboard
- **Templates are CSS-only** — same HTML, different look via CSS custom properties
- **Blocks are reorderable** — stored in `blocks` table with sort_order + visible flag

---

## 10 Templates

| Key         | Name           | Vibe                        | Colors              |
|-------------|----------------|-----------------------------|---------------------|
| bold        | Bold & Bold    | Soul food, BBQ              | Orange / Black      |
| diner       | Classic Diner  | Burger joints, diners       | Red / Cream         |
| fresh       | Fresh & Clean  | Salad bars, health food     | Green / White       |
| pizzeria    | Pizzeria       | Pizza shops, Italian        | Red / Dark wood     |
| subshop     | Sub Shop       | Delis, sandwich spots       | Yellow / Navy       |
| finedining  | Fine Dining    | Upscale, wine bars          | Gold / Charcoal     |
| taqueria    | Taqueria       | Mexican, Latin              | Terracotta / Cream  |
| seafood     | Seafood Shack  | Fish markets, coastal       | Blue / Sandy white  |
| cafe        | Cafe & Bakery  | Coffee shops, brunch        | Brown / Cream       |
| asian       | Asian Fusion   | Sushi, noodle shops         | Red / Black         |

Each template defines:
- Color palette (9 CSS custom properties)
- Font pair (heading + body from Google Fonts)
- Style params (skew angle, border-radius, button skew, hero light/dark)

---

## 10 Homepage Blocks

| Key            | Name                  | What It Shows                                      |
|----------------|-----------------------|----------------------------------------------------|
| hero           | Hero / Header         | Big title or logo, tagline, CTA buttons, order dropdown, call ribbon |
| about          | About Us              | Image with caption, heading, subtitle, body text, phone/email buttons |
| featured       | Featured Items        | Today's specials with fire icon, cards with images  |
| menu           | Menu                  | Full menu in 2 columns, category-specific rendering |
| gallery        | Photo Gallery         | Responsive image grid with hover captions           |
| hours_location | Hours & Location      | Hours table + address + Google Maps embed            |
| testimonials   | Testimonials          | Customer reviews with star ratings                  |
| cta_banner     | Call to Action Banner  | Big bold banner with heading, text, and button      |
| social         | Social & Order Links  | Grid of social/ordering platform links with icons   |
| contact        | Contact Form          | Name, email, phone, message — stores to DB          |

Each block:
- Can be shown/hidden from admin
- Can be reordered by drag (sort_order in DB)
- Has its own section image header (optional image + ribbon caption)
- Adapts to the active template's CSS variables

---

## Database Schema (12 tables)

1. **settings** — key/value pairs for all site text, template choice, toggles
2. **blocks** — block_key, label, sort_order, visible
3. **menu_categories** — id, name, subtitle, sort_order, visible
4. **menu_items** — id, category_id (FK), name, description, price, image_path, visible, sort_order
5. **gallery_images** — id, image_path, caption, sort_order, visible
6. **hours** — id, day_name, open_time, close_time, is_closed, sort_order
7. **social_links** — id, platform_name, url, icon_class, visible, sort_order
8. **cta_buttons** — id, label, url, style (primary/secondary/outline), visible, sort_order
9. **featured_items** — id, name, description, price, image_path, visible, sort_order
10. **section_images** — id, section_key (unique), image_path, caption, visible
11. **testimonials** — id, author, role, content, rating, visible, sort_order
12. **contact_submissions** — id, name, email, phone, message, created_at, is_read

---

## Admin Dashboard Sections

Single-page accordion layout:
1. **Template Picker** — visual grid of 10 templates, click to activate
2. **Site Settings** — site name, hero title/tagline/image/logo, call ribbon, contact info, footer text
3. **Block Manager** — toggle blocks on/off, drag to reorder
4. **About Section** — heading, subtitle, body, image upload, caption
5. **Featured Items** — add/edit/delete specials
6. **Menu Manager** — categories + items CRUD
7. **Photo Gallery** — upload/delete images with captions
8. **Business Hours** — edit open/close for each day
9. **Testimonials** — add/edit/delete reviews
10. **Social & Order Links** — manage platform links
11. **CTA Buttons** — hero buttons + banner button config
12. **Contact Submissions** — view/mark-read incoming messages
13. **Section Header Images** — upload images with ribbon captions per block

---

## Security

- Admin login via password constant in config.php (session-based)
- All DB queries use PDO prepared statements
- File uploads: MIME validation, extension whitelist, randomized filenames
- uploads/.htaccess blocks PHP execution
- htmlspecialchars on all output
- PRG pattern on all POST actions
- CSRF protection via session token on all forms

---

## Files Completed

- [x] config.php
- [x] templates.php
- [x] install.php
- [x] blocks.php (10 block renderers + master renderer)
- [ ] index.php
- [ ] admin.php
- [ ] uploads/.htaccess

---

## Continuation Prompt

Use this prompt to continue building in the next chat session:

```
Continue building the Food to Web restaurant website builder. Read MASTERPLAN.md
for full context. The following files are complete: config.php, templates.php,
install.php, blocks.php.

Next steps — create these files in order:

1. **index.php** — Public site engine. Loads config, templates, blocks. Outputs
   full HTML page: doctype, head (Google Fonts, template CSS vars, all component
   styles), body that calls render_all_blocks(), plus a footer section. Include
   all CSS inline in a <style> tag — responsive, mobile-first, using the CSS
   custom properties from templates.php. Include minimal JS for: mobile nav
   toggle, order dropdown, smooth scroll, gallery lightbox.

2. **admin.php** — Full admin dashboard. Single-page accordion layout with
   session-based auth (password from config.php). CSRF tokens on all forms.
   Sections: template picker, site settings, block manager (reorder + toggle),
   about editor, featured items CRUD, menu manager (categories + items CRUD with
   image upload), gallery manager, hours editor, testimonials CRUD, social links
   CRUD, CTA buttons, contact submissions viewer, section header images. All
   file uploads go to uploads/ with MIME validation + random filenames. PRG
   pattern on all POST actions. Include all admin CSS inline.

3. **uploads/.htaccess** — Block PHP execution, allow only image files.

After creating all files, test PHP syntax with `php -l` on each file.
```

---

## Future Additions

- **Multi-language support** — settings table can store per-language values
- **Custom CSS editor** — textarea in admin for overrides
- **Menu PDF export** — generate printable PDF from menu data
- **Online ordering integration** — built-in cart or deeper DoorDash/UberEats API
- **Reservation system** — date/time picker block with email notifications
- **Email notifications** — notify admin on new contact submissions
- **SEO settings** — meta description, OG tags, structured data (Restaurant schema)
- **Analytics widget** — simple page view counter in admin
- **Multi-page support** — separate pages for menu, about, etc.
- **Image optimization** — auto-resize uploads, WebP conversion
- **Backup/export** — one-click DB + files export from admin
- **Theme customizer** — color picker to tweak any template's colors live
- **Menu item tags** — spicy, vegetarian, gluten-free badges
- **Popup/announcement banner** — dismissible site-wide announcement
- **Loyalty/rewards mention** — block for promoting loyalty programs
- **Events calendar** — upcoming events block (live music, specials nights)
- **Job listings** — simple "We're hiring" block
- **Catering info** — dedicated catering inquiry form + menu
