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

- **Order** (2.14 released December 2, 2026): the CSS foundation (designed with "Claude builds on this" as the yardstick) → the skill
  (written against the new foundation) → the website story.
- **The skill:** the theme's building blocks (hooks, template parts, grid and helper classes, CSS variables, per-page
  options), recipes (child theme, custom header/footer via hooks, WooCommerce/EDD shops, Premium when present), the
  rules (never edit the parent theme, use the variables and grid, no new sizes) and how to verify (Test Index style:
  every page type, phone, right-to-left). Make the skill the product, not just the theme. **Part of Premium, not
  free** (the user's decision, December 18, 2026): with a free skill, Claude could simply build the Premium features
  itself and nobody would need Premium. Open: how it reaches customers.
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
- **Watch the field (week of December 7, 2026):** AI tools for WordPress are appearing fast; PBF should lead, not
  follow. Look at what we can learn from: **WPOS** (wpos.ai, formerly WPCursor, renamed May 2026): an AI agent plugin
  in wp-admin for agencies; builds in Gutenberg, Elementor and Divi (PBF not mentioned); versioned changes with undo,
  staging sandboxes, Claude Code/Cursor connect, $25/site/month. And the **Ollie** block theme (olliewp.com), looked
  at the same way.

## Start here: the CSS foundation (the user's decision, November 30, 2026)

The starting point for everything that follows: improve the theme's CSS framework first, so later fixes disappear
instead of piling up (most right-to-left items, grid and spacing problems, specificity fights). **Goal: nothing changes
for existing sites** at the defaults (same look, existing class names keep working, child themes and site content
untouched); before/after on the Test Index for each step, left to right and right to left. Premium's frozen copy for
old themes stays out of it. Order:

1. **One source for the responsive CSS:** done (December 2, 2026). Premium reads the theme's `responsive-min.css`
   and swaps the widths (old copy frozen in `inc/customizer/legacy/responsive.php`); the WooCommerce coupon field
   follows Woo's own phone switch; EDD and the post list use the breakpoint variables. Kept on purpose (the user's
   decision): product stylesheets keep their own media queries and don't follow custom breakpoints (WooCommerce
   notices below 480px).
2. **Grid redo:** done (December 2, 2026). Not with `gap` (it would shrink column backgrounds and borders, need new
   width math and break Premium's masonry, which measures the columns): the same padding gutter, written start/end,
   sized by `--wpbf-grid-gap` (the WooCommerce shop grid uses the variable instead of its copied sizes); floats and
   clearfix out. Left to right unchanged on every Test Index page (element positions measured before/after);
   right to left mirrors. The divider grid is 20px (fits the page's side space, no sideways scroll) and follows the
   gap size classes.
3. **Start/end instead of left/right:** done (December 2, 2026) in the theme's and Premium's front-end CSS and the
   Customizer CSS (`{option|dir}` writes saved left/right alignments as start/end). `rtl.scss` keeps only what CSS
   can't say by direction (the select arrow, the sub menu arrows); the Customizer's controls too (its `_rtl.scss`: the
   toggle dot, `section-types.scss`: the sliding panes). Left on purpose: centering (`left: 50%`),
   full-width boxes, spinners, WordPress's "Align text right" (stays right, as in WordPress), the tooltip pointer
   (placed by script from the left).
4. **Spacing and type as CSS variables:** done (December 2, 2026). `--wpbf-margin-*` and `--wpbf-padding-*` (tiny 5
   … xlarge 120px, named as the helper classes; two sets, the user's decision), `--wpbf-grid-gap-*`, `--wpbf-font-size*`
   (incl. h1–h6), `--wpbf-line-height*` on `:root`, used by the theme's CSS (WooCommerce, EDD too) and by
   Premium (with fallbacks for older themes; its copied config trimmed). The SCSS variables stay as plain values (child
   themes). Same look: every built rule resolves to the same values, every Test Index page measured before/after
   (`bin/measure/`). Kept typed on purpose: positions, component sizes (fields, buttons, tables, badges, icons),
   `em` values, in-between sizes (section 4).
5. **Who wins, as a rule:** dropped (the user's decision, December 2, 2026): the playbook's section 5, rule 5 (not
   stronger than the Customizer or the last release, `:where()` to leave something out) already covers it; weakening
   the theme's styles on purpose would change things for existing sites for little gain.
6. **Old browser prefixes out:** done (December 2, 2026). The mixins print the plain property (names kept for child
   themes), prefixed copies of standard properties, prefixed `@keyframes` and the Internet Explorer-only rules
   (`::-ms-expand`, `:-ms-input-placeholder`) are gone, theme and Premium. Kept: what browsers still need
   (`-webkit-appearance`, font smoothing, the reset file's form-field fixes).

## 2. Older problems (already in 2.13 / Premium 2.11): after the release, bigger ones first

- **Premium "Hide White Label Tab"** reads a transient that never expires and can vanish with Redis/Memcached
  (the tab comes back). Suggested: read the saved checkbox instead. Workaround today: deactivate and reactivate
  Premium. *(check first)*
- **Right-to-left:** mostly done with the CSS foundation (December 2, 2026): the grid, then start/end everywhere
  (theme, Premium, the Customizer CSS) and left/right settings mirrored (the user's decision). Measured: every Test
  Index page's right-to-left boxes against its left-to-right ones flipped; what's left on the front page is
  WordPress's own blocks (Media & Text stays left to right on purpose) and spacing between inline items. Left:
    Checked December 2, 2026 (both directions, opened states too): sub menus (4 levels), mega menu, Woo and EDD
    mini carts, header search, off-canvas (right, left + push), full-screen, phone menus (collapse, off-canvas),
    Filter panel, Quick View, scroll-to-top, sticky header, the Customizer's 22 control types and their opened states,
    the Customizer preview. Not testable on this site: the Customizer's nested sections / sub panels and the
    "expanded" section type (only with an outdated Premium); nothing uses them now. Right-to-left is otherwise done.
  - Seen on the way, left-to-right too: `/downloads-grid/` 12px sideways scroll at 768 (EDD blocks grid);
    phone header 8px too wide with items in the cart;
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
- **Product page**: Ajax notices are appended, never replaced (announcing them: section 3); variable product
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
- **Header**: off-canvas/full-screen × not reachable by keyboard (Escape, focus and `aria-expanded`: section 3); empty mobile menu for visitors when no
  mobile menu is assigned (fall back to the main menu?); centered layout counts cart items, logo off-center; mega menu
  with more items than columns stairs; mobile sub-menu items look like top items; search field covers the last 3 items.
- **Blog/pages**: full-width page with a sidebar:
  text touches the edge; blog page has no h1 (titles h3); post navigation prints an empty landmark; social icon links:
  title only, new tab unannounced, tiny tap size; author meta starts with " | " without author; post date underlined
  but not a link; empty `<p>` on author archive without bio; scroll-to-top covers the footer text; footer and
  pre-header settings call `->choices()` twice (`settings-footer.php:73`, the pre-header column layouts; the first list
  is dead code); Twitter brand color still the old bird blue; the post list column and Quick Edit have no "Custom
  width" choice (a page with custom width shows "Inherit Global Settings" there).
- **Across**: Premium Quick View loads product-page scripts
  on every page; theme `edd-min.css` loads everywhere when EDD is active.
- **Wording** *(check first)*: "Hide Breadcrumbs" also hides them on product pages; "Visibility (Desktop)" does nothing
  with an off-canvas menu; the cart "Color" only colors the count bubble; sale badge settings also change the product
  page's badge.

## 3. Accessibility baseline (one pass for the whole theme)

Focus rings on buttons (`.wpbf-button` still has `outline: 0`; Woo and EDD buttons fixed in 2.14), text fields and selects without any focus state, price option circles at 1.2:1 contrast, Escape and
focus trapping in menus/off-canvas/Quick View/Filter, `aria-expanded`, Ajax notices not announced, quantity −/+ buttons
don't name the product, small tap targets (remove ×, checkbox), heading order, Quick View `role="button"` on a link
(Space doesn't open it), no-JS menus. Also: contrast with Customizer colors, form
errors tied to their fields, reduced motion respected, zoom to 200%.

## 4. Spacing and type system

The sizes are CSS variables now (step 4 of the CSS foundation). Open:

- **In-between sizes** (the user's decision: kept for now, December 2, 2026): round to the scale or keep? 8px table cells
  and paddings (10), 12px (small button sides), 13px 15px field paddings (copied from WooCommerce/EDD), 15px (breadcrumbs,
  large table cells), 18px 20px (large button), 25px (two content boxes), 30/32px. Rounding moves things by a few pixels on every site: a design change with an upgrade note.
- **Customizer CSS** still prints a few fixed sizes that are steps of the scale (Woo quantity 10px, add-to-cart form
  20px, tabs 40px): could use the variables, so a later spacing option reaches them too.
- **Component variables** for copied values, e.g. `--wpbf-field-padding` (13px 15px in three files).
- Copied values and colors (from the WooCommerce redo). WooCommerce layer: 44px several times, button/field paddings
  repeated (also the disabled-button padding), badge sizes, 2.13's restored sizes (64px pictures, 50px page numbers,
  200px comment field, 45px avatar, 9px 12px address), `'40px'` in the Customizer PHP. EDD blocks: 13px 15px and 14px 16px copied, show-password `top/right: 3px` (physical side), block checkout button
  56px. EDD orange `#c2410c` typed twice; info blue `$blue` a typed copy of the accent; sub-menu separator `#f1f5f9`
  typed (`header.php`); Caps Lock warning paddings; EDD focus ring style
  copied. Rules that only repeat WooCommerce's own (out-of-stock color, `--wc-form-border-width`, onsale radius).

## 5. Features and design (the user's decisions)

- **EDD Downloads archive layout**: downloads have no layout settings of their own (Premium leaves them out of its
  archive layouts, the theme forces price + Purchase button via `wpbf_edd_archive_layout()`). Idea: let downloads into
  Premium's archive layouts, with the Purchase button as a part to pick and price + button as the default.
- **Shop page numbers**: no settings of their own, and the blog's pagination settings don't reach them (as in 2.13).
  Let the blog's settings style them too?
- **Theme Buttons hover**: setting only the regular color leaves hover at the theme's default color. Idea: an empty
  Hover keeps the button's own color.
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

- Templates: all read and tested (December 19, 2026). Left: go through the findings one by one with the user.
  - Done and decided: header, footer, pre-header, page, post, archive, search, 404, sidebar, search form.
  - **Findings, blog and post layouts** (all old, nothing changed yet):
    - A post split into pages shows "Pages: 1 2 3" under its excerpt in blog lists (`wp_link_pages()` runs there too).
    - Password-protected posts show their featured image in lists and on the post itself, before the password.
    - "Read more" and the hidden title after it have no space between them ("Read moreA post…" for screen readers).
    - Pages in search results show author and date like posts (the user decides).
    - Blog lists load larger pictures than needed at 1400px (1536px wide, shown at 765px), and none of them lazy *(check
      first; phones not measured reliably)*.
    - With the functions: the three blog layouts are nearly the same file, and so are the category and tag parts.
  - **Findings, comments** (old):
    - A comment by a deleted user has no name (and logs a PHP warning): `wpbf_comments()` should use the name saved with
      the comment.
    - Comment dates are fixed to "December 05, 2026" (`F d, Y`, with the zero, also in German); posts use the site's date
      format (the user decides).
  - **Findings, logo and menus** (old):
    - A mobile logo that isn't in the media library (a CDN, an outside address) prints an empty width and height and two
      PHP warnings; the same code serves the desktop logo through the `wpbf_logo` filter.
    - Only a main menu assigned, none for phones: visitors on phones open an empty menu (admins see "Add Menu"). Could
      fall back to the main menu (the user decides).
    - Premium's mega menu: a menu item without saved classes (made by an import or code) would be a fatal error
      (`in_array()` on an empty text in `mega_menu_styles()`); it also prints an empty `<style>` for every menu without
      a custom width *(check first, from the code)*.
    - Premium's Related Posts with other post types typed in: only those sharing the post's categories show, so e.g.
      products never do *(check first, from the code)*.
    - With accessibility: the close icons of the off-canvas and full-screen menus aren't buttons (no keyboard); the
      vertical menu's `nav` has no name; the centered menu's logo is a list item outside the list (a script moves it); the
      header search form sits inside a link; Related Posts' picture links have no name without an image description.
    - With the functions: the two logo files are nearly the same, so are the three menu fallbacks ("Add Menu") and the
      two off-canvas files; unused `$menu_position` in `wpbf_mobile_nav_menu()`; "Background" is only removed from an
      English admin menu (`wpbf_remove_background_link()`).
- The functions behind them, after the templates (added December 19, 2026), function by function: duplicated rules (the
  closing half of `wpbf_inner_content()` had its own copy that drifted apart), filters that never run, dead code.
  Theme: `inc/helpers.php`, `theme-mods.php`, `misc.php`, `body-classes.php`, `gravatar.php`, `class-vars.php`, `init.php`;
  `breadcrumbs.php` (1,400 lines); page options and quick edit (`options.php`, `quick-edit.php`); `theme-settings.php`.
  Premium: `inc/helpers.php`, `class-custom-sections.php`, `archive-layouts.php`, `post-layouts.php`, `theme-mods.php`,
  `related-posts.php`, `shortcodes.php`, `body-classes.php`, `init.php`.
- With the functions: `inc/template-parts/pre-header.php` has the same `wp_nav_menu()` call four times (only the menu
  location and the fallback differ); the output stays the same.
- **Breadcrumbs, last of these** (the user's order, December 19, 2026), starting with a crash: page 2 of a day archive
  is a fatal error with the theme's own breadcrumbs on (`breadcrumbs.php`, `add_day_archive_items()`: a misplaced
  bracket leaves `sprintf()` one argument short). Old (also in 2.12.3); fix it before the next release.
- Integrations: all done, one by one (the user's decision, December 18, 2026: keep them, clean up each): Elementor (the
  free plugin, 4.4.3; not tested: its version 4 elements, Adobe Fonts in its picker), Divi (Divi Builder 4.27.9; not
  tested: Divi 5, editing in its visual builder), Header Footer Elementor (2.9.9), Premium's Customizer import/export,
  GenerateBlocks (2.5.2; Premium's code for it deleted), Brizy in Custom Sections (2.8.27, Pro 2.8.14; not tested: its
  visual editor, headers and footers made in its template builder), Beaver Builder and Themer (2.4.2.5 and 1.3.3.1,
  both from 2021; not tested: newer versions, its editor; Premium's copy of the Themer code deleted), Elementor Pro
  (4.4.3; not tested: its editor; Premium's copy deleted).
- **Password on a Custom Section does nothing** (found December 18, 2026; old behavior, the user decides): a
  password-protected section shows to everyone, whichever editor it's made with.
- Front-end scripts and stylesheets, speed (only needed files per page, size, layout jumps).
- Premium's masonry blog layout without Isotope (the user's idea, December 2, 2026): pure CSS once browsers have it
  (CSS masonry layout, not in every browser yet); CSS columns would change the reading order (1, 2, 3 down each
  column, not across). Infinite scroll appends to it too (`assets/js/infinite-scroll.js`).
- **Block editor**: its own project (`inc/integration/gutenberg/`, `css/block-editor-styles.css`), incl. its hard-coded
  fallbacks for Premium's typography options and the block editor buttons vs the Accent Color. Untouched until its turn.
- Build: `inc/customizer/{js,css}/customizer.*` could join the control bundle.

- **Dated in the code style** (from the PortraitMode starter review, November 7, 2026; the grid redo is in "Start
  here"; the build moved off gulp on November 29): FAQ accordions as `<details name="…">` instead of a script; Sass
  `@import` to `@use`; scripts with `'strategy' => 'defer'` instead of `true` (WP 6.3+). Optional: rem font sizes,
  container queries, range syntax in media queries.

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
  Count "Hide" still shows in the preview (may be fixed by 7fb93809); Custom Logo URL/alt/title don't update; Pre Header column text removes that
  column's menu until reload; the widget footer preview briefly shows the footer bar in default colors.
- Output code reads options nobody registers: `page_background_*`, `edd_menu_item_icon` (and others listed in the
  Customizer plan).
- Footer column texts are stored untranslated (translating them changes output).
- `bin/check-schema.php` needs `-d memory_limit=512M` with WooCommerce active.

## 8. 3.0: drop backwards compatibility (theme 3.0 and Premium 3.0 together)

Decided with the user (November 29, 2026): the old-version safety nets go with the next major version, each with an
upgrade note, and theme and Premium then require each other's 3.0. Before removing each: check what still uses it.

- Premium's frozen CSS for themes before 2.12.2 (`inc/customizer/legacy/styles.php` and the
  `wpbf_premium_theme_ready()` fallback): Premium needs a recent theme; on an older one it only shows "please update
  the theme".
- Premium's frozen responsive CSS for custom breakpoints (`inc/customizer/legacy/responsive.php`, the user's decision,
  December 2, 2026): used on themes before 2.12.2 or when the theme's `responsive-min.css` can't be read; in 3.0
  Premium always uses the theme's file.
- The theme's Kirki safety net for Premium 2.9 and older (`Customizer/Compatibility/kirki-compatibility.php`) and
  Premium's Kirki branch in `inc/customizer/controls/settings-compatibility.php`.
- Old-settings conversions: theme and Premium `inc/backwards-compatibility.php` (incl. the commented-out conversion).
- Deprecated functions kept for custom code: the theme's `inc/customizer/settings/settings-helpers.php`,
  Premium's `inc/deprecated.php`.
- Old style tag names the `wpbf_add_inline_style` filter still accepts (`inc/customizer/customizer-functions.php`).
- `WPBF_PREMIUM_MIN_VERSION` (theme) and `WPBF_MIN_VERSION` (Premium) raised accordingly; the version numbers are the
  user's.

## Decided (don't reopen)

Rules decided for good (Accent Color, Premium switched off) are in `PLAYBOOK.md` section 2. Single items:

- The LifterLMS integration is removed, theme, Premium and test site (the user's decision, December 18, 2026: hardly any
  styling, and nobody ever reported the squeezed dashboard). Don't rebuild it.
- The pre-header's "Text" shows the column's menu too, if one is assigned: intentional.
- A sidebar without widgets keeps its column (the user's decision, December 19, 2026): "None" in the Customizer gives the
  space to the content, and hooks, Custom Sections or Elementor Pro can fill the sidebar without any widget.
- Switching off the header or footer on a single page hides only the theme's own, not one made in Elementor Pro (the
  user's decision, December 18, 2026): Elementor Pro has display conditions for that.
- Right-to-left stays supported (not dropped): removing it would make existing right-to-left sites worse, since
  WordPress flips the direction anyway. Fixes are on the list (section 2), not urgent.
- Left/right settings mirror on right-to-left sites (the user's decision, December 2, 2026): "left" means the
  start side (sidebars, menu layouts, logo, scroll-to-top, helper classes, Premium's off-canvas, Filter sidebar,
  product image side). Labels stay "Left" / "Right"; the Customizer hint can say they mirror.
- The grid's gaps stay padding, not CSS `gap` (the user's decision, December 2, 2026; not even for 3.0): `gap` fixes
  nothing and would change every grid on existing sites (columns' backgrounds and borders lose the gap, every width
  needs new math, Premium's masonry measures the columns).

- Posts on "Inherit Global Settings" follow the Blog / Archive sidebar (as up to 2.12.3; the user's decision,
  December 8, 2026, GitHub issue #62). 2.13 switched them to the global position and silently added sidebars to
  existing sites' posts, so it was undone. Don't change it again without a way to keep existing sites as they are.
- The sale badge is green (`$green`) and only its own settings change it.
- WooCommerce's own styles load on every page (as 2.13's copies did); Premium's option removes them off shop pages.
- Cart menu items stay as in Premium 2.11 (WooCommerce "Cart $0.00", EDD icon only). EDD notices stay as in 2.13.
- Works as designed: transparent + sticky header colors, the current page number with a light Font Color, the phone
  header with cart text (Logo Container Width (Mobile) and the cart options cover it).
- Font alphabets as an option: dropped. The theme keeps its own EDD stylesheet (unlike WooCommerce). Premium's mini
  cart stays off on phones and tablets.
- Old Premium (2.9 and older): frozen safety net and an "update Premium" notice, no blocking. Minimum WordPress 6.6.
- pbfredo's sample content stays for good.
- Customizer preview: blog text fields show the first post's content until reload. Kept on purpose (speed over a
  reload per field; reverted in d1d94cf4).
- Grids are built from divs. A list as a grid (WooCommerce's `ul.products`, Premium's related posts) needs its list
  indent and bullets reset and the gap added back, so the first column starts at the content edge.
- Premium settings page (November 20, 2026): global template settings (Full Width, Remove Title, Transparent Header)
  only switch on, a page can't opt out; on multisite, subsites take the CSS-file setting from the main site. The
  "Compile inline CSS" label stays. Parked (the user knows): "Remove Featured Image" exists in Premium and in the
  theme's post layout; the Blog Layouts tab only unlocks Customizer sections.
- Rename to **Pure Base Framework** ("formerly Page Builder Framework"), decided November 19, 2026, confirmed December 2, 2026; domains
  purebaseframework.com, purebase.io, purebase.dev, purebase.ai. Never change the WordPress.org slug, the `wpbf`
  prefix or option names; keep "Page Builder Framework" in the readme for search; wp-pagebuilderframework.com stays
  (redirects later). Premium's license checks use the old domain: ship the new domain in a Premium update well before
  any switch. Launch together with the first AI feature (the skill). Open: ask the WordPress.org theme team about the
  display name.
- Premium's EDD cart amount in the header ("$0.00 -", the header wrapping on tablets and phones when it's on) isn't a
  bug: it works like WooCommerce's cart amount, is off by default, and the Logo Container Width settings make room
  (the user's decision, December 3, 2026).

## Done (history)

Customizer rebuilt (`archive/2026-11-customizer-plan.md`); every theme setting (`archive/2026-11-settings-audit.md`) and every Premium setting
(Premium `docs/archive/2026-11-settings-audit.md`) checked and fixed; Theme Settings page on heatbox; leaner Google Fonts; one coding
standard, PHP 7.4+, one build command each; WooCommerce redone on Woo's own styles (`archive/2026-11-woocommerce-plan.md`); EDD review
(`archive/2026-11-edd-review.md`); review of everything after 2.13 with browser pass, 2.13's WooCommerce look restored, five
decisions, and the first older problems fixed (November 29, 2026); playbook, testing guide and this list; theme 2.14 and
Premium 2.12 released December 2, 2026 (after a full regression pass and an update-order check).
