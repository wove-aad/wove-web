# Day 1 tickets: strip back and start again

Run in order in Claude Code, one branch and pull request each, all off `dev`. Each ticket ends with the site deploying to staging without errors. The aim is a clean base: no old styling, tokens or templates left.

Before ticket 1: content and accounts are backed up (done 22 December 2026), and the old token files are saved outside the repo (`old-tokens.zip`).

---

## 1. Tag the current site

Tag `dev` as `pre-rebuild-2026-12` and push the tag. This keeps the 2026 feed design, its 41 KB `CLAUDE.md` and every old file in git history, so nothing else needs archiving.

- [ ] Tag exists on GitHub and points at the latest `dev` commit
- [ ] No other changes

## 2. Fix security and config issues

- [ ] `debug` off in `site/config/config.php`. On only in a local config file that isn't committed
- [ ] Remove the public `clear-cache/wove2026` route (anyone can call it, and the repo is public). If it's still needed, make it Panel-only
- [ ] Remove `panel.install => true` from the staging config
- [ ] Fix `/robots.txt` and `/sitemap.xml`: the routes call snippets that don't exist. Add minimal ones, or remove the routes until the rebuild adds them
- [ ] Remove the routes and redirects that only serve the old feed (`our-work`, `tag/(:any)`, service redirects to the feed). Keep `services/(:any)` only if the new design needs it

## 3. Remove all old styling, scripts and tokens

Delete, without moving anything:

- [ ] `assets/css/` (all five files: site, feed, home, pages, footer)
- [ ] `assets/js/` (all eight files)
- [ ] `assets/design-tokens.json` and `assets/design-tokens-feed.json`
- [ ] `assets/fonts/` (old Ballinger set with X-Bold and Italic)
- [ ] `assets/illustrations/`, `assets/icons/`, `assets/photos/`. Team and client images move into content as files in ticket 9 of day 2
- [ ] `site/plugins/wove-mind/assets/tokens.css`, `index.css` and `src/styles.css`. The plugin itself is decided separately
- [ ] `design/` (mockups and prototype), `previews/`, `scripts/sample-content.php`
- [ ] `frontend-development-guidelines.md`. Its rules are now in `CLAUDE.md`
- [ ] Every inline `style="…"` and `<style>` block in `site/templates` and `site/snippets`
- [ ] Search the repo for `design-tokens`, `feed.css`, `home.css`, `site.css` and `--feed-`. Nothing should be left

## 4. Remove old templates, snippets and helpers

- [ ] Keep only: `site/snippets/picture.php`, `site/snippets/brand/logo.php` and the `seo` tab blueprint
- [ ] Keep `wove_asset()`. Move it into a small new `site/plugins/wove/index.php`
- [ ] Delete every other template, snippet, controller and collection, and the `wove-feed` and `wove-team` plugins
- [ ] Add minimal `default.php` and `error.php` templates, and `header.php` and `footer.php` shells: skip link, logo, `<main>`, and the tokens stylesheet only
- [ ] Set `'home'` back to the standard home page
- [ ] Blueprints: keep `site.yml`, `default.yml`, `home.yml`, `error` and the `seo` tab. Delete the rest. The new ones come on day 3
- [ ] Every page on staging shows the default template without errors, and the Panel opens

## 5. Add the new tokens and fonts

- [ ] Add `design/tokens.json`, `tools/build-tokens.mjs` and the generated `assets/css/tokens.css` (from the day 1 pack)
- [ ] Add Ballinger Regular, Medium, Bold and Black as woff2, with `@font-face` in `assets/css/base/_fonts.css`. Instrument Serif and DM Mono self-hosted the same way, not from Google Fonts
- [ ] Add `assets/css/main.css`, which imports `tokens.css`, `_fonts.css` and a short reset
- [ ] `node tools/build-tokens.mjs --check` passes
- [ ] Font licence: confirm the Ballinger licence allows the font files in a public repo. If not, keep them out of git and deploy them separately

## 6. Replace CLAUDE.md and add the decision log

- [ ] Replace `CLAUDE.md` with the short version from the day 1 pack
- [ ] Add `docs/decisions.md`
- [ ] Replace the Kirby default `README.md` with three lines: what the site is, how to run it locally, and a pointer to `CLAUDE.md`

## 7. Update Kirby

- [ ] `composer update getkirby/cms` to the latest 5.x, commit `composer.lock`
- [ ] Panel and staging still work

## 8. Add pull request checks

A GitHub Actions workflow on every pull request to `dev`:

- [ ] `php -l` on all PHP files
- [ ] `node tools/build-tokens.mjs --check`
- [ ] A check that fails if CSS outside `tokens.css` contains a hex colour

## 9. Tidy branches

- [ ] Delete the 22 old branches (`claude/*`, `docs/homepage-context`, `feature/homepage-redesign`, `proto`), after checking none has work you want. The tag from ticket 1 keeps `dev`'s history
- [ ] Turn on branch protection for `dev` and `main`: pull requests only

---

**End of day 1:** staging shows a plain Kirby site with the new tokens and fonts loaded, no old styles anywhere, and a short `CLAUDE.md`. Day 2 builds the 26 components on this base.
