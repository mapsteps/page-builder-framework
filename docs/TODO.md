# To do: theme and Premium Add-On

**The one list** of everything open, for the theme and Premium. New items go here and nowhere else; finished ones are
deleted (the commit says what was done). Each item is still checked the playbook's way (`PLAYBOOK.md`): first "how was
it in the last release?", then a plan and the user's yes. Items marked *(check first)* come from older lists and may
have been fixed since.

Collected November 29, 2026 from the 2.14 review, the roadmap, the Customizer plan, both settings audits, the
WooCommerce plan and the EDD review (their open parts now live here only).

## 1. Release 2.14 (when the user says)

- Version bump (asset URLs still say `?ver=2.13`; Premium warns until the theme says 2.14), release note from
  `UPGRADE-NOTES.md` when the user asks, then `RELEASE.md` step by step. Theme first, then Premium.
- Release checks done November 29, 2026 (not needed again unless code changes): Premium's "Remove WooCommerce scripts
  & styles from non-shop pages", new Premium on theme 2.13, the Customizer live preview.

## 2. Older problems (already in 2.13 / Premium 2.11): after the release, bigger ones first

- **Right-to-left** (pass on November 29, 2026; next: a second pass with the Test Index, `rtl` switch on every entry,
  then fix): the page scrolls sideways on tablets and phones (the grid's negative margin isn't mirrored: 15px, 25px
  on the Elements page); Premium has no right-to-left stylesheet at all (`wpbf-premium-rtl.scss` empty, not loaded),
  so the header cart drop-down opens off-screen; quote lines on the left; select arrow under the text; blog archive
  text forced left (Customizer prints `text-align:left` at the default, `inc/customizer/styles/blog.php`: print it
  only when chosen); Previous/Next Post bunch up on the right; table columns with `wpbf-text-right` don't line up with
  their heading; Customizer "Sub Menu Indent" (phone) indents from the left. Decisions: the helper classes
  (`wpbf-text-left`, `wpbf-float-left`, …) swap sides in right-to-left; Premium's Filter sidebar slides in from the
  left. Rule to consider: new CSS uses start/end (`padding-inline-start`, `text-align: start`) instead of left/right.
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
- **Grid system redo** (after the cleanup; the user's plan): the theme's grid classes (`.wpbf-grid`, `wpbf-1-*`,
  gutters, divider) rebuilt on flexbox properly (floats and negative margins today). Child themes and site content use
  these classes, so existing sites first. Fold in: the divider grid makes phones 5px too wide (`.wpbf-grid-divider`
  pulls 25px, phone side space 20px).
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
