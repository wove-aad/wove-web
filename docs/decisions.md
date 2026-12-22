# Decisions

Newest first. One line for the decision, one for the reason. The full history of the 2026 feed design is in the git tag `pre-rebuild-2026-12`, in its `CLAUDE.md`.

## 2026-12-22

- **Rebuild on `dev`, stripping the 2026 feed design.** The new design system replaces it. Keep the picture snippet, logo snippet, SEO tab and `wove_asset()`.
- **`design/tokens.json` is the only token source.** `tools/build-tokens.mjs` makes `tokens.css`, mobile first.
- **Short `CLAUDE.md`.** The old one was 41 KB of history, which cost context on every task and described a design no longer being built.
- **Images:** uploads capped (proposed 8 MB, 4000 px), WebP with a fallback at the sizes each placement needs, alt text required.
- **Impact area colour is subtle on project pages.** A full colour band on every project felt overloaded.
- **Admin:** one home screen per role, standard Kirby blueprints where possible. Claude helps editors draft, and can be removed without breaking anything.

## Still to decide

- Wove Mind plugin: keep its custom editor and formats, or move to a standard blueprint?
- Static output or Kirby's page cache?
- Cloudflare in front of the site?
- Plausible or Fathom?
- Page weight budget (proposed 1 MB).
- Which pages need Irish at launch?
