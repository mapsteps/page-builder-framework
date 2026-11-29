# Styling rules: changes to the default look

For every change to the theme's or Premium's stylesheets (SCSS in `assets/`, Customizer CSS in
`inc/customizer/styles/`) that existing sites would see. These are delicate: they reach every site that updates.
Agreed with the user on November 29, 2026, after a round of rushed CSS fixes.

1. **Ask first.** Fix without asking only what's clearly missing or broken: the browser's default look, invisible,
   touching, cut off. Anything else, even "obvious" spacing, is asked first, one question at a time.
2. **Extend, don't redo.** Keep how the existing CSS is laid out (rule order, selector lists, file and section). Use
   the theme's variables (spacing, colors, font sizes). No new typed-in sizes: build them from what's already there.
3. **Customizer reach.** For anything newly styled: if a Customizer setting styles its siblings (Theme Buttons, fields,
   colors), it must follow that setting too. Test with temporary values (a `theme_mod_*` filter in a scratch script,
   nothing saved), never by changing the user's settings.
4. **Review your own diff before committing**, as if someone else wrote it: typed-in sizes, repetition, missed places,
   comments that match the code, nothing broader than intended.
5. **Before/after in the browser** on every page the change reaches (with the old and the new stylesheet), so every
   change to the output shows up, not only the one meant. (The snapshot tool in `bin/snapshot/` runs against another
   local site, pbf.local, with its own copy of the theme: not usable for this site.)
6. **Check every state** yourself: hover, keyboard focus, click, disabled, empty, long text; at desktop, tablet and
   phone width; no sideways scrolling.
7. **Upgrade note** (`docs/UPGRADE-NOTES.md`): check each claim before writing it, never guess.
8. **Show before committing**: screenshots and a short plain list of what changed; commit after the user's yes. (Stricter
   than the usual "commit routine things yourself", on purpose, for default-look CSS only.)
9. **Replacing or deleting a stylesheet** (or a big part of one): first list everything the old one styled, and decide
   for each part: covered by the new one, left to the plugin or browser on purpose, or missing. Only then remove it.
   (Lesson from the WooCommerce redo: most gaps found afterwards were "2.13 had a rule for it, the redo dropped it".)

Off limits unless the user says otherwise: the block editor styles (`inc/integration/gutenberg/`,
`css/block-editor-styles.css`), a separate project.
