# Release checklist: theme and Premium Add-On

The same steps every time, for Page Builder Framework (theme) and the Premium Add-On. General rules (version numbers,
zips, tags, pushing) are in the plugin playbook, `D:\MapSteps\Claude\PLUGIN-PLAYBOOK.md`, section "Release". This list
is what they mean for these two.

The user decides the version number, writes or approves the release note, and does every push, tag and upload.

## 1. Before

- Feature freeze: only fixes from here on.
- `git pull` in both repos; nothing uncommitted.
- Build from source: theme `pnpm build`, Premium `pnpm build`. Nothing may change afterwards (`git status` clean); if
  something changes, a built file was out of date: commit it.
- Code check: `composer lint` in both, no findings.
- Theme checks: `php bin/check-premium-deps.php`, and `bin/check-schema.php` with and without `--premium` (see the
  file for the PHP command).

## 2. Test (quick, on the Local working site)

- Front end: home, a post, a page, shop, product, cart and checkout (block and classic), My Account, the EDD pages.
  No PHP warnings (debug log on), no console errors, no missing files.
- Customizer: open it, change a few settings in one session (not one per reload), publish, check the page.
- Phone and tablet width: menu, shop, cart.
- A site without Premium, and Premium with the oldest theme it supports.
- PHP: the oldest PHP Local offers (the minimum is 7.4).
- What Local can't show (cron, https, a real server): see "What local tests miss" in the playbook.

## 3. Version

- Theme: `style.css` (`Version:`), `readme.txt` if it names the version.
- Premium: `wpbf-premium.php`, both the header `Version:` and `WPBF_PREMIUM_VERSION`.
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
- Afterwards: update the roadmap and the handoff notes.
