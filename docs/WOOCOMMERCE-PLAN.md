# WooCommerce: new styling approach

> **Record of past work.** Its open items were moved to the theme's `docs/TODO.md` (November 29, 2026), the one to-do list; how we work is in `docs/PLAYBOOK.md`. Kept for the details and reasons.

Started November 28, 2026. Block editor is a separate integration and stays out of this.

## Today

- The theme switches off WooCommerce's own three stylesheets (`woocommerce_enqueue_styles` -> empty, in
  `inc/integration/woocommerce/woocommerce.php`) and ships its own copies instead:
  `assets/woocommerce/scss/woocommerce.scss`, `woocommerce-layout.scss`, `woocommerce-smallscreen.scss` (about 2,500
  lines).
- Those copies were last brought up to date in 2022. WooCommerce is at 11.3 now, and its own stylesheets have grown to
  about 3,700 lines. Anything Woo added since then gets no styling with our theme.
- Woo's block-based pages (Cart and Checkout blocks, product grids) don't use those stylesheets at all, so they never
  get the theme's look.

## New approach

Keep WooCommerce's own styles switched on and add a thin layer on top that only carries our look:

- colors from the theme's color variables (`--base-color`, `--brand-color`, `--accent-color` and their `-alt`)
- buttons like the theme's buttons
- form fields, borders, corner radius
- notices, the sale badge, the star rating
- the quantity +/- buttons

Woo updates then stop breaking layouts, and the block pages pick up the same look.

Done November 28, 2026: Woo's own styles load again; the old copies (`assets/woocommerce/scss`,
`css/min/woocommerce*-min.css`) are deleted.

## What the theme supports (November 28, 2026)

- **Styled:** the classic shop pages (shop, categories, product, classic cart and checkout, my account) in
  `assets/woocommerce/scss/woocommerce.scss`, and the **Cart and Checkout blocks** in `woocommerce-blocks.scss` (its
  rules only apply inside those two blocks; the file prints after Woo's block styles, at the end of the page).
- **Not supported:** every other Woo block (Product Collection and the older product grid blocks, Mini Cart, featured
  product/category, ...). They keep Woo's own look; they only pick up the theme's colors through Woo's color variables
  (`--wc-primary` etc. in `woocommerce.scss`). Matching them to the shop page was tried and dropped: Woo's scripts
  (add to cart loader, "View cart" pop-up, the mini cart drawer) can't be matched without chasing every Woo release.
  The theme's shop pages and Premium's menu cart are what PBF offers instead.
- Test pages on pbfredo: "Classic Cart", "Classic Checkout" and "Woo Blocks" (under Shop in the menu).

## Keep working

Done November 28, 2026:

- Premium's custom medium breakpoint is passed to Woo (`woocommerce_style_smallscreen_breakpoint`, Premium's
  `inc/settings/functions.php`); the dead lines that removed the old theme stylesheet are gone.
- Every Customizer Woo setting checked with test values on the live pages. Order matters: Premium's Woo stylesheet
  (which carries the Customizer CSS when Premium is active) and the Customizer CSS file are made to load after
  `wpbf-woocommerce` (`wpbf_woo_scripts()`); otherwise the new layer beat the Customizer settings.
- Premium's own Woo stylesheet relies on nothing from the old copies; Quick View and the cart dropdown look right.

Still open:

- The `wpbf_woocommerce_scripts` filter (sites that switch our Woo styles off): not tested.
- The instant Customizer preview, a site without Premium, and the Customizer CSS as a file: covered by the code, not
  seen in the browser.
- Existing shops will look a little different after the switch: say so in the release notes.
- For the design pass (phone): product tabs wrap onto separate lines, each a box; the header with both cart items
  (EDD and Woo, "Cart $199.00 -" plus count) wraps onto several lines next to the menu icon.

## Steps

1. Take screenshots of the shop pages as they look today: shop, category, product, cart, checkout, my account, mini
   cart (classic and block versions).
2. Switch Woo's styles back on and note what looks off.
3. Write the layer, area by area.
4. Compare with the screenshots; fix what differs on purpose vs. by accident.

Needs real shop data: the Premium session left 4 test products on pbf.local.

## Do first: default colors

The new default colors (if any) come before this, since the Woo layer is built on the same color variables.
