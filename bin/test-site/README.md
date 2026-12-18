# Test site tools (pbfredo.local)

Dev only, never shipped (`bin/` is in `.distignore`). How to use them for a check: `docs/TESTING.md`.

| File | What it does |
| --- | --- |
| `pbf-test-site.php` | Loads the rest. Applies the switches, shows the switch bar (bottom left, admins only). |
| `switches.php` | Every settings switch: which Customizer settings / Premium Theme Settings it changes, for viewing only. |
| `test-index.php` | The Test Index (`[pbf_test_index]` on the private page `/test-index/`): every feature, linked. |
| `build-content.php` | Makes the test content. Safe to run again (updates its own items, never touches others). |
| `build-lifterlms.php` | The LifterLMS part of it (loaded by `build-content.php`). |

## Install (once per site)

The must-use plugin `wp-content/mu-plugins/pbf-test-site.php` on the test site loads `pbf-test-site.php`:

```php
<?php
/**
 * Plugin Name: PBF test site
 * Description: Settings switches, switch bar and Test Index for pbfredo.local. The code lives in the theme repo: bin/test-site/ (see its README).
 */

$pbf_test_site = WP_CONTENT_DIR . '/themes/page-builder-framework/bin/test-site/pbf-test-site.php';

if ( file_exists( $pbf_test_site ) ) {
	require $pbf_test_site;
}
```

Then make the content, in `app/public` (MySQL on port 10047, GD for the images):

```
php -d memory_limit=1024M -d extension=mysqli -d extension=gd -d mysqli.default_port=10047 wp-content/themes/page-builder-framework/bin/test-site/build-content.php
```

## Switches

- `?pbf=sticky` turns a switch on, `?pbf=sticky+off-canvas+rtl` several (in links, write `+` as `%2B`). A cookie keeps
  them on while clicking around; `?pbf=off` (or "Turn off" in the switch bar) ends them.
- They only filter settings for the current visitor: nothing is saved, the stored Customizer CSS is bypassed, and they
  never apply in the admin or the Customizer (so whatever is saved there is the real settings).
- A new switch: add it to `switches.php` (`mods` = Customizer settings, `settings` = Premium's Theme Settings, `menus`
  = menu locations, `options` = WordPress options, `rtl`, `admin_bar`, `user`, `remove` = actions to take out) and link it from `test-index.php`.
- `logged-out` and `student` show the site as someone else (only the student test account, nobody who can edit). What
  you submit while `student` is on is saved for the student (a finished lesson, a quiz attempt, an order).

## Content (made by build-content.php)

Everything is marked with `_pbf_test` (post meta) so the script finds and updates it.

- 16 drawn images (8 wide, 8 square), featured on most sample posts (every third stays without), the test pages,
  products (every fourth keeps the placeholder; every second has a gallery for Premium's image flip) and downloads.
- A second author, Alex Writer (`pbf-test-author`, role Author, bio; random password, never used to log in).
- Blog: categories Guides › Advanced guides, tags, a sticky post, a password-protected post (password `test`), a post
  in three pages, a very long title, a post by the second author, comments closed, a hand-written excerpt, a long
  discussion (replies, post author, pingback).
- "Test pages" (`/test-pages/`): one page per page option (full width, contained, custom width, no title, no header and
  footer, sidebar left / right, transparent header, comments, split into pages), a page three levels deep, Premium
  shortcodes, Premium Custom Sections (with its own child page for the header and footer replacements).
- Premium Custom Sections: five in hooks and two replacing header and footer, each shown on its test page only.
- The main menu ("Main Menu", the one in the main menu location) is rebuilt every run: Blog, Pages, Shop, EDD and
  Test Index, every test page sorted under them. The menu itself stays, so its location doesn't change.
- Menus: "Test menu (all features)" (4 levels, descriptions, a long label, a 4-column mega menu with an image) and
  "Test small menu" (pre-header and footer). Not assigned: the `menus` and `test-menu` switches put them in place.
- Widgets in every widget area that was empty (shop, product, Filter sidebar, EDD, LifterLMS, footer columns 2–5).
- WooCommerce: upsells and cross-sells on the Hoodie.
- LifterLMS: "Test course" (classic layout, 3 sections, 7 lessons: free, with image, long title, prerequisite,
  available later; a quiz with every question type; 4 prices; 2 instructors; reviews), a course in the block layout,
  one course per state (finished, free, full, starts later, enrollment closed, prerequisite, empty) and 3 more for a
  second catalog page; 3 memberships; coupon `TEST10`; a certificate and an achievement. The student Sam Student
  (`pbf-test-student`, random password) has progress, a failed and a passed quiz attempt, two orders and both awards.
  Pages: shortcodes, registration, members only. It also saves LifterLMS's own page settings (catalogs, checkout,
  dashboard) and turns its Manual payment method on.
- The Test Index page (private).
