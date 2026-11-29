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

Never edit files in `css/min/`, `js/min/` or `Customizer/dist/`: they're built. Change the source and build.

Where things are:

- `functions.php`, `inc/`: setup, template parts (`inc/template-parts/`), helpers, Theme Settings page (`inc/settings/`).
- `Customizer/`: the Customizer (settings schema in `Customizer/Schema/`, controls in `Customizer/Controls/`); its CSS output in `inc/customizer/styles/`.
- `inc/integration/`: WooCommerce, EDD, LifterLMS, page builders, block editor.
- `assets/`: sources (SCSS, JS); built into `css/min/` and `js/min/` by `pnpm build:assets` (`build-scripts/build-assets.mjs` lists them).
- `bin/`: dev checks (never shipped). `docs/`: playbook, to-do list, testing and release how-tos, upgrade notes, and
  records of past work (plans, audits).
- `PREMIUM-DEPENDENCIES.md`: what the Premium Add-On relies on in the theme.

## License
Page Builder Framework WordPress Theme, Copyright 2020 wp-pagebuilderframework.com  
Page Builder Framework is licensed under the GNU General Public License 3 or later  
More details: https://www.gnu.org/licenses/gpl-3.0.html
