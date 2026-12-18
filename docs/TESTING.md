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
- **The Test Index** (`/test-index/`, private, admins only) lists every core feature of the theme and Premium, each
  linked to the page and switch that shows it. Start every check there. The tools behind it (switches, content
  script) are in `bin/test-site/` (its `README.md` lists all test content).
- **Test content stays** (the user's decision), and more may be added. Don't delete it:
  - The front page "Elements": every element the theme styles, one section each.
  - Blog: 30 posts "Sample post 01–30" (category "Sample Posts", 3 pages of page numbers) plus special posts (sticky,
    password `test`, split into pages, long title, second author, comments closed, excerpt, long discussion).
  - "Test pages" (`/test-pages/`): a page per page option, Premium shortcodes, Premium Custom Sections.
  - WooCommerce: 18 sample products (some on sale, 2 out of stock, most with images; `/product/hoodie/` variable with
    upsells, `/product/logo-collection/` grouped, `/product/wordpress-pennant/` external). Pages: `/shop/`, `/cart/`
    and `/checkout/` (blocks), `/classic-cart/` and `/classic-checkout/` (shortcodes), `/my-account/`, "Woo Blocks".
    Check payments and Cash on delivery on.
  - EDD: 4 downloads, test mode, `/downloads/`, `/buy-buttons/` (shortcodes), its own login page.
  - LifterLMS: 12 courses (one per state: free, full, starts later, closed, prerequisite, finished, block layout, no
    image …), lessons of every kind, a quiz with every question type, 3 memberships, prices, coupon `TEST10`, its
    catalogs, checkout (`/purchase/`, Manual payment on) and dashboard (`/dashboard/`), and the student Sam Student
    with progress, quiz attempts, orders, a certificate and an achievement. See them with the `student` switch; admins
    skip LifterLMS's locks, so use `logged-out` for the visitor's view.
  - Main menu ("Main Menu", rebuilt by the content script): Blog (archives, special posts), Pages (Elements, page
    options, Premium, LifterLMS), Shop (categories, shop pages, product types, cart and checkout, My Account), EDD
    (categories, downloads, checkout, account, blocks), Test Index. No menu in the mobile, pre-header and footer
    locations: the `menus` switch fills them (phone = the main menu), `test-menu` puts the feature test menu (4
    levels, descriptions, mega menu) in place.
- **To make the content again** (e.g. on a fresh site): `bin/test-site/README.md`.
- Adding to the cart for a check is fine; empty it again afterwards (the remove links on `/classic-cart/`).
- The admin isn't logged in in the browser pane. For the Customizer, ask the user to log in there (never type
  passwords).

## Switches: layouts and options without changing anything

`?pbf=<switch>` shows a layout or option for viewing only (e.g. `?pbf=sticky`, several with `+`, in links `%2B`). It
stays on while clicking around (the dark bar at the bottom left says which); `?pbf=off` ends it. Nothing is saved, the
stored Customizer CSS is bypassed, and switches never apply in the admin or the Customizer. The full list is at the end
of the Test Index; a new switch goes into `bin/test-site/switches.php`. Use switches for anything the list covers,
including right-to-left (`rtl`), visitors' view (`no-admin-bar`, or really logged out: `logged-out`), the LifterLMS
student (`student`) and Premium's Theme Settings.

## Test values for one check

For a value no switch covers (a color, a size, an edge case), a temporary mu-plugin
`wp-content/mu-plugins/zz-<name>.php` that only acts on a query parameter (`?t=<name>`), so normal page views stay
untouched. Delete it afterwards and load a page to check no test value shows. (A value needed again and again belongs
in a switch instead.)

```php
<?php
// Temporary test helper (what it's for). Delete afterwards.
if ( empty( $_GET['t'] ) || 'name' !== $_GET['t'] ) { return; }
add_filter( 'wpbf_cache_customizer_css', '__return_false' ); // Or test values get stored for everyone.
add_filter( 'theme_mod_button_primary_bg_color', function () { return '#dc2626'; } );
```

- **Customizer settings:** `theme_mod_<id>` filters as above. Always with the cache line.
- **Query parameter names:** not WordPress's own (`p`, `page`, `tb`, `s`, `cat`, `name`, …): `?tb=1` answers with a
  trackback error instead of the page.
- **Plugins off** for one request: filter `option_active_plugins` and remove `wpbf-premium/wpbf-premium.php`,
  `woocommerce/woocommerce.php`, `easy-digital-downloads-pro/easy-digital-downloads.php` or `lifterlms/lifterlms.php`.
  With Woo or EDD off the home page redirects: test on `/blog/`.
- **Premium's Theme Settings** (`wpbf_settings` option): filter `option_wpbf_settings`.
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
- The pane may be shared with other sessions: a test cookie set elsewhere can change pages for everyone (also the
  `pbf_switch` cookie: the switch bar shows it). Check `document.cookie` and which theme folder the stylesheets come
  from before trusting a check.
- **Every link of the Test Index at once** (status and PHP warnings): list them with
  `pbf_test_index_url()` in a PHP script and `curl` each; only the 404 page and the empty checkout (redirect) aren't 200.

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

## Measuring before/after

For CSS changes that should move nothing (or only what's meant): `bin/measure/` measures every element of every Test
Index page at 1400/768/375, left to right and right to left (box and computed spacing/type values), and compares two
runs. How: its `README.md`. It doesn't reach opened menus, popups, hover or focus: check those by hand.

## Commands

- PHP with WordPress loaded (MySQL on port 10047): `php -d memory_limit=512M -d extension=mysqli
  -d mysqli.default_port=10047 script.php` with `require 'wp-load.php';` (run in `app/public`).
- Build: theme `pnpm build:assets` (styles and scripts) or `pnpm build`; Premium `pnpm build`. The build may rewrite
  line endings of untouched files: restore those (`git checkout -- <file>`) when the diff shows nothing else.
- Code check: `composer lint` in each repo. PHP errors: `C:\Users\david\Local Sites\pbfredo\logs\php\error.log`.
