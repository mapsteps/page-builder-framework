# Upgrade notes: what existing sites will notice

Every change since the last release that a site would notice after updating: a different look, something that works
differently, something removed that a site, child theme or plugin could use, or higher requirements. Covers the theme
and the Premium Add-On. Rules: plugin playbook, "Backwards compatibility".

How to use it:

- Add a line the moment such a change is made (who is affected, what they'll see, what they can do).
- At release: these lines become the release note's heads-up (the user decides how loud), then move under "Released".

## Not released yet (since theme 2.14.1 and Premium 2.12)

### Looks different

- **Pages without posts** (a search without results, an empty category, tag, author or blog page) no longer read like an
  error ("Oops, this article couldn't be found! Something went wrong."). They keep their normal headline ("Search Results
  for: …", "Category: …", following the headline settings) with "No results found." or
  "There are no posts here yet.". The new sentences are English until translated. Own texts through the
  `wpbf_no_post_headline` and `wpbf_no_post_content` filters still show (the headline filter now gets an empty text
  instead of the old one). Content placed before or after the page title (hooks, Custom
  Sections) now shows on these pages as well.
- **Icons no longer turn into odd letters** ("ï„…" instead of the menu arrow, cart or social icons), as seen on some
  sites: when a browser read `css/min/iconfont-min.css` in another encoding than UTF-8, each icon became three
  letters. The file now writes the icon codes as plain text (`\f102`). Sites where the icons were fine see no change.
- **Premium with custom breakpoints** (Theme Settings → Breakpoints): the phone/tablet CSS is now the theme's own
  (`css/min/responsive-min.css`, with the site's widths), not Premium's copy from 2021. Sites with custom breakpoints
  get what the theme changed since then, as sites without them already have: wide blocks on pages without sidebar
  as wide as on other sites (`width: auto` was missing), the grid divider in the theme's border color
  (was a fixed gray `#d9d9e0`), and on phones the pre-header's menus centered and wrapping with their sub menus hidden,
  the footer's menus wrapping. With an older theme (before 2.12.2), or if the theme's file is missing or written with
  other widths, Premium prints its old copy as before (now frozen in `inc/customizer/legacy/responsive.php`).
- **WooCommerce classic cart, Premium with a custom medium breakpoint**: the coupon field takes WooCommerce's phone
  width (half the row, beside "Apply coupon") wherever WooCommerce's phone layout starts; it stayed 180px between 769px
  and the custom width. Without custom breakpoints nothing changes (180px from 769px, Woo's phone width below).
- **EDD Amazon Payments boxes**: their desktop size starts at 769px (was 768px), like every other tablet rule.
- **Right-to-left sites, every grid** (content and sidebar, footer widgets, shop, blog grid and masonry, Related
  Posts, any `wpbf-grid` in content): the gap between columns is on the reading side, so grids mirror the
  left-to-right layout exactly. Before, it stayed on the left: the grid stuck out on the left (sideways scrolling
  on tablets and phones, on desktop with Premium's full-width pages) and columns sat one gap off (sidebar closer to
  the content, uneven footer columns). The divider grid's line is on the reading side too (on phones it no longer
  shows on stacked columns). Premium's masonry layout fills its columns from the right (the first post on the right,
  as the other grids). Left-to-right sites:
  no change (checked on every Test Index page at 1400, 768 and 375px: every element in the same place).
- **Right-to-left admin**: the theme's notices (activation, Black Friday, Premium's compatibility warning) have the
  gap between icon and text on the correct side (the text touched the icon). The Customizer's controls mirror too: headings and tabs no
  longer stick out of the panel, the device icons have their gap before the label, toggles, sliders, color pickers,
  selects and spacing fields are the left-to-right layout flipped (the toggle's dot moves to the start side when on),
  label tooltips stay inside the panel, the Normal/Hover labels of color rows sit over their circles, the alignment
  buttons' arrows flip (they mean the start / end side), the color picker's hex field stays left to right, button sets'
  rounded corners sit outside, and the tablet/phone preview frame is centered (it was off-center since before 2.14).
  Left to right unchanged (every Customizer section measured before and after at 1400px).
- **Right-to-left sites, everything else** (theme and Premium): the layout is the mirror of left to right (measured
  on every Test Index page). Among what changes: blog, breadcrumbs, sub menu and shop text alignments (a saved "Left"
  is the start side: right), quotes, aligned images and their gaps, comment replies and dates, post meta avatar,
  Previous/Next links (with the "post title" style, their arrows point the other way; the translatable "Previous
  Post" / "Next Post" arrows are up to the translation, as in WordPress), table headings, the phone header's icons, the footer bar's second column (centered on phones
  again), the header cart's badge and drop-down, EDD's downloads grid and checkout total,
  the select arrow. Left/right settings mirror (the user's decision): sidebars and menu layouts already
  did; now also Premium's off-canvas menus ("Right" opens from the left, pushing the page the other way), the phone
  off-canvas menu, the Filter sidebar, mega menu columns, menu hover effects' alignment, "Product page: image on the
  right", the list-view shop image, the checkout's side-by-side order review, the helper classes
  (`wpbf-margin-left`, `wpbf-padding-medium-right`, ...) and the Customizer's left/right paddings (page, sidebar
  widgets, menus, blog boxes); Premium's parts of this come with Premium alone, on any theme version. Quotes with
  WordPress's "Align text left" / "Align text right" keep that side (as WordPress keeps these settings), with their
  line and indent on the text's side. Table captions are centered, as left to right (2.14 put them on the right).
  Sites that added their own right-to-left fixes for these may now see them doubled and can remove them.
  Left-to-right sites: no change.
- **Divider grid** (`wpbf-grid-divider`, also the Customizer's sidebar Gap "Divider"): 20px on each side of the line
  (was 25px), so text sits 5px closer to it. It now fits the page's 20px side space: the grid no longer sticks out
  5px past the screen edge on screens narrower than about 1210px (the page could be swiped sideways). A gap size class
  now changes it too (`wpbf-grid-divider wpbf-grid-large`: 35px; before, the divider ignored them).
- **Pages in search results** no longer show author and date; posts still do.

### Works differently

- **Posts split into pages, in blog lists**: "Pages: 1 2 3" only shows below full posts now, no longer below excerpts
  (or in lists without text). The post itself keeps it.
- **Comments by a deleted user** show the name saved with the comment (linked to their website if they left one),
  like visitors' comments. Before, the name was empty and a PHP warning was logged.
- **Premium, mega menu**: a menu item saved without classes (written by an import tool or code) no longer stops the page
  with a fatal error. Menus without a custom width no longer print an empty `<style class="wpbf-mega-menu-styles">`.
- **Premium, Related Posts with other post types** (products, pages) typed in and no categories: shows the latest items
  of those types again, as before Premium 2.12 (since then the block was missing, or showed only the posts of a mix).
  Posts in such a mix are the latest too, no longer those from the same categories. A sticky post no longer comes on
  top of the number set.
- **Comment dates** follow the site's date format (Settings → General), like post dates. They were always in the form
  "December 05, 2026", also on translated sites; with WordPress's default format only the zero goes. A site that changed
  the format through a translation of the theme gets the one from its settings.
- **Breadcrumbs on page 2 and further of a day archive** no longer stop the page with a fatal error (the theme's own
  breadcrumbs; old bug).
- **Sites with the "Breadcrumb Trail" plugin**: the theme's breadcrumbs work next to it now. Before, the theme left its own
  out when the plugin was active: the Breadcrumbs setting did nothing and Premium's `[wpbf-breadcrumbs]` shortcode
  stopped the page with a fatal error. If the setting is on, the theme's breadcrumbs now show, possibly next to the
  plugin's own: switch one of them off.
- **Breadcrumbs with Rank Math** (theme, and Premium's `[wpbf-breadcrumbs]`): if Rank Math's own breadcrumbs are switched
  off, the theme's show; before, there were none at all. Sites with the theme's Breadcrumbs setting on and Rank Math's
  off get breadcrumbs after updating: switch the setting off if you don't want them.
- **Breadcrumbs, markup**: the last item (the page you're on) no longer has the extra `<span itemprop="item">` around its
  name, as in Google's example. It looks the same.
- **Premium, `[wpbf-woo-menu-item]` and `[wpbf-edd-menu-item]`** (the cart icons) show where they're placed in the content;
  before, they were always at the top of it.
- **Premium, `[wpbf-breadcrumbs]` with Yoast's, Rank Math's or SEOPress's breadcrumbs**: they show where the shortcode is
  placed; before, at the top of the content. With SEOPress, the theme's no longer show as well.
- **Author pages** have the hooks `wpbf_before_page_title` and `wpbf_after_page_title` now, around the author box, like all
  other archives. Content hooked there (custom code, Custom Sections on all archives or the entire site) now shows on
  author pages too. To keep a Custom Section off them: its "Exclude" setting, "Author Archive".
- **Vertical videos** (e.g. YouTube Shorts) pasted into the content get a tall box, 360 pixels wide and centered (full width
  on phones), instead of sitting small between black bars in the wide one. Existing pages with such videos get taller. It
  follows the size the provider sends: `youtube.com/shorts/…` links are vertical, `youtu.be/…` links of the same video
  aren't. Other videos stay as they are. To change the width: `.wpbf-responsive-embed-vertical { max-width: … }`.
- **The "document" SVG icon** (`wpbf_svg( 'document' )`) shows a document, like in Premium, instead of a calendar. Only for
  sites without Premium that use it in their own code; the theme itself doesn't use it.
- **Removed the PHP function `wpbf_array_to_js_object()`**: a leftover from building the Notice block in 2021, not used by the
  theme or Premium. Only custom code calling it would notice (use `wp_json_encode()`).
- **The theme's search form keeps the searched word** on search results pages (widgets, page content); it was
  empty again before. Elsewhere it stays empty, and the header's search still opens empty.
- **Archive titles on translated sites** (theme and Premium) are now WordPress's own, in the site's language. With "Hide
  Prefix", day archives had the English order ("November 29, 2026", now "29. November 2026" in German). With a Premium
  layout for the archive type, the prefix was English too ("Category:", "Day:", now "Kategorie:", "Tag:"), and the title
  after it sits in a `<span>`, as without Premium's layout. English sites read the same, except post format archives
  with "Hide Prefix": "Asides" instead of "Aside", as WordPress names them.
- **Pages without the theme's content wrapper** no longer print one `</div>` too many, which put the footer outside the
  page's container. Two cases: "Custom Width" chosen without a width while Premium sets the post type to full width, and
  a wrapper removed with the `wpbf_inner_content` filter (Beaver Builder's template preview, child themes). Custom code
  that added an opening tag to make up for it should remove it.
- **404 page, Search Form on "Hide"** (Customizer, 404 Page): hides only the form in the page's content. Before, every
  theme search form on that page was gone, so the header's search icon opened an empty box. Child themes with their own
  copy of `inc/template-parts/404.php`: the form there shows again, since the template now checks the setting itself;
  take over the new `if` or delete the form from the copy.
- **Premium, Custom Sections made with Elementor, without Elementor Pro**: on pages not built with Elementor they now get
  Elementor's global colors and fonts (before, e.g. a button without its own color had no background), as they already
  do with Elementor Pro. Sites that worked around it should check those sections. Tested with Elementor 4.4.3.
- **Premium, line height of Elementor's headings**: with "Font Settings" switched off for H2-H6 (Customizer, Typography),
  Elementor's headings no longer keep the line height set there before; they get the H1 line height, like the normal
  headings. Only sites with such a leftover value notice.
- **Premium, Global Color Palette in Elementor**: a palette set in the Theme Settings shows up again in Elementor, as
  "Palette Color 1", "Palette Color 2", ... under its Global Colors (English until translated). Elements stay linked to
  the color. It needs a recent Elementor (tested with 4.4.3; 3.35.5 doesn't have it yet): older versions don't show the
  colors, as before. Sites without their own palette see nothing new.
- **Elementor Pro, "After Main Content"** (Theme Builder): these templates now show below the main content; since theme
  2.1 (2019) they showed above it, at the same spot as "Before Main Content". Sites that got used to the top: switch
  the template to "Before Main Content". With Premium, it takes the updated theme and the updated Premium (older
  Premium versions use their own copy of this code). Tested with Elementor and Elementor Pro 4.4.3.
- **Elementor Pro, "Pre Header (Replace)"** (Theme Builder): such a template now really replaces the theme's pre header;
  until now both showed. With Premium, it also takes both updates.
- **Premium, Custom Sections built with Brizy** no longer crash the page ("critical error") with Brizy 2.7 or newer on
  PHP 8: Premium called a Brizy function that Brizy removed in 2.7. Sections people gave up on will show again. On pages
  that are built with Brizy themselves, such a section no longer switches WordPress's automatic paragraphs back on,
  which could add gaps to the page's content. Tested with Brizy 2.8.27 and Brizy Pro 2.8.14.
- **Premium, exporting and importing the Customizer** (Customizer Reset, Customizer Export/Import): a file from a site
  that never saved anything on the Theme Settings page no longer empties the Theme Settings of the site it's imported
  to; they stay as they are. Files exported before this update still contain the empty entry. The unused `wpbf` entry
  is no longer exported. Tested with Customizer Reset 2.0.
- **Header Footer Elementor (now "Ultimate Addons for Elementor")**: its "Before Footer" templates now show, right above
  the footer; until now they never appeared on normal pages. Sites with a published one they gave up on will see it after
  updating. The theme's code for the plugin is only loaded while the plugin is active, so `wpbf_do_hfe_header()`,
  `wpbf_do_hfe_footer()`, `wpbf_remove_header_footer_hfe()` and `wpbf_header_footer_elementor()` don't exist without it.
  The check for Premium versions from before July 2019, which had this code themselves, is gone. Tested with 2.9.9.
- **Divi Builder: a header or footer made alone in Divi's Theme Builder** no longer makes the theme's other one
  disappear (Divi always replaces both). A Divi header now comes with the theme's footer, a Divi footer with the
  theme's header, including the Custom Sections and code hooked before and after them. Sites that have only one of them
  in Divi will see the theme's other one after updating; to have none, switch that area off in Divi's Theme Builder, or
  use the theme's page options. Tested with Divi Builder 4.27.9, not with Divi 5.
- **Premium, Custom Sections made with Divi**: the stylesheet `frontend-builder-plugin-style.min.css`, which current
  Divi versions no longer contain (a 404 on each page), isn't loaded anymore. Same look with 4.27.9; very old Divi
  versions that still have that file now rely on Divi loading it.
- **Theme CSS written start/end** (`margin-inline-start`, `inset-inline-end`, `float: inline-start`, `text-align:
  start`, ...) instead of left/right, theme and Premium; `rtl-min.css` only keeps the select arrow and the sub menu
  arrows. Custom CSS with left/right still wins where its selector is as strong (checked). Floats are written
  `float: left; float: inline-start;` (the first for browsers without start/end floats, Chrome/Edge before 118: they get
  the left-to-right float, as in 2.14). Customizer CSS (developers): `{option|dir}` in a `wpbf_css()` value writes
  left / right as start / end.
- **Grid gaps as a CSS variable**: each gap class sets `--wpbf-grid-gap` (`wpbf-grid` 35px, `-xlarge` 45px,
  `-large` 35px, `-medium` 25px, `-small` 15px, `-collapse` 0); the grid and its columns use it, written
  start/end (`margin-inline-start` / `padding-inline-start`, the divider `margin-inline` / `padding-inline`). Custom
  CSS that sets the old `margin-left` / `padding-left` on grids still wins as before (same selectors, checked);
  `.my-grid { --wpbf-grid-gap: 20px; }` is the simpler way now. A gap class only works together with `wpbf-grid`
  (as the theme and Premium always use it): on its own it sets the variable, no margin or padding.
- **Spacing and type sizes as CSS variables** (theme and Premium): `--wpbf-margin-tiny` … `-xlarge` and
  `--wpbf-padding-tiny` … `-xlarge` (5, 10, 20, 40, 80, 120px), `--wpbf-grid-gap-default` / `-small` / `-medium` /
  `-large` / `-xlarge`, `--wpbf-font-size` / `-small` / `-tiny` / `-large` / `-h1` … `-h6`, `--wpbf-line-height` /
  `-heading`, set on `:root` (list: `README.md`). The theme's CSS uses them where it used the same sizes before.
  Nothing looks different (checked: every built rule resolves to the same values, and every Test Index page measured
  before/after). Same selectors, so Customizer settings and custom CSS win as before. New: a site's or child theme's
  CSS can change these variables (on `:root` or on a section) and the theme's sizes follow; the names are kept from
  now on. Premium uses them with the old values as a fallback, so it looks the same on older themes. The SCSS
  variables (`$margin`, `$small-fontsize` …) stay as they were, for child themes that compile against them;
  Premium's unused copy of them is gone (only its own build used it).
- **Old browser prefixes removed** (theme and Premium): prefixed copies of standard properties (`-webkit-transform`,
  `-o-transition`, `-moz-box-shadow`, `@-webkit-keyframes` …) and the Internet Explorer-only rules (placeholder
  colors, the select arrow's `::-ms-expand`). Every supported browser used the plain property already: nothing looks
  different (checked: the built CSS has the same rules and values without them). Child themes that compile against
  the theme's SCSS: the mixins (`@include transition()`, `flex()` …) keep their names and print only the plain
  property.

### Removed (could matter to child themes, custom code or other plugins)

- `wpbf_remove_404_search_form()`: the 404 template checks the setting itself.
- **The LifterLMS integration, theme and Premium** (the user's decision, December 18, 2026). LifterLMS keeps working,
  but nothing adapts it anymore. Sites using it will see:
  - LifterLMS's own look and colors (orange and blue buttons, pink progress bars) instead of the site's Accent Color.
    LifterLMS itself has no color settings; its free add-on LifterLMS Labs offers "Simple Branding".
  - Course and membership catalogs without the theme's page layout: full width, with a small sideways scroll.
  - The theme's sidebar setting now applies to courses (also for logged-out visitors) and memberships, which had none;
    LifterLMS's own course and lesson sidebars no longer take the theme sidebar's place.
  - Previous/Next post links on lessons and memberships, and the page title on the student dashboard.
  - Better: the student dashboard's menu is no longer squeezed on desktop.
  - Gone: style handle `wpbf-lifterlms`, `css/min/lifterlms-min.css`, `assets/lifterlms/`, everything in
    `inc/integration/lifterlms/` with its `wpbf_lifterlms_*` functions, `wpbf_is_lifterlms_archive()`,
    `wpbf_is_lifterlms_single()` and the deprecated color helpers. Custom code calling these must check
    `function_exists()` first.
  - Premium: Custom Sections no longer offer the LifterLMS positions. Sections already placed there keep showing, but
    the position is missing from the list when editing one: saving it then moves it to the first position in the list
    (`wpbf_body_open`). LifterLMS's post types (courses, lessons, quizzes ...) now appear in Premium's Blog Layouts and
    Template Settings lists like any other. Gone: `inc/integration/lifterlms.php` with its `wpbf_lifterlms_*` functions.
- **Premium's GenerateBlocks integration** (the user's decision, December 18, 2026). It added the styles of all Custom
  Sections to every page, also where they don't show. Since version 1.6 GenerateBlocks prints a block's styles itself
  wherever the block appears, so Custom Sections look the same without it (2.5.2: screenshots identical; 1.6, 1.9.1
  and 2.0: styles present). On GenerateBlocks older than 1.6, Custom Sections may lose their styles: update
  GenerateBlocks. Gone: `inc/integration/generateblocks.php` with `wpbf_generateblocks_integration()`.
- **Premium's copy of the Beaver Themer code**: the theme has the same code since 2.1 (2019) and now always uses its
  own. Nothing looks different (78 screenshots compared; Beaver Builder 2.4.2.5, Themer 1.3.3.1). Only a site with this
  Premium and a theme older than 2.1 gets the theme's header and footer instead of its Themer ones: update the theme.
  Gone from Premium: `inc/integration/beaver-themer.php` with `wpbf_bb_header_footer_support()`,
  `wpbf_header_footer_render()`, `wpbf_register_part_hooks()`, `wpbf_remove_beaver_themer_header()`,
  `wpbf_remove_beaver_themer_footer()` and the switched-off `wpbf_fl_builder_post_types()`. The theme's are
  `wpbf_beaver_themer_support()`, `wpbf_bt_do_header_footer()`, `wpbf_bt_register_parts()`, `wpbf_bt_remove_header()`
  and `wpbf_bt_remove_footer()`.
- **Premium's copy of the Elementor Pro code**: the theme has the same code since 2.1 (2019) and now always uses its own.
  Apart from the two fixes under "Works differently", nothing looks different (48 screenshots compared). Only a site
  with this Premium and a theme older than 2.1 loses its Elementor Pro headers, footers and other theme positions:
  update the theme. Gone from Premium: `inc/integration/elementor-pro.php` with `wpbf_register_elementor_locations()`,
  and `wpbf_elementor_pro_integration()`. The theme's are `wpbf_elementor_locations()` and
  `wpbf_do_elementor_pro_integration()`.
- Premium: `wpbf_elementor_cpt_support()` (Elementor for Custom Sections), switched off since February 2020. To build
  Custom Sections with Elementor, tick them in Elementor's own settings, as before.
- Theme: `wpbf_page_builder_compatibility()`, never used since it was added in 2019.
- Grid leftovers that did nothing in the flexbox grid: `float: left` on grid columns (`float: right` in
  right-to-left) and the clearfix (`.wpbf-grid:before` / `:after`). Only custom CSS that turns a grid back into a
  block (`display: block`) would notice: its columns no longer float side by side.
- The admin's right-to-left stylesheet (handle `wpbf-admin-rtl`, `css/min/admin-rtl-min.css`): it only styled a
  Customizer slider control that no longer exists. Code that dequeues it does nothing now. Premium's empty
  `css/wpbf-premium-rtl.css` and `css/wpbf-premium-admin-rtl.css` (never loaded) are gone too.

## Released

(Moved here at each release, with the version.)

### Theme 2.14.1 (hotfix: 2.14 plus only this fix; built December 8, 2026, branch `hotfix/2.14-sidebar`)

#### Works differently

- **Sidebars on posts on "Inherit Global Settings" are back to how they were up to 2.12.3** (GitHub issue #62): posts
  and other singles (custom post types) follow **Blog → Blog / Archive Layout → Sidebar** again, and only fall back to
  the global **Sidebar → Position (Global)** when that's on "Inherit Global Settings" too. 2.13 had them follow the
  global position, which silently added a sidebar to posts on sites with the archive set to "No Sidebar". Pages with the
  old "Sidebar" page template on "Inherit Global Settings" are back to no sidebar, as up to 2.12.3. Sites that set
  things up since 2.13 expecting the global position on posts: set **Blog → Post Layout → Sidebar** (or the post's own
  sidebar setting).

### Theme 2.14 and Premium 2.12 (December 2, 2026)

#### Requirements

- **PHP 7.4 or newer** for the theme and Premium (the theme said 5.6, Premium said nothing). WordPress 6.6 or newer for
  both (Premium now says so in its header). Sites on older PHP won't get the update offered by WordPress.
  Premium's updates come from the store, so for Premium this depends on the PHP version set for the download there.

#### Looks different

- **New default colors** (theme and Premium): accent blue `#2563eb` (was `#3ba9d2`), hover `#3b82f6` (was `#79c4e0`),
  brand colors `#1e293b` / `#475569` (were `#3e4349` / `#6d7680`), base grays `#e2e8f0` / `#f1f5f9` (were `#dedee5` /
  `#f5f5f7`), status colors green `#15803d` (was `#4fe190`), red `#c62828` (was tomato `#ff6347`), yellow `#a16207` (was
  `#e8bb1a`), info blue = the accent (was `#308ae0`), EDD orange `#c2410c` (was `#ed9c28`, hover `#e59016`; the hover is
  now the same orange, a bit see-through). Affects every site that never set these colors (most sites): links,
  buttons, borders, light backgrounds, notices. Three lines that had their own fixed gray `#d9d9e0` now use the border
  color too: the product page's summary separator, the top line of the Modern tabs, and the grid divider on
  right-to-left sites.
  - Keep the old look: links and the theme's own primary buttons with the Customizer's Accent Color (Typography →
    Text); shop buttons with Theme Buttons (Primary); the accent everywhere else (notices, borders, shop details) and
    the base and brand colors only with Premium's Theme Colors; the status and EDD orange colors have no setting
    (custom CSS only).
  - Sites that saved a color exactly at the old default (e.g. by picking it in the Customizer) keep that old value
    while everything else gets the new colors: links and the theme's own primary buttons can stay the old blue while
    borders, notices and other accents turn the new blue (shop buttons too, unless Theme Buttons (Primary) colors are
    set). Check the color settings on such sites.
  - With Premium's global color palette changed, a color saved exactly at the old default (e.g. a footer background
    `#f5f5f7`) now prints that old value instead of following the palette. The reverse too: a color saved as the new
    default now follows the palette.
- **WooCommerce redone**: WooCommerce's own styles load again with a small theme layer on top (the theme's old copies
  of Woo's styles are gone). The layer keeps 2.13's look where 2.13 styled something (page numbers, breadcrumbs, tabs,
  product meta, reviews, tables, cart totals, checkout headings and labels, login/register/coupon boxes, order
  received, widgets, price filter); the rest is WooCommerce's own look, so shops still look a little different
  (spacing, small details). Required checkout fields show the red asterisk again, and WooCommerce's "(optional)" on the
  others. The checkout's "Additional information" heading is now as small as "Billing details". Changed on purpose:
  notices, quantity box (44px high). The login form (My Account, checkout) uses WooCommerce's own layout inside the box:
  "Log in" beside "Remember me" (2.13: "Remember me" above the button), and a show-password eye in the password field.
  The shop's "Out of stock" label sits at the bottom of the picture (2.13: top left, half under the sale badge). The
  Cart and Checkout blocks now get the theme's look and follow the Customizer's Theme Buttons (primary) and WooCommerce
  notice colors, and on pages without sidebar they're as wide as the content (they reached 75px past it on each side);
  other Woo blocks (product grids, mini cart
  block) keep WooCommerce's own look. Customizer Woo settings still apply. All Woo buttons, including the review form's
  Submit and disabled ones like "Update cart", follow the Theme Buttons (primary) settings, and show a dotted keyboard
  focus ring (2.13: none). Like 2.13's copies,
  WooCommerce's styles load on every page (WooCommerce's default, so product blocks and shortcodes work anywhere); they
  are about 9 KB (compressed) bigger than 2.13's trimmed copies. Premium's performance setting "Remove WooCommerce
  scripts & styles from non-shop pages" now removes WooCommerce's own stylesheets there too.
- **WooCommerce shop excerpt** (only shops that show it, Customizer "Shop" content): 10px above and below it, none
  at the end of the card. Below the button it looks as in 2.13; at the end of the card it no longer adds 20px, so a
  card with an excerpt sits as close to the next product as one without (mostly noticed on phones). Placed in the
  middle of the card, it has 10px to the part below (was 20px).
- **WooCommerce variable products**: the option labels ("Color", "Size") sit on white instead of a light grey box.
  Selects, label position and row height are as in 2.13.
- **WooCommerce "Add to cart" on product pages and Quick View**: 10px from the quantity box (WooCommerce: 4px; 2.13
  looked like about 13px because its +/- box was nudged sideways).
- **WooCommerce sale badge**: still green, a darker green (`#15803d`, was `#4fe190`) so its white text is readable,
  and the text is bold. Only the sale badge's own color settings change it (no accent color reaches it, as before). A
  sale badge color saved in the Customizer still applies; the Customizer's default for it is that green too.
- **Contact Form 7**: error and "sent" messages use the new red and green.
- **EDD**: the Downloads archive shows each download's price and Purchase button instead of author, date and Read more;
  an empty checkout gets a "Browse Downloads" button; EDD blocks (checkout, login, register) get the theme's fields and
  square buttons (no lift on hover), the theme's gray for borders, and the discount field loses its gray box; adding to
  cart shows the theme's spinner. Secondary buttons ("Enter a discount code", "Generate Password") follow the
  Customizer's Theme Buttons settings (colors, border, corner radius). Purchase and other EDD buttons and the price
  options show the keyboard focus ring. WordPress' Caps Lock warning on EDD's password fields only shows when Caps Lock
  is on (it showed all the time).
- **Spinners**: adding to cart (Woo, EDD) and Premium's infinite scroll show the theme's spinner (infinite scroll had
  an animated GIF).
- **LifterLMS**: notices outside the page content get their light accent background again (it printed invalid CSS);
  inside posts and pages they stay white, as before.
- **Premium**: Hamburger Icon Size `16px` and the sticky Logo Area Background `#f5f5f7` now apply when set to exactly
  those values (they were skipped).
- **Premium widget footer, Headline Color**: now also colors headings in block widgets (Heading blocks, which have no
  widget title), not only classic widget titles. A heading with its own color from the editor keeps it. Only sites
  with a Headline Color set see a change.
- **Premium social icons**: in the "Brand" style Dribbble is pink again and Tumblr gets its dark blue (Dribbble showed
  Tumblr's color, Tumblr the accent). In the "Filled" style the Email icon gets the accent color as its background,
  lighter on hover (it was white on light grey, nearly invisible). Every shape now fades on hover like "Boxed" did
  (0.2s): the "Rounded" shape with the "Filled" style switched its background instantly.
- **Premium Related Posts** (single posts; its own Layout setting on "Grid", the default; the blog layouts aren't
  touched): 20px of space between rows that wrap (tablet, phone, or more posts than columns), so they no longer
  touch; the space below the block is unchanged. A post without a featured image no longer gets an empty
  image link, and an empty Headline setting no longer prints an empty heading.
- **Premium's Filter button** (shop, Off Canvas Sidebar): looks like the other shop buttons (bold, 44px high, lighter on
  hover) and follows the Theme Buttons settings (colors, hover colors, corner radius, border). The button's own Font
  and Background Color still win, also on hover (no hover change, as before). It has WooCommerce's `button` class now.
- **Premium EDD mini cart**: each item gets a remove link (×) and shows its price option ("Plugin — 5 sites"), a
  Subtotal row is added, the heading says "Products", and it has the same lines as the WooCommerce mini cart (under
  the heading and above the Subtotal, which were missing). "Subtotal" is a new text: translated sites show it in English
  until Premium's translations have it.

#### Works differently

- **Premium Related Posts**: with no categories typed in, shows posts from the same categories as the post (it showed
  the latest posts). Sites that want the old behavior: type the categories in, or use the `related_posts_query_args`
  filter.
  Side effects: a post whose categories have no other posts shows no Related Posts; with "Post Types" listing types
  without categories (pages, products), those are left out.
- **Premium widths typed without a unit** (Navigation Width on the stacked advanced logo row, Transparent Header Width,
  Sticky Navigation Width, Footer Width) now apply as px. A site that typed `1400` saw no effect before; it now gets
  1400px.
- **Premium post layouts**: the sidebar picked on a single post wins over its post type's Sidebar setting.
- **Customizer CSS always last** (theme and Premium): it gets a place of its own after every theme and Premium
  stylesheet, in every setup. Before, it sat after one of them (which one depended on Premium and WooCommerce), so in
  some setups a later stylesheet beat a saved setting (e.g. EDD without Premium: the Theme Buttons colors didn't reach
  the Purchase buttons; LifterLMS and Premium's EDD styles likewise). In the page source the style tag is now
  `wpbf-customizer-inline-css` (was `wpbf-style-inline-css`, `wpbf-premium-inline-css`, `wpbf-woocommerce-inline-css`
  or `wpbf-premium-woocommerce-inline-css`): caching or custom code that looks for the old name needs updating. The
  `wpbf_add_inline_style` filter still works for another stylesheet; naming one of the theme's or Premium's own now
  gives the new place.
- **Premium + custom breakpoints**: WooCommerce's own small-screen layout follows Premium's medium breakpoint (Premium's
  copy of Woo's old small-screen styles is gone).
- **Premium needs theme 2.14**: with an older theme (from 2.12.2) Premium keeps working but shows its "please update
  the theme" warning; on themes 2.12.1 to 2.13 the shop's small-screen layout uses 768px instead of a custom breakpoint
  until the theme is updated. Release the theme first. Premium no longer carries its own copy of the theme's color
  variables, so updating Premium alone doesn't change a site's colors.
- **Theme 2.14 with Premium 2.11 or older** (theme updated first): nothing breaks, but until Premium is updated the site
  keeps the old default colors (old Premium prints its own copy with the old defaults; the new ones show once Premium is
  updated), and on out-of-stock products old Premium's Quick View bar shows on hover over the "Out of stock" label.
- **Cart menu item** (theme and Premium): WooCommerce's stored copy of the cart menu item gets a new name when its
  settings change, so visitors see the new look right away (their stored copy is replaced once).
- **Cart menu item tooltip** (WooCommerce, EDD): no "Shopping Cart" tooltip on hover. The `wpbf_woo_menu_item_title`
  and `wpbf_edd_menu_item_title` filters now set the link's name for screen readers, before the count (an empty value
  leaves only the count). The count reads "1 item in cart" / "2 items in cart": new texts, English until translated.
- **Mobile menu, screen readers** (no visible change): the hamburger points to the mobile menu it opens (it pointed to
  the desktop menu), and each sub menu arrow is named after its menu item ("Shop sub menu" instead of "Menu Toggle",
  also in the off-canvas desktop menus): a new text, English until translated.
- **Texts changed with filters** now pass through `wp_kses_post()`: SVG icons, form fields and scripts in them are
  removed (plain text, links, `<span>`, `<i>`, `<strong>` still work). Filters: `wpbf_mobile_menu_text`,
  `wpbf_article_meta_separator`, `wpbf_404_headline`, `wpbf_404_text`, `wpbf_no_post_headline`,
  `wpbf_no_post_content`, `wpbf_categories_title`, and the blog and search page titles.
- **EDD Downloads archive**: shows price and Purchase button whatever the archive layout says (meta and Read more are
  left out). Keep the archive's own layout: `remove_filter( 'wpbf_blog_layout', 'wpbf_edd_archive_layout' );`.
- **WooCommerce product page, adding to cart by Ajax fails**: each error shows once (they showed twice), and plain
  notices from Woo or other plugins now show too, in WooCommerce's info style.
- **External/affiliate products with the product page's Ajax add to cart on**: the "Buy on …" button goes to the other
  shop again (it did nothing, with a script error). The Ajax script now only takes over forms that add to this shop's
  cart (with WooCommerce's `add-to-cart` field).
- **Premium Quick View and Filter**: the Quick View link is a real link to the product (Ctrl/middle-click opens the
  product page) and can be reached by keyboard; when adding to cart fails, the popup stays open and shows the message.
  The closed Filter sidebar can't be reached by keyboard or screen readers; focus moves into it and back.
- **Premium Quick View** is no longer shown on products that are out of stock (nothing to add to the cart, and the
  theme's "Out of stock" label sits where the Quick View bar would show).
- **WooCommerce sale badge on right-to-left sites**: top right (mirrored), as WooCommerce's own right-to-left styles
  have it; the theme kept it top left. The Customizer's sale badge alignment mirrors too ("Right" = top left there).
- **Premium WooCommerce mini cart**: removing an item fades only that row and updates the cart right away (the whole
  dropdown faded and waited before).

#### Removed (could matter to child themes, custom code or other plugins)

- Style handles `wpbf-woocommerce-layout` and `wpbf-woocommerce-smallscreen` and their files
  (`css/min/woocommerce-layout-min.css`, `css/min/woocommerce-smallscreen-min.css`). Code that dequeues them does
  nothing now; code that loads them gets a missing file.
- Files: the theme's copies of WooCommerce's fonts (`fonts/WooCommerce.*`, `fonts/star.*`), the icon font copy in
  `css/min/` (it loads from `fonts/`), 29 images (`img/icons/credit-cards/*`, `img/icons/edit.png`,
  `img/icons/loader.svg`, `img/edd/loading.gif`, the `.gif` card icons and amazon/paypal/iphone icons in
  `img/edd/icons/`), Premium's `assets/img/loader.gif`. A child theme's CSS pointing at one of these shows nothing there.
- Functions: `wpbf_do_lifterlms_customizer_settings()` (theme, it did nothing), `wpbf_woo_change_inline_style_location()`
  (theme, a `wpbf_add_inline_style` filter callback) and Premium's `wpbf_premium_woo_responsive_customizer_css()`. Calling them directly is a fatal error; `remove_action()` on them is
  harmless.
- Premium's infinite scroll script data: `image_loader` (the GIF's address) is now `loader` and `loading_text`. Only
  custom JavaScript reading it notices.
- (Kept, no issue: the LifterLMS color helpers `wpbf_lifterlms_hex_to_rgb()`, `wpbf_lifterlms_adjust_hex()` and
  `wpbf_lifterlms_get_luminance()` were deleted with the unused LifterLMS color settings, then restored as deprecated
  functions, since custom code might call them. The deleted files `lifterlms-customizer-settings.php` and
  `lifterlms-styles-backup.php` were never loaded.)

### Theme 2.13.1 (November 30, 2026; hotfix from 2.13, not tagged)

- **Theme Buttons back to how they worked before 2.13**: the Theme Buttons background and hover colors reach primary
  buttons again ("Read more" set to Button (Primary)), as a pair with the Theme Buttons text color, until the primary
  button colors are set. 2.13 kept only the background off them, which gave dark text on the accent color when the
  Theme Buttons text is dark, and made those rules strong enough to beat a site's or child theme's own button CSS
  (e.g. a button the site colors green turned the Theme Buttons hover color on hover). Sites on 2.13 that set Theme
  Buttons colors but not the primary ones see their primary buttons take the Theme Buttons colors again; to keep the
  accent color there, set the primary button colors. (Master has the same change for 2.14; Premium's mini cart
  Checkout button follows it there, as in Premium 2.11.)
