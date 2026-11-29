# Upgrade notes: what existing sites will notice

Every change since the last release that a site would notice after updating: a different look, something that works
differently, something removed that a site, child theme or plugin could use, or higher requirements. Covers the theme
and the Premium Add-On. Rules: plugin playbook, "Backwards compatibility".

How to use it:

- Add a line the moment such a change is made (who is affected, what they'll see, what they can do).
- At release: these lines become the release note's heads-up (the user decides how loud), then move under "Released".

## Not released yet (since theme 2.13 and Premium 2.11)

### Requirements

- **PHP 7.4 or newer** for the theme and Premium (the theme said 5.6, Premium said nothing). WordPress 6.6 or newer for
  both (Premium now says so in its header). Sites on older PHP won't get the update offered by WordPress.

### Looks different

- **New default colors** (theme and Premium): accent blue `#2563eb` (was `#3ba9d2`), hover `#3b82f6`, brand colors
  `#1e293b` / `#475569` (darker), base grays `#e2e8f0` / `#f1f5f9` (were `#dedee5` / `#f5f5f7`), status colors green
  `#15803d`, red `#c62828`, yellow `#a16207`, EDD orange `#c2410c`. Affects every site that never set these colors in the
  Customizer (most sites): links, buttons, borders, light backgrounds, notices. Keep the old look: set the old values
  in the Customizer.
- **WooCommerce redone**: WooCommerce's own styles load again with a small theme layer on top (the theme's old copies
  of Woo's styles are gone). Every shop looks a little different: shop grid, product page, cart, checkout, My Account,
  notices, sale badge, tabs, quantity box (44px high). The Cart and Checkout blocks now get the theme's look; other Woo
  blocks (product grids, mini cart block) keep WooCommerce's own look. Customizer Woo settings still apply.
- **EDD**: the Downloads archive shows each download's price and Purchase button instead of author, date and Read more;
  an empty checkout gets a "Browse Downloads" button; EDD blocks (checkout, login, register) get the theme's fields and
  square buttons; adding to cart shows the theme's spinner.
- **Spinners**: adding to cart (Woo, EDD) and Premium's infinite scroll show the theme's spinner (infinite scroll had
  an animated GIF).
- **LifterLMS**: notices get their light accent background again.
- **Form fields and buttons** (theme): "button" and "reset" form buttons look like the theme's buttons (were the
  browser's gray boxes) and follow the Customizer's Theme Buttons settings; disabled ones are faded. Submit buttons show
  the keyboard focus ring like the theme's buttons. Date, time, month and week fields, the color picker and fieldsets
  get the theme's field look; the file field's button looks like a small theme button (Theme Buttons settings apply).
  Checkboxes, radio buttons, sliders and progress bars use the theme's accent color instead of the browser's blue (a
  slightly different blue on every site; Premium's global accent color when set, not the Customizer's link "Accent
  Color"). A list-style select (multiple choice) has no dropdown arrow anymore.
  The loading spinner on a regular (gray) theme button is visible now (it was white on gray).
- **WooCommerce category tiles**: the product count "(14)" is plain text instead of highlighted yellow.
- **Premium**: Hamburger Icon Size `16px` and the sticky Logo Area Background `#f5f5f7` now apply when set to exactly
  those values (they were skipped); the mini cart's Checkout button keeps the primary button colors when a Theme Button
  color is set.

### Works differently

- **Premium Related Posts**: with no categories typed in, shows posts from the same categories as the post (it showed
  the latest posts). Sites that want the old behavior: type the categories in, or use the `related_posts_query_args`
  filter.
- **Premium widths typed without a unit** (Navigation Width on the stacked advanced logo row, Transparent Header Width,
  Sticky Navigation Width, Footer Width) now apply as px. A site that typed `1400` saw no effect before; it now gets
  1400px.
- **Premium post layouts**: the sidebar picked on a single post wins over its post type's Sidebar setting.
- **Premium + custom breakpoints**: WooCommerce's own small-screen layout follows Premium's medium breakpoint (Premium's
  copy of Woo's old small-screen styles is gone).
- **Cart menu item** (theme and Premium): WooCommerce's stored copy of the cart menu item gets a new name when its
  settings change, so visitors see the new look right away (their stored copy is replaced once).

### Removed (could matter to child themes, custom code or other plugins)

- Style handles `wpbf-woocommerce-layout` and `wpbf-woocommerce-smallscreen` and their files
  (`css/min/woocommerce-layout-min.css`, `css/min/woocommerce-smallscreen-min.css`). Code that dequeues them does
  nothing now; code that loads them gets a missing file.
- Files: the theme's copies of WooCommerce's fonts (`fonts/WooCommerce.*`, `fonts/star.*`), the icon font copy in
  `css/min/` (it loads from `fonts/`), 29 images (`img/icons/credit-cards/*`, `img/icons/edit.png`,
  `img/icons/loader.svg`, `img/edd/loading.gif`, the `.gif` card icons and amazon/paypal/iphone icons in
  `img/edd/icons/`), Premium's `assets/img/loader.gif`. A child theme's CSS pointing at one of these shows nothing there.
- (Kept, no issue: the LifterLMS color helpers `wpbf_lifterlms_hex_to_rgb()`, `wpbf_lifterlms_adjust_hex()` and
  `wpbf_lifterlms_get_luminance()` were deleted with the unused LifterLMS color settings, then restored as deprecated
  functions, since custom code might call them. The deleted files `lifterlms-customizer-settings.php` and
  `lifterlms-styles-backup.php` were never loaded.)

## Released

(Moved here at each release, with the version.)
