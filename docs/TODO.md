# To do: theme and Premium Add-On

**The one list** of everything open, for the theme and Premium. New items go here and nowhere else; finished ones are
deleted (the commit says what was done). Each item is still checked the playbook's way (`PLAYBOOK.md`): first "how was
it in the last release?", then a plan and the user's yes. Items marked *(check first)* come from older lists and may
have been fixed since.

Collected November 29, 2026 from the 2.14 review, the roadmap, the Customizer plan, both settings audits, the
WooCommerce plan and the EDD review (their open parts now live here only).

## Direction: the framework Claude builds WordPress sites on (the user's decision, November 30, 2026)

The new main selling point: PBF as the solid, repeatable base for building WordPress sites with Claude, with a
carefully made skill so Claude knows exactly how to code on it. Everything below is measured against it, the CSS
foundation first.

- **Order:** release 2.14 → the CSS foundation (designed with "Claude builds on this" as the yardstick) → the skill
  (written against the new foundation) → the website story.
- **The skill:** the theme's building blocks (hooks, template parts, grid and helper classes, CSS variables, per-page
  options), recipes (child theme, custom header/footer via hooks, WooCommerce/EDD shops, Premium when present), the
  rules (never edit the parent theme, use the variables and grid, no new sizes) and how to verify (Test Index style:
  every page type, phone, right-to-left). Make the skill the product, not just the theme. Open: free vs Premium parts,
  how it reaches users.
- **Code, not the block editor:** child theme, hooks, CSS variables; no `theme.json` (the user's decision). The theme
  keeps styling post content written in the editor.
- **Premium:** shifts from "settings" to "pro building blocks plus the skill" (mega menu, off-canvas, Quick View, shop
  features, Custom Sections: tested parts Claude builds on instead of reinventing).
- **Marketing:** keep "page builder friendly" (true, and existing customers stay) next to "built for AI", e.g. "the
  fast, lean base for your WordPress sites: by hand, with a page builder, or with AI". Market: freelancers and agencies
  building with Claude; edge = speed, depth (skill and verification), showing it.
- **Website (its own project, `D:\MapSteps\Claude\PBF-SITE-PLAYBOOK.md`; once foundation and skill exist):** show,
  don't tell: an uncut video of Claude building a site on PBF, before/after with the few lines Claude wrote, real
  example sites with their prompts, a clear "Get the skill" button, and why it's reliable (the checks) in plain words.

## Start here: the CSS foundation (the user's decision, November 30, 2026)

The starting point for everything that follows: improve the theme's CSS framework first, so later fixes disappear
instead of piling up (most right-to-left items, grid and spacing problems, specificity fights). **Goal: nothing changes
for existing sites** at the defaults (same look, existing class names keep working, child themes and site content
untouched); before/after on the Test Index for each step, left to right and right to left. Premium's frozen copy for
old themes stays out of it. Order:

1. **One source for the responsive CSS.** The theme's `assets/scss/responsive/_responsive.scss` (772 lines) and
   Premium's `inc/customizer/responsive.php` (763 lines, printed when custom breakpoints are set) are near copies: every
   responsive change has to be made twice, or sites with custom breakpoints silently miss it. Instead Premium takes the
   theme's built `responsive-min.css` and only swaps the breakpoint numbers. Same step: media queries in one style (a
   mix of variables and typed-in `768px` / `769px` today; also the WooCommerce layer's `@media (min-width: 769px)`,
   which ignores Premium's breakpoints).
2. **Grid redo on flexbox with gaps, written start/end** (was in section 6). The grid classes (`.wpbf-grid`,
   `wpbf-1-*`, `wpbf-small-*` …, gutters, divider) keep their names and look, only the inside changes (floats and
   negative `margin-left` / `padding-left` today). Fixes on the way: the right-to-left sideways scroll on nearly every
   page, the divider grid making phones 5px too wide (`.wpbf-grid-divider` pulls 25px, phone side space 20px), and the
   copied gutter math in the WooCommerce grid (`woocommerce.scss`, `ul.products.wpbf-grid*`) and Premium's Related
   Posts and blog grid.
3. **Start/end instead of left/right** in all of the theme's CSS (about 120 left/right margins and paddings, 30
   floats, `text-align: left/right`), together with step 2: each converted rule works right to left by itself, so
   `rtl.scss` shrinks and most of the Right-to-left list (section 2) goes away without separate fixes. Physical
   "left/right" settings wait for the user's decision there. Premium's CSS the same way (it has no RTL file).
4. **Spacing and type as CSS variables** (section 4 has the list of typed-in values): about 290 typed-in px values and
   SCSS variables that never reach the browser (the CSS-variable version is already sitting commented out in
   `assets/scss/config/_config.scss`). One set like the colors (`--wpbf-…`); later spacing options in the Customizer
   become simple.
5. **Who wins, as a rule:** the theme's default styles stay weak on purpose (`:where()`, as in the Theme Buttons fix),
   so saved Customizer settings and a site's own CSS win without special cases, and WooCommerce/EDD are beaten only as
   much as needed. Written into the playbook's stylesheet rules once agreed; applied as files are touched.
6. **Old browser prefixes out:** the mixins in `_config.scss` still print `-moz-`, `-o-`, `-ms-`, `-webkit-` (about 80
   lines; also `@include flex()`); plain properties are enough today. Small, low risk, any time.

## 1. Release 2.14 (when the user says)

- Before the release (agreed November 30, 2026): a regression pass, every Test Index entry with 2.14 and a 2.13 copy
  side by side (`TESTING.md`, older theme release), each difference either in `UPGRADE-NOTES.md` or fixed; and the
  user's own look at the WooCommerce and EDD redo (the biggest change in 2.14, so far only checked by sessions).
  Then release, then "Start here: the CSS foundation" (not mixed into 2.14).
- **Regression pass done (December 1, 2026):** all 128 Test Index entries at 1400, 768 and 375, 2.13.1 + Premium 2.11
  vs master, plus opened menus, cart drop-downs, Quick View, Filter, off-canvas, phone menus, cart and checkout with
  items, focus rings (visitors' view, logged out). Method and screenshots: session notes ("regression-pass-2.14.md").
  Everything else that differs is in `UPGRADE-NOTES.md`. Left to decide or fix:
  - *Regressions (worse than 2.13):*
    1. Shop with the excerpt shown (`shop-all-parts`): the excerpt touches the "Add to cart" button (2.13: 10px
       between). Cause: 2.13's `.woocommerce ul.products li.product .button { margin: 10px 0 }` was dropped in the redo;
       Woo only sets a top margin.
    2. Variable product (`/product/hoodie/`): the variations table's last row is about 33px taller with empty space,
       the labels sit at the top and their grey cell hangs below the select. Cause: WooCommerce's own rules (cells
       `vertical-align: top`, full-width select, so the hidden "Clear" link wraps to its own line); 2.13 had `middle`.
    3. Product tabs: 5px white gaps between the tabs (2.13: touching), inactive tab text in Woo's grey `#515151`. The
       upgrade note says tabs keep 2.13's look. Cause: Woo's `ul.tabs li` (inline-block, margin) not reset by the layer.
  - *Changed on purpose, missing from the upgrade notes:*
    4. Shop "Out of stock" label: moved from the top left of the picture (half under the sale badge) to the bottom.
    5. Cart and Checkout blocks on pages without sidebar: no longer 75px wider than the content on each side
       (`woocommerce-blocks.scss`, "keep them in line with the page").
    6. Product Categories block (shop sidebar, Filter sidebar): sub-categories are no longer indented, so the list
       looks flat (2.13's `.wc-block-product-categories.is-list ul ul { margin-left: 20px }` dropped with "other Woo
       blocks keep Woo's look"). Worth a second look: it reads as broken.
    7. WooCommerce buttons (shop "Add to cart", notice buttons) now show a dotted keyboard focus ring (2.13: none); the
       note says so only for EDD.
    8. My Account login box: "Log in" now sits beside "Remember me" and the password field has Woo's show-password
       eye (Woo's own layout); the note says login boxes keep 2.13's look.
  - *Seen on the way, not a regression:* with Premium's new EDD "cart amount" on (saved on this test site), the
    header shows "$0.00 -": at 768 and 375 the header grows to two or three lines, and at desktop the opened menu
    search drops under the header over the logo. Only sites that switch it on.
- Version bump (asset URLs still say `?ver=2.13`; Premium warns until the theme says 2.14), release note from
  `UPGRADE-NOTES.md` when the user asks, then `RELEASE.md` step by step. Theme first, then Premium.
- Release checks done November 29, 2026 (not needed again unless code changes): Premium's "Remove WooCommerce scripts
  & styles from non-shop pages", new Premium on theme 2.13, the Customizer live preview.

## 2. Older problems (already in 2.13 / Premium 2.11): after the release, bigger ones first

- **Right-to-left** (full pass November 30, 2026: every Test Index entry with `rtl` at 1400/768/375, menus, cart
  drop-downs, Quick View, Filter, off-canvas opened, Theme Settings and Customizer; screenshots and method in the
  session notes). **Kept, fixed later** (the user's decision, November 30, 2026: not now, more important work first).
  Plan when it's time: one batch (the grid mirror rules, the gaps on the wrong side, Premium's first RTL stylesheet,
  the one-offs), the three decisions below first; long term, start/end CSS and the grid redo remove most causes.
  The theme's `rtl.scss` is unchanged since 2.13 and Premium 2.11 had no RTL
  file either, so all of this is old unless marked *new*. Root cause of most: left/right CSS with no mirror.
  - *Broken for every RTL site (default look):*
    1. Sideways scrolling on nearly every page at tablet and phone (138 of 141 pages): the grid's gutters are
       `margin-left` / `padding-left` only (`_framework.scss` `.wpbf-grid*`), so every grid (footer widgets, content
       + sidebar, Elements grids, shop/related grids) sticks out on the left. Also makes columns sit off by one gutter
       on desktop (sidebar closer to the content, footer columns uneven).
    2. Phone header: the icons (cart, search, hamburger) keep their 15px gap on the right (`.wpbf-mobile-nav-item`,
       `_navigation.scss`), so the row is pushed to the left edge; with items in the cart the cart text is cut off
       (375px).
    3. Phone footer bar: the second column ("Powered by …") is left-aligned instead of centered (`rtl.scss` sets
       `.wpbf-inner-footer-right` / `-pre-header-right` to `text-align:left` at every width).
    4. Quotes: line, padding and indent on the left (`_content.scss:474`).
    5. Images aligned left/right: they swap sides (`rtl.scss`) but keep their 20px gap on the old side, so the text
       touches the image (`_content.scss` `.alignleft/.alignright` margins).
    6. Comment replies indent from the left (`ul.children` margin-left); comment date's 5px gap on the wrong side.
    7. Select arrow sits under the text (fields on the Elements page, shop "Default sorting"); Woo's own variation
       selects are fine.
    8. Blog archive text forced left (Customizer prints `text-align:left` at the default,
       `inc/customizer/styles/blog.php`; also grid, masonry, beside and boxed layouts, EDD archive, search results).
    9. Previous/Next Post: both links bunch up on the right and the arrows point the LTR way.
    10. Tables: columns with `wpbf-text-right` move left but their heading stays right (`rtl.scss` `th` rule).
    11. Header cart (Woo and EDD): the count badge has its 7px gap on both sides / the "Cart" label's gap on the
        wrong side; EDD drop-down's remove × touches the item name.
    12. EDD `[downloads]` grid keeps LTR order (`edd.scss` `float:left`); EDD checkout total stays right.
    13. Author avatar in the post meta touches the name (5px gap on the wrong side, all-meta and single posts).
    14. LifterLMS course catalog cards and syllabus text forced left (cause not found yet: the theme's
        `lifterlms.scss` or LifterLMS's own CSS).
    15. Admin: the theme's notices (activation, BFCM, Premium's compatibility warning) have the icon's 25px gap on
        the wrong side, so the text touches the icon (`assets/css/admin-notices.css`).
    16. Customizer: headline rows ("Theme Buttons", "Font Settings" toggle) are pushed 24px out to the left
        (`Controls/Headline/src/headline*.scss` `left:-24px`, the tabs control has an RTL rule, these don't); the
        device icons touch their label ("Font Size", `responsive-control.scss` `margin-left:10px`); sections of type
        `wpbf-expanded` (Premium's compatibility warning) show as an empty block, their content slid off to the left
        (`Sections/src/section-types.scss` `margin-left:-100%`).
  - *Broken only with certain settings:*
    17. `footer-menus+menus`: both footer menus bunch up side by side in the right half instead of one per edge.
    18. `shop-list`: picture stays left of the text (Customizer CSS `inc/customizer/styles/woocommerce.php:260-279`
        floats).
    19. `full-width-pages` (Premium setting, any full-width page with the main grid): sideways scroll even on desktop
        (main grid's -25px gutter).
    20. `off-canvas-left` (Premium): the hamburger stays on the left (`rtl.scss` sets `.wpbf-menu-toggle-container`
        to left for every layout).
  - *Premium-only* (Premium has no RTL CSS at all: `wpbf-premium-rtl.scss` is empty and never loaded, same for the
    admin file):
    21. Header cart drop-down opens off-screen to the left (`_navigation.scss:742`), also with `cart-label` and sticky.
    22. Mega menu columns keep LTR order (Pages … Featured left to right; `_navigation.scss:139` `float:left`).
    23. Off-canvas and full-screen side menus (`off-canvas`, `off-canvas-left`): the sub-menu arrows sit on top of the
        labels and the × on top of "Home" (likely the toggles' and ×'s `right:0` / `left:0`, `_navigation.scss`
        around line 345). The phone menus are fine.
    24. Quick View: the product picture is pushed out of the popup on the right (cut off, "Sa…").
    25. Shop: the Filter button's 20px gap is on the wrong side, it touches "Showing 1–16 …" (`_woocommerce.scss:200`);
        the Filter panel's × touches its heading.
    26. Related Posts and blog grid/masonry gutters (same grid cause as 1).
  - *Decisions for the user:*
    - Physical "left/right" settings: in RTL, does "left" mean the start side (mirror) or stay left? Today it's mixed:
      sidebars, menu layouts, logo, scroll-to-top, helper classes (`wpbf-text-left`, `wpbf-float-left`,
      `.alignleft`) and the default off-canvas side mirror; Premium's off-canvas left/right panel, phone off-canvas,
      Filter sidebar and "Product page: image on the right" (`product-right`, gallery stays right) don't. The
      helper-class padding (`wpbf-padding-medium-left/right`) doesn't swap either. One rule for all.
    - Rule for new CSS: start/end (`padding-inline-start`, `text-align: start`) instead of left/right, so most of the
      list above disappears instead of growing `rtl.scss`.
    - Premium gets a real RTL stylesheet (and loads it), or Premium's CSS moves to start/end.
  - From the first pass, not re-checked: Customizer "Sub Menu Indent" (phone) indents from the left (only shows
    with a value set). Not checked: scroll-to-top position (needs a scrolled page), sticky header while scrolling,
    the Customizer preview in RTL (switches don't reach it), LifterLMS quiz.
  - Seen on the way, left-to-right too: home page 5px sideways scroll at 768/375 (divider grid, already listed under
    the grid redo); `/downloads-grid/` 12px sideways scroll at 768 (EDD blocks grid); LifterLMS lesson page
    `/lesson/first-lesson/` featured image 1600px wide on phones; phone header 8px too wide with items in the cart;
    a PHP warning from EDD Stripe on the EDD checkout (EDD's own).
- **Phone menu "Default"** ("Menu" button): no search icon and no Woo/EDD cart icon (only the hamburger and off-canvas
  templates run `wpbf_before_mobile_toggle`). Seen with `?pbf=menus+mobile-default+search-icon`.
- **Premium shortcodes** `[wpbf-breadcrumbs]`, `[wpbf-woo-menu-item]`, `[wpbf-edd-menu-item]` print at the top of
  the content instead of where they're placed (they echo instead of returning). Seen on "Test pages › Premium
  shortcodes". *(Check first: how in Premium 2.11.)*
- **Checkout "Layout: Side by Side"** only reaches the classic checkout; the block checkout ignores it (and the notice
  colors don't reach the block cart/checkout).
- **WooCommerce endpoint titles** ("Lost password", "Order received") show the parent page's title (`wpbf_title()`
  runs before the loop).
- **EDD**: purchase forms outside single downloads have no space below (Buy Button block, `[purchase_link]`); "Hide
  from non-Shop Pages" hides the EDD cart on EDD's login/register pages; mini cart × is 8×24px; block checkout's cart
  table squeezes on phones; red/green/yellow buttons fade to 75% on hover.
- **Product page**: Ajax notices are appended, never replaced, and not announced (no live region); variable product
  with nothing chosen sends a request and shows the error at the top; two "View cart" links after adding. The product
  page's Ajax add to cart silently needs WooCommerce's "Ajax add to cart buttons on archives" setting on.
- **Checkout/My Account**: block vs classic quantity box differ; button sizes cart → checkout differ (Woo's own);
  coupon field stays 44px when Theme Buttons have a border width; My Account login headings tight.
- **Shop**: Filter sidebar opens empty for visitors when no widgets are placed; Quick View unreachable on phones;
  Quick View popup shows no sale badge; infinite scroll keeps "Showing 1–16 of 17"; two-line button text tight
  (`line-height: 1`); list layout with 4 per row gives tiny pictures. *(Check first)* products per page assume 4
  columns (last row incomplete with 3 per row), related products show 4 items in 3 columns, no min/max on Products per
  Row; the menu cart count goes stale after Ajax add on product pages / changes on `/cart/`; "Price Quantity Buttons
  (+/-)" label, and +/- showing on products whose quantity can't change.
- **Header**: Escape doesn't close drop-downs or the hamburger menu; off-canvas/full-screen focus walks out of the
  panel, × not reachable by keyboard; no `aria-expanded` on sub-menu parents; empty mobile menu for visitors when no
  mobile menu is assigned (fall back to the main menu?); centered layout counts cart items, logo off-center; mega menu
  with more items than columns stairs; mobile sub-menu items look like top items; search field covers the last 3 items.
- **Blog/pages**: "Nothing found" page reads like an error and has no search field; full-width page with a sidebar:
  text touches the edge; blog page has no h1 (titles h3); post navigation prints an empty landmark; social icon links:
  title only, new tab unannounced, tiny tap size; author meta starts with " | " without author; post date underlined
  but not a link; empty `<p>` on author archive without bio; scroll-to-top covers the footer text; footer and
  pre-header settings call `->choices()` twice (`settings-footer.php:73`, the pre-header column layouts; the first list
  is dead code); Twitter brand color still the old bird blue; the post list column and Quick Edit have no "Custom
  width" choice (a page with custom width shows "Inherit Global Settings" there).
- **Across**: no-JS menus can't open (desktop sub-menus, mobile toggle); Premium Quick View loads product-page scripts
  on every page; theme `edd-min.css`, `lifterlms-min.css` load everywhere when those plugins are active.
- **Wording** *(check first)*: "Hide Breadcrumbs" also hides them on product pages; "Visibility (Desktop)" does nothing
  with an off-canvas menu; the cart "Color" only colors the count bubble; sale badge settings also change the product
  page's badge.

## 3. Accessibility baseline (one pass for the whole theme)

Focus rings on buttons (`.wpbf-button, input[type=submit] { outline: 0 }`; Woo buttons only remove the ring after
mouse clicks), text fields and selects without any focus state, price option circles at 1.2:1 contrast, Escape and
focus trapping in menus/off-canvas/Quick View/Filter, `aria-expanded`, Ajax notices not announced, quantity −/+ buttons
don't name the product, small tap targets (remove ×, checkbox), heading order, Quick View `role="button"` on a link
(Space doesn't open it), infinite-scroll "Loading" live region, no-JS menus. Also: contrast with Customizer colors, form
errors tied to their fields, reduced motion respected, zoom to 200%.

## 4. Spacing and type system

Part of "Start here: the CSS foundation" (step 4); the list below is what it has to replace.

Colors have one set of variables; spacing and font sizes don't (values scattered across the SCSS and the Customizer
CSS). One small set of sizes, like the colors. Then replace the typed-in and copied values:

WooCommerce layer: 44px several times, button/field paddings repeated (also the disabled-button padding), badge
sizes, 2.13's restored sizes (64px pictures, 50px page numbers, 200px comment field, 45px avatar, 9px 12px address,
`$margin-small - 5`), fixed `@media (min-width: 769px)` (ignores Premium's breakpoints), `'40px'` in the Customizer
PHP. EDD blocks: 13px 15px and 14px 16px copied, show-password `top/right: 3px` (physical side), block checkout button
56px. EDD orange `#c2410c` typed twice; info blue `$blue` a typed copy of the accent; sub-menu separator `#f1f5f9`
typed (`header.php`); LifterLMS compares against typed `#2563eb`; Caps Lock warning paddings; EDD focus ring style
copied. Rules that only repeat WooCommerce's own (out-of-stock color, `--wc-form-border-width`, onsale radius).

## 5. Features and design (the user's decisions)

- **EDD Downloads archive layout**: downloads have no layout settings of their own (Premium leaves them out of its
  archive layouts, the theme forces price + Purchase button via `wpbf_edd_archive_layout()`). Idea: let downloads into
  Premium's archive layouts, with the Purchase button as a part to pick and price + button as the default.
- **Shop page numbers**: no settings of their own, and the blog's pagination settings don't reach them (as in 2.13).
  Let the blog's settings style them too?
- **Theme Buttons hover**: setting only the regular color leaves hover at the theme's default color. Idea: an empty
  Hover keeps the button's own color.
- **LifterLMS integration**: the user considers removing it (kept for now; a removal needs an upgrade note).
- **Design pass (phones)**: product tabs wrap onto separate lines; a header with both an EDD and a Woo cart wraps.
  The old smaller checkout headings and the cart totals title bar were not brought back.
- **EDD cart icon**: no icon choice (cart, basket, bag) like WooCommerce's.
- **Sliders** save a typed plain number without a unit (`15`); storing the default's unit would change saved values:
  decide.
- **Settings and grouping review**: which settings to add, modernize or drop, and whether panels and sections are
  grouped sensibly. Claude prepares a list; nothing changes without the user's yes.
- Optional: the same calm read-only review of what's already in 2.13 (Customizer rebuild, settings fixes).

## 6. "Built right" review of the rest

Area by area, like the Customizer rebuild: what's there, what's wrong, fix in small steps.

- Templates: header, footer, blog, posts, pages, archives, search, 404 (and the hooks child themes rely on).
- Integrations: LifterLMS, Elementor / Elementor Pro, Beaver Builder / Beaver Themer, Divi, Header Footer Elementor,
  Premium's GenerateBlocks and Customizer import/export.
- Front-end scripts and stylesheets, speed (only needed files per page, size, layout jumps).
- **Block editor**: its own project (`inc/integration/gutenberg/`, `css/block-editor-styles.css`), incl. its hard-coded
  fallbacks for Premium's typography options and the block editor buttons vs the Accent Color. Untouched until its turn.
- **Grid system redo**: moved to "Start here: the CSS foundation" (step 2).
- Build: `wpbf.mjs` still builds the theme's own assets and zip; `inc/customizer/{js,css}/customizer.*` could join the
  control bundle.

## 7. Customizer leftovers (small, need a reason to touch)

- The font family list is sent once per typography field (13 × ~88 KB of the 2.66 MB Customizer page).
- After resetting a typography setting its font select can disagree; Sortable doesn't follow changes made elsewhere;
  color fields show `transparent` / `var(...)` as `#000000`; hue mode ignores typed numbers.
- Generic and editor fields' cleaning crashes (PHP TypeError) on a crafted save sending an array; responsive generic
  numbers are saved as text.
- `CustomizerUtil` accepts panel types from the section type list; making it strict could drop a panel.
- The preview prints the Customizer CSS after the child theme's stylesheet, the live page before it: same-selector
  child theme rules win only live.
- Preview-only glitches *(check first)*: Footer Bar column text nests a second `#footer` while typing; Woo menu item
  Count "Hide" still shows in the preview; EDD "Count" reloads the whole preview; Custom Logo URL/alt/title don't update;
  Blog text fields show the first post's content on every post until reload; Pre Header column text removes that
  column's menu until reload; the widget footer preview briefly shows the footer bar in default colors.
- Output code reads options nobody registers: `page_background_*`, `edd_menu_item_icon` (and others listed in the
  Customizer plan); `inc/backwards-compatibility.php` keeps a commented-out conversion.
- Footer column texts are stored untranslated (translating them changes output).
- `bin/check-schema.php` needs `-d memory_limit=512M` with WooCommerce active.

## 8. 3.0: drop backwards compatibility (theme 3.0 and Premium 3.0 together)

Decided with the user (November 29, 2026): the old-version safety nets go with the next major version, each with an
upgrade note, and theme and Premium then require each other's 3.0. Before removing each: check what still uses it.

- Premium's frozen CSS for themes before 2.12.2 (`inc/customizer/legacy/styles.php` and the
  `wpbf_premium_theme_ready()` fallback): Premium needs a recent theme; on an older one it only shows "please update
  the theme".
- The theme's Kirki safety net for Premium 2.9 and older (`Customizer/Compatibility/kirki-compatibility.php`) and
  Premium's Kirki branch in `inc/customizer/controls/settings-compatibility.php`.
- Old-settings conversions: theme and Premium `inc/backwards-compatibility.php` (incl. the commented-out conversion).
- Deprecated functions kept for custom code: the theme's `inc/customizer/settings/settings-helpers.php`,
  `inc/integration/lifterlms/lifterlms-helpers.php` (LifterLMS color helpers), Premium's `inc/deprecated.php`.
- Old style tag names the `wpbf_add_inline_style` filter still accepts (`inc/customizer/customizer-functions.php`).
- `WPBF_PREMIUM_MIN_VERSION` (theme) and `WPBF_MIN_VERSION` (Premium) raised accordingly; the version numbers are the
  user's.

## Decided (don't reopen)

Rules decided for good (Accent Color, Premium switched off) are in `PLAYBOOK.md` section 2. Single items:

- Right-to-left stays supported (not dropped): removing it would make existing right-to-left sites worse, since
  WordPress flips the direction anyway. Fixes are on the list (section 2), not urgent.

- The sale badge is green (`$green`) and only its own settings change it.
- WooCommerce's own styles load on every page (as 2.13's copies did); Premium's option removes them off shop pages.
- Cart menu items stay as in Premium 2.11 (WooCommerce "Cart $0.00", EDD icon only). EDD notices stay as in 2.13.
- Works as designed: transparent + sticky header colors, the current page number with a light Font Color, the phone
  header with cart text (Logo Container Width (Mobile) and the cart options cover it).
- Font alphabets as an option: dropped. The theme keeps its own EDD stylesheet (unlike WooCommerce). Premium's mini
  cart stays off on phones and tablets.
- Old Premium (2.9 and older): frozen safety net and an "update Premium" notice, no blocking. Minimum WordPress 6.6.
- pbfredo's sample content stays for good.

## Done (history)

Customizer rebuilt (`CUSTOMIZER-PLAN.md`); every theme setting (`SETTINGS-AUDIT.md`) and every Premium setting
(Premium `docs/SETTINGS-AUDIT.md`) checked and fixed; Theme Settings page on heatbox; leaner Google Fonts; one coding
standard, PHP 7.4+, one build command each; WooCommerce redone on Woo's own styles (`WOOCOMMERCE-PLAN.md`); EDD review
(`EDD-REVIEW.md`); review of everything after 2.13 with browser pass, 2.13's WooCommerce look restored, five
decisions, and the first older problems fixed (November 29, 2026); playbook, testing guide and this list.
