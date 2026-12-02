# Playbook: working on the theme and the Premium Add-On

How we work on Page Builder Framework (theme) and its Premium Add-On, so mistakes don't come back. Read this first in
every session. **All rules are here, in one place**; the other files are how-tos and lists. Written November 29, 2026,
after a long review of rushed changes (what went wrong is at the end).

## Which file for what

| File | What it's for |
| --- | --- |
| `docs/PLAYBOOK.md` (this) | All rules: how we work, decide, change, style, check and commit |
| `docs/TESTING.md` | How-to: checking things on the test site (pbfredo.local) |
| `docs/TODO.md` | **The one to-do list** (everything open, plus what's decided for good) |
| `docs/UPGRADE-NOTES.md` | Every change existing sites notice ("Not released yet"), the source of the release note |
| `docs/RELEASE.md` | How-to: release steps (theme first, then Premium) |
| `docs/archive/` (theme and Premium) | Records of past work (plans, audits, reviews); their open items live in `TODO.md` |
| `README.md` (theme and Premium) | Setup, commands, where things are in the code |
| `PREMIUM-DEPENDENCIES.md` | What Premium relies on in the theme |

## 1. Working with the user

- Short answers, plain words, one question at a time. Describe what visitors and site owners notice, not code.
- **Every change:** short plan → the user's yes → change → check (see `TESTING.md`) → show what changed (screenshots,
  the printed CSS if asked) → commit after the user's yes → push only when the user says "push".
- "Suggest / what do you think / analyze" means suggestions only: change nothing. "I like X" isn't a go-ahead.
- The user decides: version numbers, design choices (colors, sizes, wording), release notes, what's in a release.
- Small, invisible things (docs, notes) can be committed right away; say so. Pushing is always the user's call.
- Show honestly what was checked and what wasn't ("not seen: the Customizer preview").

## 2. How we decide

Ask these in order before changing anything:

1. **How was it in the last release?** Check the last release tag (e.g. `git show 2.13:path`; 2.13.1 has no tag: it's 2.13 with master's Theme Buttons
   rules, see `UPGRADE-NOTES.md`). Same as before means it's not a
   regression: a change has to earn its place and is a decision for the user, not a fix.
2. **Is it really broken, or a combination of settings?** The rule everywhere: a part inherits the look it sits in,
   and its own settings change it from there (the sticky header inherits the transparent header, the current page
   number inherits the pagination font color). A combination a setting already covers is site setup, not a bug.
3. **Does a setting already cover it?** (e.g. "Logo Container Width (Mobile)" for a crowded phone header.)
4. **Who notices the change?** Sites that never set anything, sites with saved values, sites without Premium,
   right-to-left sites, translated sites. Name them in the plan.
5. **Is it worth the complexity?** Prefer leaving a carefully built part alone over a fix that adds a special case.
6. **Has the whole area been looked at lately?** For an area nobody has checked in a long time (right-to-left, a
   plugin integration, a page type), a to-do line is only a hint: do the full pass first (every page, width and
   state, `TESTING.md`), show the whole list, and only then plan fixes. Don't fix the three known items and leave the
   rest unseen.

Decided for good (don't bring back):

- Premium switched off while its settings are saved (a Premium menu layout, the blog grid): not handled. "A site
  without Premium" means the free theme as such.
- The theme's Accent Color (Typography → Text) is for text: links and the theme's own primary buttons. Shop accents
  follow Premium's global Theme Colors; shop buttons follow the free Theme Buttons settings.
- Primary buttons (`.wpbf-button-primary`, also `.wpbf-button`) inherit the Theme Buttons colors, background and text
  as a pair, until their own primary colors are set (as it worked for years). 2.13 kept them off primary buttons; that
  split the pair (dark text on the accent) and made the rules too strong, so it was undone. Don't exclude them again.

## 3. Making a change

- **Read the file's header comment and its neighbors first.** Some files say how they may be changed (frozen copies,
  built files, "keep in sync with …").
- **Root cause, not a fix on top of a fix.** Find why it happens; change it there. Remove before adding: old rules,
  dead code, duplicates (e.g. the duplicated Dribbble rule that hid Tumblr's).
- **Extend what's there.** Same file, section, rule order, variables and patterns as the neighbors. Reuse existing
  classes and rules instead of copying values (the Filter button got WooCommerce's `button` class instead of copied
  button styles).
- **Theme or Premium?** A Premium feature's look and code live in Premium; the theme doesn't make up for Premium.
- **Premium also runs on older themes.** From theme 2.12.2 its normal code runs (below its `WPBF_MIN_VERSION` with a
  "please update the theme" warning). Before 2.12.2 it falls back to `inc/customizer/legacy/styles.php`: Premium
  2.10.5's CSS, **frozen, never changed** (new CSS goes into `inc/customizer/styles/`). The only exception: a Premium
  markup change that would make old-theme sites look different (then adjust just enough to keep their look, with a
  comment). Release the theme first. Check a change on the oldest supported theme (`TESTING.md`).
- **Existing sites first:** anything they'd notice after updating (look, default, behavior, removed or renamed
  setting/hook/function/file/handle, new text) is said to the user the moment it's made ("heads-up: …") and written
  into `UPGRADE-NOTES.md`, each claim checked, never guessed.
- **New texts** for visitors or screen readers are English until translated: say so in the upgrade note.
- **Never edit built files** (`css/min/`, `js/min/`, `Customizer/dist/`, Premium's `css/` and `js/`): change the
  source, build (`pnpm build:assets` theme, `pnpm build` Premium), and commit both.
- **PHP:** `composer lint` must pass (theme and Premium). Theme changes Premium relies on:
  `php bin/check-premium-deps.php`. Customizer settings: `php bin/check-schema.php` (with `--premium` too).

## 4. The Customizer (where most mistakes hide)

- **Defaults live in the schema** (`Customizer/Schema/*.php`, Premium `inc/customizer/schema/*.php`): the value
  visitors see when nothing is saved. The Customizer CSS only prints a rule when the value differs from that default.
- **So the stylesheet and the schema default must say the same.** When a default look changes, change both. (Miss:
  the sale badge went back to green in the stylesheet while its Customizer default stayed blue, so the picker showed
  blue and a badge set to exactly that blue stayed green.)
- **The Customizer CSS loads last** (its own `wpbf-customizer` place after every theme and Premium stylesheet), so saved
  settings win. A new stylesheet rule must not be more specific than the Customizer rule for the same thing, or it
  beats saved settings. Check with test values.
- **Reach:** anything newly styled that has siblings styled by a setting (Theme Buttons, colors, fields) must follow
  that setting too (section 5, rule 3).
- After changing Customizer CSS code, delete the stored CSS so the change shows (`TESTING.md`).
- Never change the user's saved settings to test. Test values per request (`TESTING.md`); in the Customizer itself,
  change values in the preview only, never publish, set them back and check no draft was stored.

## 5. Stylesheets (changes to the default look)

For every change to the theme's or Premium's stylesheets (SCSS in `assets/`, Customizer CSS in
`inc/customizer/styles/`) that existing sites would see. These reach every site that updates. (Agreed November 29,
2026, after a round of rushed CSS fixes; formerly `STYLING-RULES.md`.)

1. **Ask first.** Fix without asking only what's clearly missing or broken: the browser's default look, invisible,
   touching, cut off. Anything else, even "obvious" spacing, is asked first, one question at a time.
2. **Extend, don't redo.** Keep how the existing CSS is laid out (rule order, selector lists, file and section). Use
   the theme's CSS variables (`--wpbf-margin-*`, `--wpbf-padding-*`, `--wpbf-font-size-*`, colors; list in
   `README.md`), not the SCSS ones and not typed-in sizes. Premium writes them with the old value as a fallback
   (`var(--wpbf-padding, 20px)`, for older themes). A size the set doesn't have is the user's call.
3. **Customizer reach.** For anything newly styled: if a Customizer setting styles its siblings (Theme Buttons, fields,
   colors), it must follow that setting too. Test with temporary values (`TESTING.md`), never by changing the user's
   settings.
4. **Defaults in both places.** A changed default look changes the stylesheet and the setting's default in the schema
   (section 4), so both say the same.
5. **Not stronger than the Customizer, not stronger than before.** A new rule must not be more specific than the
   Customizer rule for the same property, or saved settings lose. And no rule (stylesheet or Customizer) may become
   more specific than the last release's rule for the same thing, or the minimum needed to beat the plugin's own
   rule (WooCommerce, EDD), or a site's own CSS (child theme, Additional CSS) loses. A `:not()` adds strength: to
   leave something out without that, use `:where(:not(…))`. Check with test values and a rule like the site's own.
6. **Premium's frozen copy stays frozen.** `inc/customizer/legacy/styles.php` isn't changed with Premium's Customizer
   CSS (section 3 has the one exception).
7. **Review your own diff before committing**, as if someone else wrote it: typed-in sizes, repetition, missed places,
   comments that match the code, nothing broader than intended.
8. **Read the printed CSS.** Look at what actually ends up in the page (the `wpbf-customizer-inline-css` style tag or
   the built file) and keep selectors as small as they can be: nothing that can't change the result (a `:not()` that
   only repeats what wins anyway).
9. **Before/after in the browser** on every page the change reaches, so every change to the output shows up, not only
   the one meant. (The snapshot tool in `bin/snapshot/` runs against another local site, pbf.local: not usable here.)
10. **Check every state** yourself: hover (does it fade like its siblings?), keyboard focus, click, disabled, empty,
    long text; at desktop, tablet and phone width; no sideways scrolling.
11. **Upgrade note** (`UPGRADE-NOTES.md`): check each claim before writing it, never guess.
12. **Show before committing**: screenshots and a short plain list of what changed; commit after the user's yes.
    (Stricter than the usual "commit routine things yourself", on purpose, for default-look CSS.)
13. **Replacing or deleting a stylesheet** (or a big part of one): first list everything the old one styled, and decide
    for each part: covered by the new one, left to the plugin or browser on purpose, or missing. Only then remove it.
    (Lesson from the WooCommerce redo: most gaps found afterwards were "2.13 had a rule for it, the redo dropped it".)

Off limits unless the user says otherwise: the block editor styles (`inc/integration/gutenberg/`,
`css/block-editor-styles.css`), a separate project.

## 6. Checking

`TESTING.md`: on pbfredo.local, before/after, desktop (wider than 1024px), tablet and phone, hover and keyboard, with
and without Premium where it matters, with test values for the Customizer settings involved, and the printed CSS.
Its "What to check" list says which directions a change can reach (default look, Customizer, phones, keyboard,
without Premium, right-to-left, …): go through it for every change and name what was and wasn't checked.

## 7. Committing

- One thing per commit. The message says what visitors or site owners notice, then the technical cause.
- Update `TODO.md` (delete what's done, add what's found) and `UPGRADE-NOTES.md` in the same commit.
- Something found on the way that isn't part of the task: add it to `TODO.md` and tell the user; don't fix it on the
  side.
- Commit only files you changed; theme and Premium are separate repos (commit and push each).
- Ends with the attribution line the session gives.

## 8. What went wrong before (and the rule that came out of it)

- Rushed CSS fixes, each on top of the last → plan, yes, check, show, commit after yes (sections 1 and 3).
- Replacing WooCommerce's stylesheets dropped much of 2.13's look → list what an old stylesheet covered before
  replacing it (section 5, rule 13); comparing with 2.13 line by line is what got it right.
- A later stylesheet beat saved Customizer settings in some plugin setups → the Customizer CSS has its own place, last.
- 2.13's `.wpbf-button:not(.wpbf-button-primary)` made the Theme Buttons rule stronger, so it beat a live site's own
  button CSS (a green button's hover turned the Theme Buttons blue); the WooCommerce redo raised four looks the same
  way → section 5, rule 5. The exclusion itself also split background from text color → undone, primary buttons
  inherit again (section 2). A "fix" to something that worked for years needs the user's yes as a design change.
- Upgrade notes claimed things that weren't true (the sale badge "follows the Accent Color") → check each claim.
- A changed default look kept its old Customizer default → section 4.
- Test values saved into the stored Customizer CSS for everyone → switch the CSS cache off in test helpers.
- Checks in a 1024px browser pane showed the tablet header, not the desktop → `TESTING.md`.
- Premium's frozen copy for old themes was edited with new behavior → read the file's header first (section 3).
- A version number was written into a comment → version numbers are the user's, everywhere.
- Rules and to-dos were spread over five files and went stale → one playbook, one to-do list.
- Right-to-left fixes were planned from three old to-do notes without looking at the rest → section 2, question 6.
- The Customizer's right-to-left work was called done after looking at three controls; the full pass then found four
  problems (tooltips cut off, the hex field, the color row labels, the alignment arrows) → "done" only after every
  variant and state (each control type, opened, hovered, on/off, both directions) was looked at; say exactly what
  wasn't. Measurements of loaded pages don't cover what opens on click, hover or scroll.
- The WooCommerce redo matched 2.13's page numbers with `text-align: left`: identical to 2.13 left to right, wrong in
  right-to-left (2.13 printed no alignment, so it followed the direction). The comparison was only done left to
  right → when matching or overriding a look, use `start`/`end` (or no alignment) unless "left" is really meant, and
  check right-to-left too (`?pbf=rtl`).
