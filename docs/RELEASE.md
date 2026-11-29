# Release checklist: theme and Premium Add-On

The same steps every time, for Page Builder Framework (theme) and the Premium Add-On. General rules (version numbers,
zips, tags, pushing) are in the plugin playbook, `D:\MapSteps\Claude\PLUGIN-PLAYBOOK.md`, section "Release". This list
is what they mean for these two.

The user decides the version number, writes or approves the release note, and does every push, tag and upload. The
rules for the work before a release are in `PLAYBOOK.md`.

## 1. Before

- Feature freeze: only fixes from here on.
- `git pull` in both repos; nothing uncommitted.
- Build from source: theme `pnpm build`, Premium `pnpm build`. Nothing may change afterwards (`git status` clean); if
  something changes, a built file was out of date: commit it.
- Code check: `composer lint` in both, no findings.
- Theme checks: `php bin/check-premium-deps.php`, and `bin/check-schema.php` with and without `--premium` (see the
  file for the PHP command).

## 2. Test (quick, on pbfredo.local; how-to in `TESTING.md`)

- `TODO.md` has nothing marked for this release that's still open; `UPGRADE-NOTES.md` ("Not released yet") is complete.
- Front end: home, a post, a page, shop, product, cart and checkout (block and classic), My Account, the EDD pages.
  No PHP warnings (debug log on), no console errors, no missing files.
- Customizer: open it (the user logs in), change a few settings in one session, check the preview and the page. On the
  test site: preview only, set back, nothing published (`TESTING.md`).
- Phone, tablet and desktop width (desktop above 1024px): menu, shop, cart.
- The free theme without Premium; Premium on theme 2.12.2 (the oldest that runs its normal code) and on the last
  released theme; Premium's "Remove WooCommerce scripts & styles" option (`TESTING.md` has the recipes).
- PHP: the oldest PHP Local offers (the minimum is 7.4).
- What Local can't show (cron, https, a real server): see "What local tests miss" in the plugin playbook.

## 3. Version (numbers are the user's)

- Theme: `style.css` (`Version:`; the code reads it from there, and the Customizer CSS cache key changes with it).
  `readme.txt` names no version. Check `Requires at least`, `Requires PHP`, `Tested up to` in `style.css`; Premium's
  `Requires at least` / `Requires PHP` in `wpbf-premium.php`.
- Theme: `WPBF_PREMIUM_MIN_VERSION` in `functions.php` (the oldest Premium the theme accepts without a warning).
- Premium: `wpbf-premium.php`, both the header `Version:` and `WPBF_PREMIUM_VERSION`; `WPBF_MIN_VERSION` (the theme
  version Premium needs; below it Premium warns).
- A test build for a live site gets its own number (e.g. `2.14-rc1`), never the final one.
- Release note in the user's HTML format: `<h3>Version X - Date</h3><ul><li>New: …</li><li>Fix: …</li></ul>`.
  Major changes only. Everything in `docs/UPGRADE-NOTES.md` ("Not released yet") goes in as heads-up lines (the user
  decides how loud); afterwards move those lines under "Released" with the version.

## 4. Package

- Zips from the committed state (`git archive`), files listed in `.distignore` left out, every dotfile left out,
  forward-slash paths (Python `zipfile`, not PowerShell's `Compress-Archive`).
- Check each zip: one top folder (`page-builder-framework` / `wpbf-premium`), no dev files (`node_modules`, `vendor`,
  `bin`, `docs`, `build-scripts`, `composer.*`, `package.json`, `phpcs.xml`).

## 5. Out (the user)

- Theme first: upload to WordPress.org and wait until it's live (the review can take hours to days), when Premium
  needs the new theme.
- Then Premium: upload to the store (EDD on wp-pagebuilderframework.com).
- Git: "Version X" commit and tag (e.g. `2.14`) only when the user says so; push when the user says so.
- Afterwards: move the released lines in `UPGRADE-NOTES.md` under "Released" with the version, and update `TODO.md`.
