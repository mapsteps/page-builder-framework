# Page Builder Framework

## A modern, fast & minimalistic theme designed for the new WordPress Era.

Website: https://wp-pagebuilderframework.com  
Documentation: https://wp-pagebuilderframework.com/docs/  
Premium Add-On: https://wp-pagebuilderframework.com/premium/  

## Child Theme
Download the Page Builder Framework child theme or create your own  
https://wp-pagebuilderframework.com/child-theme-generator/

## Development

**Start with `docs/PLAYBOOK.md`**: how we work on the theme and the Premium Add-On (all rules in one place). Open
work: `docs/TODO.md`. Checking changes: `docs/TESTING.md`. Releasing: `docs/RELEASE.md`.

Setup (once): `composer install` (code check) and `pnpm install` (build tools; pnpm 10, e.g. `corepack pnpm@10.12.1 install`). Work on the Local site with the theme and the Premium Add-On (`wp-content/plugins/wpbf-premium`) as git clones.

| Task | Command |
| --- | --- |
| Build everything (Customizer, styles, scripts) | `pnpm build` |
| Only the theme's styles and scripts | `pnpm build:assets` |
| Code check (must pass before committing) | `composer lint` (`composer fix` fixes the simple ones) |
| What Premium relies on still exists | `php bin/check-premium-deps.php` |
| Customizer settings agree with the schema | `php bin/check-schema.php` (`--premium` to include Premium; PHP command in the file) |
| Before/after snapshot of the output (runs against pbf.local, not pbfredo) | `python bin/snapshot/snapshot.py take <name>`, then `diff <a> <b>` |
| Before/after measurement of every Test Index page (pbfredo) | `bin/measure/` (see its `README.md`) |

Never edit files in `css/min/`, `js/min/` or `Customizer/dist/`: they're built. Change the source and build.

Where things are:

- `functions.php`, `inc/`: setup, template parts (`inc/template-parts/`), helpers, Theme Settings page (`inc/settings/`).
- `Customizer/`: the Customizer (settings schema in `Customizer/Schema/`, controls in `Customizer/Controls/`); its CSS output in `inc/customizer/styles/`.
- `inc/integration/`: WooCommerce, EDD, LifterLMS, page builders, block editor.
- `assets/`: sources (SCSS, JS); built into `css/min/` and `js/min/` by `pnpm build:assets` (`build-scripts/build-assets.mjs` lists them).
- `bin/`: dev checks (never shipped). `docs/`: playbook, to-do list, testing and release how-tos, upgrade notes, and
  records of past work (plans, audits).
- `PREMIUM-DEPENDENCIES.md`: what the Premium Add-On relies on in the theme.

## CSS variables

Set on `:root` in `assets/scss/main/_framework.scss` (values from `assets/scss/config/_config.scss`). Use these in
the theme's CSS, child themes and custom CSS instead of typing sizes; the names are kept stable.

| Variables | Values |
| --- | --- |
| Colors: `--base-color`, `--base-color-alt`, `--brand-color`, `--brand-color-alt`, `--accent-color`, `--accent-color-alt` | `#e2e8f0`, `#f1f5f9`, `#1e293b`, `#475569`, `#2563eb`, `#3b82f6` |
| Margins: `--wpbf-margin-tiny`, `-small`, `--wpbf-margin`, `-medium`, `-large`, `-xlarge` (as the `wpbf-margin-*` classes) | 5, 10, 20, 40, 80, 120px |
| Paddings: `--wpbf-padding-tiny`, `-small`, `--wpbf-padding`, `-medium`, `-large`, `-xlarge` (as the `wpbf-padding-*` classes) | 5, 10, 20, 40, 80, 120px |
| Grid gaps: `--wpbf-grid-gap-default`, `-small`, `-medium`, `-large`, `-xlarge` (as the `wpbf-grid-*` classes; each grid sets `--wpbf-grid-gap` from them) | 35, 15, 25, 35, 45px |
| Font sizes: `--wpbf-font-size`, `-small`, `-tiny`, `-large` | 16, 14, 12, 20px |
| Heading sizes: `--wpbf-font-size-h1` … `-h6` | 32, 28, 24, 20, 18, 16px |
| Line heights: `--wpbf-line-height`, `--wpbf-line-height-heading` | 1.7, 1.2 |

Customizer settings (fonts, sizes, paddings) print their own rules on top and win; they don't change these variables.

## License
Page Builder Framework WordPress Theme, Copyright 2020 wp-pagebuilderframework.com  
Page Builder Framework is licensed under the GNU General Public License 3 or later  
More details: https://www.gnu.org/licenses/gpl-3.0.html
