# Testing: checking changes on pbfredo.local

How-to for the checks the playbook asks for (`PLAYBOOK.md`). The rules are there; this file is the "how".

## What to check (for every change, the directions it can reach)

Go through the list, check what the change can reach, and say what was and wasn't checked.

1. **Default look** (nothing set): the pages it touches, also empty states (empty cart, no results, no orders).
2. **Customizer settings** that style it or its siblings: default and a test value, live and in the preview; edge
   values (0, huge, empty, a number without "px").
3. **Customizer output**: nothing printed at defaults, no duplicate or dead rules, CSS in the page and as a file, load
   order (saved settings win).
4. **Global settings reach it**: colors, Theme Buttons, fonts, corner radius, fields, page width, custom breakpoints,
   sidebars, transparent and sticky header.
5. **Widths**: desktop (above 1024px), tablet, phone; no sideways scrolling, tap sizes.
6. **Keyboard and screen readers**: focus ring, Tab order, Enter/Space/Escape, names of buttons and links.
7. **Interactions**: hover (fades like its siblings?), click, add to cart, remove, quantity, coupon, popups, infinite
   scroll.
8. **Without things**: the free theme without Premium, Woo only, EDD only, both, our Woo styles switched off
   (`wpbf_woocommerce_scripts` filter or Premium's option), no JavaScript.
9. **Premium on the oldest supported theme** (when Premium changes).
10. **Other environments**: right-to-left, long translations, other currencies, logged in vs. out.
11. **Page builders and blocks**: Elementor / Beaver Builder pages, Woo shortcodes and blocks in pages.
12. **Existing sites**: a site with older saved settings (values saved at old defaults).
13. **Speed**: only needed files load per page, nothing jumps while loading.

## The site

- **pbfredo.local** (Local) is the test site for every part of the theme, for good. Theme and Premium there are the
  git clones (`wp-content/themes/page-builder-framework`, `wp-content/plugins/wpbf-premium`, branch master).
  pbf.local is an old site with its own copies: don't work there.
- **Test content stays** (the user's decision), and more may be added. Don't delete it:
  - WooCommerce: 18 sample products (some on sale, 2 out of stock; `/product/hoodie/` variable,
    `/product/logo-collection/` grouped, `/product/wordpress-pennant/` external). Pages: `/shop/`, `/cart/` and
    `/checkout/` (blocks), `/classic-cart/` and `/classic-checkout/` (shortcodes), `/my-account/`, "Woo Blocks".
    Check payments and Cash on delivery on.
  - EDD: 4 downloads, test mode, `/downloads/`, `/buy-buttons/` (shortcodes), its own login page.
  - Blog: 30 posts "Sample post 01–30" in the category "Sample Posts" (3 pages of page numbers), a "Sample Posts" item
    in the main menu, a block widget with a Heading block in the widget footer.
  - Main menu: Shop (with sub menus), Downloads, Sample Posts. No menu is assigned to the mobile menu location.
- Adding to the cart for a check is fine; empty it again afterwards (the remove links on `/classic-cart/`).
- The admin isn't logged in in the browser pane. For the Customizer, ask the user to log in there (never type
  passwords).

## Test values without changing anything

A temporary mu-plugin `wp-content/mu-plugins/zz-<name>.php` that only acts on a query parameter (`?t=<name>`), so
normal page views stay untouched. Delete it afterwards and load a page to check no test value shows.

```php
<?php
// Temporary test helper (what it's for). Delete afterwards.
if ( empty( $_GET['t'] ) || 'name' !== $_GET['t'] ) { return; }
add_filter( 'wpbf_cache_customizer_css', '__return_false' ); // Or test values get stored for everyone.
add_filter( 'theme_mod_button_primary_bg_color', function () { return '#dc2626'; } );
```

- **Customizer settings:** `theme_mod_<id>` filters as above. Always with the cache line.
- **Plugins off** for one request: filter `option_active_plugins` and remove `wpbf-premium/wpbf-premium.php`,
  `woocommerce/woocommerce.php`, `easy-digital-downloads-pro/easy-digital-downloads.php` or `lifterlms/lifterlms.php`.
  With Woo or EDD off the home page redirects: test on `/blog/`.
- **Premium's Theme Settings** (`wpbf_settings` option, e.g. performance options, transparent header per page type):
  filter `option_wpbf_settings`.
- **Right-to-left:** on `init` set `$GLOBALS['wp_locale']->text_direction = 'rtl'` and `wp_styles()->text_direction =
  'rtl'` (otherwise WooCommerce's RTL stylesheets don't load).
- **Customizer CSS as a file:** filter `wpbf_css_output` to `'file'`; delete `wp-content/uploads/page-builder-framework/`
  afterwards.
- **A menu in a location:** filter `theme_mod_nav_menu_locations` (e.g. the main menu as mobile menu).
- **An older theme release** (e.g. Premium on theme 2.13; 2.12.2 is the oldest that runs Premium's normal code,
  older ones get its frozen fallback): `git archive 2.13 | tar -x -C ../zz-pbf-213` into a
  temporary theme folder, then in the helper filter `template` and `stylesheet` to `zz-pbf-213`, and
  `pre_option_theme_mods_zz-pbf-213` to return `get_option( 'theme_mods_page-builder-framework' )` (settings are stored
  per theme folder). Delete the folder and the helper afterwards.
- **Markup to test against** (a classic widget title, a heading with an editor color): add it to the page with
  JavaScript in the browser for the check; nothing saved.

## In the browser pane

- **Width:** the pane is about 1024px wide, which is still the tablet/phone header (the desktop menu starts above
  1024px). Desktop checks: set the viewport to 1400×900. Tablet 768, phone 375. Reset afterwards.
- **Hover:** hover the element (by its ref from `find`), then read `getComputedStyle`. A fade is running when a value
  read right away differs from one read 0.4s later.
- **Fading colors:** the theme fades link colors (0.2s); a hidden pane can freeze a fade and a read shows the old value.
  Set `el.style.transition = 'none'` before reading.
- **New built CSS/JS not showing:** asset URLs keep the same `?ver=`; fetch the file once with `{cache: 'reload'}` and
  reload the page.
- **Keyboard:** focus the element before, press Tab, check `document.activeElement` and `:focus-visible`.
- **Screen reader names:** the pane's `find` doesn't read names from visually hidden text; check the markup (a
  `.screen-reader-text` span inside the button) instead.
- The pane may be shared with other sessions: a test cookie set elsewhere can change pages for everyone. Check
  `document.cookie` and which theme folder the stylesheets come from before trusting a check.

## The Customizer

- **After changing Customizer CSS code** (`inc/customizer/styles/*.php`, Premium too), delete the stored CSS, or the
  old CSS keeps showing (the cache key only changes with a version bump):
  `php -d memory_limit=512M -d extension=mysqli -d mysqli.default_port=10047 -r "require 'wp-load.php'; delete_option('wpbf_customizer_css_cache');"`
  (run in `app/public`).
- **The printed CSS:** `curl -s <page> | sed -n '/id="wpbf-customizer-inline-css"/,/<\/style>/p'`. A rule only prints
  when its setting differs from the schema default.
- **Live preview** (needs the user's login): in the Customizer, `wp.customize('<id>').set(value)` and read the preview
  frame (`document.querySelector('#customize-preview iframe').contentDocument`). Never publish; set every value back,
  leave with the browser's "leave anyway", and check no draft was stored
  (`get_posts( array( 'post_type' => 'customize_changeset', 'post_status' => 'any' ) )` is empty).

## Commands

- PHP with WordPress loaded (MySQL on port 10047): `php -d memory_limit=512M -d extension=mysqli
  -d mysqli.default_port=10047 script.php` with `require 'wp-load.php';` (run in `app/public`).
- Build: theme `pnpm build:assets` (styles and scripts) or `pnpm build`; Premium `pnpm build`. The build may rewrite
  line endings of untouched files: restore those (`git checkout -- <file>`) when the diff shows nothing else.
- Code check: `composer lint` in each repo. PHP errors: `C:\Users\david\Local Sites\pbfredo\logs\php\error.log`.
