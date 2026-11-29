# Page Builder Framework: roadmap

The one place to look. Four steps, one at a time; only ever think about the next one. Details live in
`CUSTOMIZER-PLAN.md` ("For later") and `SETTINGS-AUDIT.md`; this file only says what's next and where things belong.

Last updated: November 29, 2026.

## Done

- **Customizer rebuilt** (November 18-19, 2026): own control engine, settings schema, CSS per area, instant preview.
  `CUSTOMIZER-PLAN.md`.
- **Every theme setting checked** against its label (November 19) and the 30 problems sorted (November 27-28): 26 fixed,
  4 kept on purpose, block editor buttons left out. `SETTINGS-AUDIT.md`.
- **Every Premium setting checked** (November 28): 10 problems fixed. Premium's `docs/SETTINGS-AUDIT.md`.
- **Theme Settings page** on the new heatbox (2.12.3).
- **Leaner Google Fonts**: one rule per font file, unused fonts deleted, text font preloaded, more weights per font
  (variable fonts get every weight). Switched-off fonts don't load.
- **Foundation** (November 29, 2026): one coding standard for theme and Premium (`composer lint`, must pass before
  committing), PHP 7.4+ for both, one build command each (`pnpm build`), setup notes (`readme.md`, Premium
  `README.md`), release checklist (`RELEASE.md`). WooCommerce redone on Woo's own styles (`WOOCOMMERCE-PLAN.md`).

## 1. Finish the Customizer control styling (running)

One clean, consistent look for every control, close to WordPress's own. Session "Uniform styling for the theme's
Customizer controls". Open there: the undo icon, the last check.

## 2. Premium settings check (done)

Done November 28, 2026: every Premium Customizer setting checked live and in the preview, 10 problems fixed (Premium
`docs/SETTINGS-AUDIT.md`). Left from it:

- Infinite scroll loader (blog and shop): an old animated GIF (`assets/img/loader.gif`, used by `js/infinite-scroll.js`
  and `js/wpbf-premium-woo-infinite-scroll.js`). Give it a modern look, e.g. the theme's own CSS spinner
  (`.wpbf-button.is-loading`). User, November 28, 2026: not now, note it.
- The theme's cart menu item "Count" doesn't show a change until the visitor's cart changes (WooCommerce's stored cart
  fragment) when Premium is off; Premium fixes it for all cart menu item options (`woocommerce_cart_fragment_name`).

## 3. Settings and grouping review (your decisions)

Which settings to add, modernize or drop, and whether the Customizer panels and sections are grouped sensibly. Claude
prepares a list to decide from; nothing changes without your yes. Open decisions already waiting:

- Font alphabets: load only the ones the site needs, as a Customizer option (default: all).
- Slider numbers typed without a unit are saved without "px" (the theme adds it, Premium doesn't).
- Premium's HTML code fields get no color highlighting (turning it on also shows HTML warnings).
- Related Posts shows the latest posts, not posts from the same category (unless categories are typed in).
- The shop's off canvas "Filter" button is hidden from screen readers (`aria-hidden="true"`).

## 4. "Built right" review of the rest of the theme

Area by area, like the Customizer rebuild: what's there, what's wrong, fix in small steps.

- Templates: header, footer, blog, posts, pages, archives, search, 404 (and the hooks child themes rely on).
- Integrations: WooCommerce (styling session running), EDD (done, `EDD-REVIEW.md`), then LifterLMS (its Customizer
  settings file never loads, an unused style backup), Elementor / Elementor Pro, Beaver Builder / Beaver Themer, Divi,
  Header Footer Elementor, Premium's GenerateBlocks and Customizer import/export.
- Block editor: its own construction zone, to be tackled too (user, November 28, 2026); not touched while fixing other
  areas until it's its turn.
- **Spacing and type system** (user, November 29, 2026): colors have one set of variables, spacing and font sizes
  don't (values scattered across the SCSS and the Customizer CSS). One small set of sizes, like the colors, so
  everything matches out of the box.
- **Accessibility baseline** (user, November 29, 2026), once for the whole theme rather than page by page: visible
  focus ring everywhere, contrast of text and buttons (also with Customizer colors), everything usable by keyboard
  (menus, cart dropdown, Quick View, tabs, quantity), screen reader labels, form errors tied to their fields, reduced
  motion respected, zoom to 200%.
- Front-end scripts and stylesheets, speed.
- Settings page code (e.g. the compatibility notice).
- Not tested yet (needs real shop data): WooCommerce products per row, cart count, AJAX add to cart, block cart/checkout
  colors. (EDD's cart menu item and "Count" preview: tested and fixed, `EDD-REVIEW.md`.)
- Theme Buttons: setting only the regular color leaves hover at the theme's default color (looks off). Idea: an empty
  Hover keeps the button's own color. User noticed it November 28, 2026; older than 2.13.
- Customizer leftovers: the font list is sent 13 times (Customizer page could be half the size); typography select after
  a reset; color fields showing `#000000` for transparent; a few preview-only glitches; small code cleanups.
