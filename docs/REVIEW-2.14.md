# Before releasing 2.14: review status and what's left

Hand-over from the session of November 29, 2026 (the user's words: "don't forget anything"). Baseline: theme 2.13 and
Premium 2.11 are public; everything after them on `master` is unreleased (next: theme 2.14). Details of the reviews
live in the session notes folder (outside the repo, may be cleaned up):
`C:\Users\david\AppData\Local\Claude-Data\claude_pzs8sxrjxfjjc\side-session-notes\local_464b3bed-2f0d-4d68-82df-79582ff1d024\`
(`REVIEW-SUMMARY.md`, `review-*.md`, `BROWSER-PASS-SUMMARY.md`, `browser-*.md`, `woo-inventory.md`). Everything still
open is listed below, so this file is enough to continue.

## How we work (agreed with the user)

- `docs/STYLING-RULES.md` for every stylesheet change sites would see: ask first, extend what's there, Customizer reach,
  review your own diff, before/after in the browser, every state and width, accurate upgrade note, show before
  committing, and list what an old stylesheet covered before replacing it.
- Root causes, no fix on top of a fix; remove before adding. For each item: short plan → user's yes → change → check
  in the browser (desktop, tablet, phone; hover, keyboard) → show → commit after the user's yes. Push only when the
  user says "push". Version numbers and design choices are the user's.
- Every change existing sites notice goes into `docs/UPGRADE-NOTES.md` ("Not released yet"), checked, never guessed.
- Release order: theme 2.14 first, then Premium (Premium now warns below theme 2.14 but keeps working from 2.12.2).

## Testing tips (this site: pbfredo.local)

- Test values per request only: a temporary mu-plugin `wp-content/mu-plugins/zz-<name>.php` that acts on a query
  parameter. When it filters `theme_mod_*`, add `add_filter( 'wpbf_cache_customizer_css', '__return_false' );`, or the
  test values get stored in the Customizer CSS cache for everyone (happened once; fixed by deleting the option).
  Delete the helper afterwards and load the home page to check no test value shows.
- Plugins off per request: filter `option_active_plugins` (premium `wpbf-premium/wpbf-premium.php`, woo
  `woocommerce/woocommerce.php`, edd `easy-digital-downloads-pro/easy-digital-downloads.php`, llms
  `lifterlms/lifterlms.php`). With Woo/EDD off the home page redirects: test on `/blog/`.
- Right-to-left per request: on `init` set `$GLOBALS['wp_locale']->text_direction = 'rtl'` AND
  `wp_styles()->text_direction = 'rtl'` (otherwise WooCommerce's RTL stylesheets don't load).
- CSS as a file: filter `wpbf_css_output` to `'file'`; delete `wp-content/uploads/page-builder-framework/` afterwards
  (it didn't exist before).
- After changing Customizer CSS code (`inc/customizer/styles/*.php`), delete the stored CSS so the change shows: the
  cache key doesn't notice code changes before a version bump. PHP CLI for this site needs MySQL port 10047:
  `php -d memory_limit=512M -d extension=mysqli -d mysqli.default_port=10047 -r "require 'wp-load.php'; delete_option('wpbf_customizer_css_cache');"`
  (run in `app/public`). At release the version bump changes the key, so customers aren't affected.
- `bin/snapshot/` runs against another local site (pbf.local, its own theme copy): not usable here.
- Pages: `/classic-cart/`, `/classic-checkout/` (shortcode versions), `/cart/`, `/checkout/` (blocks), `/my-account/`,
  `/downloads/`, `/product/hoodie/` (variable, sale, attributes), `/product/logo-collection/` (grouped),
  `/product/wordpress-pennant/` (external), `/buy-buttons/` (EDD shortcodes). The admin isn't logged in in the browser
  pane (don't log in). Adding a product to the cart for a check is fine; empty it again afterwards.
- Browser pane quirk: the theme fades link colors (0.2s); in a hidden pane the fade can freeze and a computed color
  reads the old value. Check with `el.style.transition = 'none'`.

## Done since 2.13 (this session and before), for context

Code review of everything after 2.13 (theme + Premium, 8 areas) and its five site-breaking fixes; small leftovers;
upgrade notes completed; Ajax add-to-cart notices in their own style; browser pass of all areas (7 sessions);
complete comparison of 2.13's WooCommerce styles with the new layer and 2.13's look restored for 19 parts plus
Customizer reach (tabs, breadcrumbs, phone field pairs); Quick View hidden on out-of-stock products (Premium); sale
badge mirrors on right-to-left; Customizer CSS always last after every theme/Premium stylesheet (tested in all plugin
combinations, inline and file, old/new Premium). All pushed (theme 2d442fb0, Premium 2512b63).

## 1. Decisions for the user (ask one at a time)

1. **Accent Color and the shop**: the sale badge, WooCommerce buttons, price filter, notices and everything else on
   `var(--accent-color)` follow Premium's global accent color, not the theme's Customizer "Accent Color"
   (`page_accent_color` only prints rules for `a`, `.bypostauthor`, `.wpbf-button-primary`). Option: the Accent Color
   also sets `--accent-color` (then everything follows it; bigger change), or keep it and correct the notes.
   **The upgrade notes are wrong on this until decided**: "WooCommerce sale badge … follows the Accent Color" (true
   only for Premium's global accent) and "links and primary buttons can stay the old blue" (only the theme's own
   buttons, not Woo/EDD's).
2. **WooCommerce's own CSS on every page** (~+10 KB gzipped on non-shop pages; 2.13 loaded the theme's copies). Accept
   (Woo's default; Premium's "Remove WooCommerce scripts & styles" option removes it outside shop pages) and say so in
   the notes, or load it only on shop pages.
3. **Cart menu items**: WooCommerce's shows "Cart $0.00 -" by default (old default), EDD's only the icon (new options,
   off by default). Align?
4. **EDD notices** (`.edd-alert*`, red box with full border, rounded) vs WooCommerce's (grey box, colored top line,
   icon): give EDD the Woo look?
5. **Premium's "Filter" button** (shop off-canvas sidebar): 47px, normal weight, no Theme Buttons radius/border, no
   hover; give it the theme button look?

## 2. Older problems (already in 2.13 / Premium 2.11), worth fixing before or after 2.14

Most important first.

- **Without Premium, a saved Premium menu layout** (off-canvas, full screen, stacked advanced) shows the whole menu as
  an unstyled list (styles and script live in Premium). Idea: fall back to `menu-right` when Premium isn't active.
  Review direction 8 "without Premium" is marked **first**.
- **Transparent + sticky header** (Premium): after scrolling, white menu text on the light sticky bar (or see-through
  bar). Idea: transparent rules only for `.wpbf-navigation-transparent:not(.wpbf-navigation-active)`
  (Premium `inc/customizer/styles/header.php` ~195).
- **Ajax add to cart on, external products**: "Buy on …" does nothing, script error (the click handler stops every
  `.single_add_to_cart_button`, external products have no `add-to-cart` field). `assets/woocommerce/js/woocommerce-single-add-to-cart-ajax.js`.
- **Search form button without a name** (icon-font version, the default): `searchform.php:36` needs the
  `<span class="screen-reader-text">` the SVG version has.
- **Mobile menu toggles**: `aria-controls="navigation"` should be `mobile-navigation` (three mobile menu templates);
  every sub-menu toggle is called "Menu Toggle".
- **Phone header**: WooCommerce cart item with "Cart $0.00" pushes the hamburger to a third line (Premium shows text
  and amount also in the mobile header).
- **Blog pagination**: with Customizer "Font Color" set, the current page is unreadable (`inc/customizer/styles/blog.php` ~22).
- **Premium widget footer**: headings ignore "Headline Color" for block widgets (`h2.wp-block-heading`); social icons:
  Email invisible in "Filled", Dribbble shows Tumblr's color (duplicate rule) (`_content.scss` ~222/230).
- **Related Posts** (Premium): no row gap (date seems to belong to the wrong post), empty link without featured image,
  empty `<h4>` with empty headline.
- **Divider grid on phones**: page 5px too wide (`.wpbf-grid-divider` pulls 25px, phone padding 20px).
- **Right-to-left**: blog archive text forced left (Customizer prints `text-align:left` even at default,
  `inc/customizer/styles/blog.php` ~109); select arrow under the text; on phones the whole page is shifted 15px
  (probably the skip link's RTL rule).
- **Checkout "Layout: Side by Side"** only reaches the classic checkout; the block checkout ignores it.
- **WooCommerce endpoint titles** ("Lost password", "Order received") show the parent page's title (`wpbf_title()`
  runs before the loop).
- **EDD**: purchase forms outside single downloads have no space below (Buy Button block, `[purchase_link]`); "Hide
  from non-Shop Pages" hides the EDD cart on EDD's login/register pages; mini cart × is 8×24px; block checkout's cart
  table squeezes on phones; red/green/yellow buttons fade to 75% on hover.
- **Product page**: Ajax notices are appended, never replaced, and not announced (no live region); variable product
  with nothing chosen sends a request and shows the error at the top; two "View cart" links after adding.
- **Checkout/My Account**: block vs classic quantity box differ; button sizes cart → checkout differ (Woo's own);
  coupon field stays 44px when Theme Buttons have a border width; My Account login headings tight.
- **Shop**: Filter sidebar opens empty for visitors when no widgets are placed; Quick View unreachable on phones;
  Quick View popup shows no sale badge; infinite scroll keeps "Showing 1–16 of 17"; two-line button text tight
  (`line-height: 1`); list layout with 4 per row gives tiny pictures.
- **Header**: Escape doesn't close drop-downs or the hamburger menu; off-canvas/full-screen focus walks out of the
  panel, × not reachable by keyboard; no `aria-expanded` on sub-menu parents; empty mobile menu for visitors when no
  mobile menu is assigned (fall back to the main menu?); centered layout counts cart items, logo off-center; mega menu
  with more items than columns stairs; mobile sub-menu items look like top items; search field covers the last 3 items.
- **Blog/pages**: "Nothing found" page reads like an error and has no search field; full-width page with a sidebar:
  text touches the edge; blog page has no h1 (titles h3); post navigation prints an empty landmark; social icon links:
  title only, new tab unannounced, tiny tap size; author meta starts with " | " without author; post date underlined
  but not a link; empty `<p>` on author archive without bio; scroll-to-top covers the footer text; footer setting
  `->choices()` twice (`settings-footer.php:73`); Twitter brand color still the old bird blue.
- **Across**: no-JS menus can't open (desktop sub-menus, mobile toggle); Premium Quick View loads product-page scripts
  on every page; theme `edd-min.css`, `lifterlms-min.css` load everywhere when those plugins are active.

## 3. Accessibility baseline (one pass for the whole theme, already on the roadmap)

Focus rings on buttons (`.wpbf-button, input[type=submit] { outline: 0 }`; Woo buttons only remove the ring after
mouse clicks), text fields and selects without any focus state, price option circles at 1.2:1 contrast, Escape and
focus trapping in menus/off-canvas/Quick View/Filter, `aria-expanded`, Ajax notices not announced, quantity −/+ buttons
don't name the product, small tap targets (remove ×, checkbox), heading order, Quick View `role="button"` on a link
(Space doesn't open it), infinite-scroll "Loading" live region, no-JS menus.

## 4. With the spacing and type system (roadmap): typed-in and copied values

WooCommerce layer: 44px several times, button/field paddings repeated (also the disabled-button padding), badge
sizes, 2.13's restored sizes (64px pictures, 50px page numbers, 200px comment field, 45px avatar, 9px 12px address,
`$margin-small - 5`), fixed `@media (min-width: 769px)` (ignores Premium's breakpoints), `'40px'` in the Customizer
PHP. EDD blocks: 13px 15px and 14px 16px copied, show-password `top/right: 3px` (physical side), block checkout button
56px. EDD orange `#c2410c` typed twice; info blue `$blue` a typed copy of the accent; sub-menu separator `#f1f5f9`
typed (`header.php`); LifterLMS compares against typed `#2563eb`; Caps Lock warning paddings; EDD focus ring style
copied. Rules that only repeat WooCommerce's own (out-of-stock color, `--wc-form-border-width`, onsale radius).

## 5. Later (roadmap)

- EDD Downloads archive has no layout settings of its own (Premium leaves downloads out; theme forces price +
  Purchase button). Idea in `ROADMAP.md`.
- Optional: the same calm read-only look at what's already in 2.13 (Customizer rebuild, settings fixes).
- Release: bump the version to 2.14 (asset URLs still say `?ver=2.13`), release note from `UPGRADE-NOTES.md` when the
  user asks, theme first, then Premium.
