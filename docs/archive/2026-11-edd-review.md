# Easy Digital Downloads: review

> **Record of past work.** Its open items were moved to the theme's `docs/TODO.md` (November 29, 2026), the one to-do list; how we work is in `docs/PLAYBOOK.md`. Kept for the details and reasons.

November 28, 2026. Theme 2.13 and Premium 2.11 with EDD Pro 3.3.5 on pbfredo.local (a test copy, not the live site).
Checked: the Downloads archive, single downloads (one price, several prices, free), the purchase buttons, EDD's block
checkout (fields, notices, discount, remove, empty cart, a test purchase), receipt, confirmation and order history, the
login and register blocks, EDD's shortcodes ([downloads], [purchase_link], [download_cart], [purchase_history],
[download_history], [edd_profile_editor], [edd_login], [edd_register], [download_checkout]), the cart menu item and
Premium's mini cart (desktop, tablet, phone; empty and with items; add and remove without a reload), sidebars, every EDD
Customizer setting live and in the preview, the keyboard, screen readers and RTL.

## Fixed

Theme:

- Price options (a download with several prices) can be picked with the keyboard and screen readers; the real radio
  button was hidden. In RTL the circles sit next to their text.
- Purchase and the other EDD buttons show the focus ring when reached with the keyboard.
- WordPress' "Caps lock is on" warning on EDD's register form showed all the time as a huge arrow (its styles only load
  in the admin). Now it's a small yellow notice that only shows when Caps Lock is on.
- EDD's block forms (checkout, login, register, ...) look like the theme: fields as tall as the theme's (they were much
  thinner), square buttons that don't jump on hover (the discount's Apply button was a pill), the theme's greys for
  borders, no grey box around the discount field. The Customizer's button settings reach these buttons too. Own small
  stylesheet (`assets/edd/scss/edd-blocks.scss`), printed after EDD's block styles and only where they're used, like
  the WooCommerce blocks layer.
- "Hide from non-Shop Pages" kept the cart icon off the Receipt page (EDD 3 has a Confirmation and a Receipt page).
- The Customizer's Count switch reloaded the whole preview (a typo); now it updates just the header.
- Cart menu items (EDD and WooCommerce): screen readers heard "Shopping Cart" twice and "2Items in Cart"; now
  "Shopping Cart, 2 items in cart". The icon has no tooltip any more.
- The Downloads archive looked like the blog (author, date, Read more). It shows each download's price and Purchase
  button now (with the price options where there are several), like EDD's own downloads grid.
- An empty checkout gets a "Browse Downloads" button (EDD's name for downloads, so a renamed label follows).

Premium:

- The mini cart shows the price option ("Plugin License — 5 sites"); two licenses of one download looked the same.
- Removing an item from the mini cart without JavaScript works again (EDD now wants a security code in the link).
- The EDD cart menu item can show "Cart" text (own wording possible) and the cart amount, like WooCommerce's. Both are off
  by default, so sites keep the look they have.

## Kept on purpose

- The theme keeps its own EDD stylesheet (`assets/edd/scss/edd.scss`) instead of going back to EDD's, unlike the new
  WooCommerce approach. EDD's own stylesheet has barely changed since the copy was made, looks plainer, and has none of
  the cart menu item styles. The newer block pages get the small layer above instead.
- Premium's mini cart stays off on phones and tablets; tapping the cart icon opens the checkout.
- The archive title "Archives: Downloads" follows the theme's archive headline setting, like every other archive.
- The PHP warnings on pbfredo's checkout come from EDD's own Stripe code (the site isn't connected to Stripe).

## Done by the WooCommerce styling session (not pushed yet at the time of writing)

- Readable status colors (`assets/scss/config/_config.scss`): EDD's error notices were a light red, "Added to cart" an
  even lighter green. Theme commit 6d64bbba recompiles `css/min/edd-min.css`.
- Premium redefined the old, lighter default blue (#3ba9d2), so EDD's buttons showed it instead of the theme's #1a73a8.
  Premium commit f5926c3.
- When both land: `css/min/edd-min.css` is edited by hand in both (one line). `sass --style=compressed` builds a file that
  differs from the shipped one in more than these changes, so re-apply the other side's rules by hand instead.
  The Caps Lock warning uses `$yellow` (#e8bb1a here, #a16207 after their change).

## Parked

- EDD's cart icon has no icon choice (cart, basket, bag) like WooCommerce's; with the icon font off it reads an
  `edd_menu_item_icon` theme mod that no setting writes.
- Mobile header with both a WooCommerce and an EDD cart squeezes (two carts on one site is unusual).
