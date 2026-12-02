# Measuring before/after (pbfredo.local)

Proves that a CSS change moves nothing it shouldn't: every element on every Test Index page, at three widths, left
to right and right to left, measured before and after the change. Used for the CSS foundation steps (grid, start/end,
spacing and type variables). Needs Node 22+, Python 3 and Chrome; output goes to `wp-content/uploads/pbf-snap/`
(outside the repo).

1. **The page list** (once, and again when the Test Index changes), in `app/public`:
   `php -d memory_limit=512M -d extension=mysqli -d mysqli.default_port=10047 wp-content/themes/page-builder-framework/bin/measure/urls.php`
   writes `urls.json`: each Test Index entry as its page and switch (`?pbf=…`).
2. **Before:** with the old CSS built, `node bin/measure/measure.mjs before` (about 130 entries × 1400/768/375 ×
   left to right / right to left; each page is loaded with its switch, `+rtl` for right to left). Options:
   `node measure.mjs <run> [parallel] [entries] [widths] [dirs]`, e.g. `after 4 0,1,2 1400 ltr`.
3. **After:** build the change, `node bin/measure/measure.mjs after`.
4. **Compare:** `python bin/measure/compare.py before after` (optionally `ltr`/`rtl` and a px tolerance). It lists, per
   page, elements whose box (position, size) moved and elements whose computed values changed: margins, paddings,
   gaps, `top/right/bottom/left`, font size, line height, letter spacing, font family, width, height, also of
   `::before`/`::after`. Plus pages whose sideways scroll changed. `SHOW=20` prints more per page.

Notes:

- Measure "before" and "after" back to back: test content that changes between runs (dates, the cart, a new post)
  shows up as differences. Run "before" against itself once (`before2`) to see what moves on its own.
- Only what's on the page after loading is measured: opened menus, popups, hover and focus need a check by hand
  (`docs/TESTING.md`).
- Delete `uploads/pbf-snap/` when done; it can hold several hundred MB.
