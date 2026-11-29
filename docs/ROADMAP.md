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
- **Review of everything after 2.13** (November 29, 2026, theme and Premium, read only, then fixed one by one): five
  things that could break sites fixed at the root (WooCommerce price sizes, the theme's Woo stylesheet loading as in
  2.13, Premium on an older theme only warns and keeps the theme's colors, Premium's "remove WooCommerce styles" option,
  Premium's breakpoint hints), small leftovers cleaned up, `UPGRADE-NOTES.md` complete. Rules for stylesheet changes:
  `STYLING-RULES.md` (ask first, show before committing).

## Next: before releasing 2.14

1. **Browser pass, one area per session**: shop, product page, cart and checkout, EDD, header and menus, blog. Each area
   goes through all 16 directions under "Review areas" below (the ones marked **first** before 2.14), not only the look.
   One extra session for what cuts across all areas: without Premium (and Woo only / EDD only), right-to-left, a site
   with older saved settings, speed. Findings listed first, nothing changed without your yes; accessibility points go
   with their area (Quick View's link acts as
   a button but Space doesn't open it, no focus trap in Quick View and the Filter sidebar, the infinite scroll
   "Loading" announcement). Also click through the rebuilt scripts once: mobile menu, sub-menus by keyboard, search
   item, quick edit, notices.
2. **Your decisions** (made November 29, 2026): the EDD Downloads archive stays as it is (price and Purchase button,
   no author/date or Read more; otherwise it follows the blog's archive layout). Plain notices after a failed
   Ajax add to cart show in WooCommerce's info style, errors in the error style (done).
3. **Typed-in and copied sizes** (WooCommerce 44px and paddings, the disabled-button padding, EDD block paddings, EDD's
   orange, the info blue as a copy of the accent, the sub-menu separator gray, LifterLMS' typed default): fixed with the
   spacing and type system below, not one by one.
4. **Optional**: the same calm read-only look at what's already in 2.13 (the Customizer rebuild and settings fixes).

## 1. Customizer control styling (done)

Done November 28, 2026: one clean, consistent look for every control, close to WordPress's own, including the calm
undo arrow (session "Uniform styling for the theme's Customizer controls"; all pushed).

## 2. Premium settings check (done)

Done November 28, 2026: every Premium Customizer setting checked live and in the preview, 10 problems fixed (Premium
`docs/SETTINGS-AUDIT.md`). Its two leftovers were fixed November 29: infinite scroll shows the theme's spinner instead
of an old GIF, and the theme's cart menu item follows its settings right away without Premium too.

## 3. Settings and grouping review (your decisions)

Which settings to add, modernize or drop, and whether the Customizer panels and sections are grouped sensibly. Claude
prepares a list to decide from; nothing changes without your yes.

Decided November 29, 2026: font alphabets as an option (dropped: browsers already skip alphabets a page doesn't use);
slider numbers without "px" (already fixed: Premium adds px like the theme); HTML code fields now show colors, without
HTML warnings; Related Posts shows posts from the same categories unless categories are typed in; the shop's "Filter"
button already works with screen readers and the keyboard.

## 4. "Built right" review of the rest of the theme

Area by area, like the Customizer rebuild: what's there, what's wrong, fix in small steps.

- Templates: header, footer, blog, posts, pages, archives, search, 404 (and the hooks child themes rely on).
- Integrations: WooCommerce (done, `WOOCOMMERCE-PLAN.md`), EDD (done, `EDD-REVIEW.md`), then LifterLMS (its Customizer
  settings file never loads, an unused style backup), Elementor / Elementor Pro, Beaver Builder / Beaver Themer, Divi,
  Header Footer Elementor, Premium's GenerateBlocks and Customizer import/export.
- **EDD Downloads archive layout** (user, November 29, 2026; for later): downloads have no layout settings of their
  own. Premium leaves them out of its archive layouts (`wpbf_edd_remove_settings_post_type`, like Woo and LifterLMS),
  so the archive uses the blog's layout, and the theme forces price + Purchase button (`wpbf_edd_archive_layout()`).
  Idea: let downloads into Premium's archive layouts (grid, columns, parts), with the Purchase button as a part to pick
  and price + button as the default.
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

## Review areas (theme and Premium, WooCommerce and EDD in mind)

The full list of directions to check (user, November 29, 2026). Before the next release, the ones marked **first**;
the rest when a release touches that area or a user reports something.

1. **Default look** (fresh install, nothing set): every Woo page (shop, category, tag, search, no results, page 2,
   every product type, cart, checkout, order received, every My Account page), every EDD page, Cart and Checkout
   blocks vs classic, the unsupported Woo blocks, spacing / font sizes / buttons consistent with normal pages, empty
   states (empty cart, no orders, no downloads, no products).
2. **Customizer settings work**: every Woo and EDD setting (theme and Premium) at default and with a test value; the
   instant preview and after Publish (**first**: the instant preview for Woo settings); edge values (0, huge, empty,
   no "px"); settings that hide or override each other; old saved settings still give the same result.
3. **Customizer output**: nothing printed for defaults, no duplicate or dead rules, CSS as a file vs. in the page
   (**first**), load order (Customizer settings win), cache cleared on update.
4. **Global settings reach the shop**: colors, buttons, fonts, corner radius, fields, page width, custom breakpoints,
   sidebars, full width / contained, transparent and sticky header on shop pages.
5. **Phones and tablets** (**first**): every page from 1. Known: product tabs wrap; the header with both carts (EDD +
   Woo) wraps. Tables don't run off the screen, tap sizes, menus and cart dropdown by tap.
6. **Accessibility** (**first**): see "Accessibility baseline" above.
7. **Interactions**: add to cart (shop, product, Quick View, EDD), remove, quantity, coupon, shipping / payment change,
   spinners and "added" states alike in Woo and EDD, off canvas filter, infinite scroll, image flip, sale badges.
8. **Without things**: a site without Premium (**first**), Woo only, EDD only, both, no JavaScript, our Woo styles
   switched off (`wpbf_woocommerce_scripts` filter).
9. **Other environments**: right-to-left, long translations, other currencies and price formats, taxes on/off, logged
   in vs. out.
10. **Page builders and blocks**: shop pages built with Elementor / Beaver Builder, Woo shortcodes in pages, block
    editor (its own project).
11. **Other plugins**: Woo extensions (subscriptions, bookings), payment gateways (Stripe, PayPal fields), EDD add-ons,
    LifterLMS next to Woo.
12. **Speed**: only needed files load per page, size of the theme's own styles, layout jumps while loading.
13. **Future updates**: a short test list to run after each WooCommerce or EDD release.
14. **Code health**: done November 29, 2026 (coding standard, no PHP warnings or console errors, no unused code).
15. **Docs and release**: release note (when releasing; the user asks), upgrade note ("shops look a little different"),
    Customizer settings docs, theme page screenshots.
16. **Existing sites after the update** (**first**): the WooCommerce redo and the new default colors change how sites
    look; check a site with older saved settings.

Left from the WooCommerce redo (design pass, the user's): the old smaller checkout headings and the cart totals title
bar were not brought back.
