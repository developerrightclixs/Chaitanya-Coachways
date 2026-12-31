# Chaitanya Coachways

- `chaitanya-coachways/` is the WordPress theme. **All changes are made here.**
- `site/` is a copy of the pages as plain HTML, made from the theme. Vercel hosts this folder as the
  client preview. Never edit it by hand: the next export replaces it.
- `tools/export.mjs` makes `site/` from the theme.

## Making a change

1. Edit the theme.
2. Run `node tools/export.mjs` (about 90 seconds; it stops with an error if a page, photo or link is missing).
3. Commit and push. Vercel then updates the preview link by itself.

## Good to know

- Vercel cannot run WordPress, so the preview has no admin area, search or live event dates. Past events
  drop off the list at the next export.
- The forms show a thank-you message but do not send anything, the same as in the theme.
- The preview asks search engines not to list it, so it cannot compete with the real website.
