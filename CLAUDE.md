# wove-web

Kirby 5 site for wove.group. Rebuild started January 2027. Keep this file short: rules and pointers only. History and reasons go in `docs/decisions.md`.

## Branches and deploys

- `dev` is the source of truth. Every push deploys to staging.wove.group by FTP (`.github/workflows/deploy-staging.yml`).
- `main` will be reset to `dev` at launch, when the production deploy is switched on.
- Branch off `dev`, one ticket per branch, small pull requests. Never push to `main`. Never deploy by hand.
- Content (`content/`) and user accounts (`site/accounts/`) live on the server, not in git, apart from the few pages already tracked.
- The repo is public. Never commit secrets, `.env` files, accounts, backups or client data. Secrets come from environment variables.

## Where the design comes from

- **Design system:** https://claude.ai/artifact/FeuYq3EQbXrn5yRkMwp3vn (tokens, 26 components, rules, accessibility notes).
- **Figma:** file `9n01zhtntMnzJPdXdktu0D`, page "UI System Iterations": sections "Grace · Wove components", "Grace · Wove site pages UI" (desktop) and "Grace · Wove mobile pages UI". Admin screens: page "Grace · Site admin wireframes".
- **Tokens:** `design/tokens.json` is the only source. `node tools/build-tokens.mjs` writes `assets/css/tokens.css`. Never edit `tokens.css` by hand.
- If Figma and this file disagree, ask. Don't guess.

## Rules for code

- **Tokens only.** No hex colours, font sizes, spacing or radii outside `tokens.css`. Use `var(--…)`.
- **One component, one snippet, one CSS partial.** `site/snippets/components/post-card.php` with `assets/css/components/_post-card.css`. Names match the Figma component names. Variants are snippet options, named as in Figma.
- **CSS:** CUBE CSS with BEM for blocks, CSS nesting, mobile first with `min-width` queries at 768, 1024 and 1440.
- **HTML:** semantic, lean, WCAG 2.2 AA. Real buttons and links, visible focus (2px action ring with a 4px page-colour gap), a skip link, one `h1` per page.
- **Images:** always through `snippet('picture', …)`. It makes WebP with a fallback at the sizes needed. Alt text comes from the file's `alt` field. Lazy load below the fold, `fetchpriority="high"` on the hero.
- **JavaScript:** only where HTML and CSS can't do it. No frameworks. Respect `prefers-reduced-motion`.
- **Assets:** link CSS and JS through `wove_asset()` so deploys bust the cache.
- **No new dependencies** (Composer, npm or Kirby plugins) without asking first.
- **Config:** `debug` is off except locally. No public maintenance routes.

## Security rules

- **Never trust input.** Validate every form field, URL parameter and upload against what you expect. Escape all output with `html()`, `esc()` or `->html()`; never echo raw field values.
- **Forms:** CSRF token (`csrf()`), a honeypot field, server-side validation and a rate limit on every form.
- **Uploads:** restrict file blueprints by type and size (`accept`). Never run or include an uploaded file.
- **Panel:** don't widen role permissions without asking. Accounts and passwords never go in git.
- **Headers:** security headers live in `.htaccess`. Only `X-Content-Type-Options` is set so far; HSTS, a Content Security Policy, `Referrer-Policy` and `frame-ancestors` are added before launch. After that, a new script, font or embed needs the policy updated on purpose.
- **Dependencies:** keep Kirby and plugins current. Flag any security release you notice.
- **Errors:** show visitors a plain message. Never show paths, stack traces or versions.

## Design rules that code must keep

- **Type:** Instrument Serif for the human one-liner (display, page title, heading, statement). Ballinger Medium for naming things (labels, card titles). Ballinger Regular for explaining (body, intro, UI).
- **No eyebrow labels** (small labels above headings).
- **Impact area colour:** impact area and client pages use the area's light tone at the top and its dark tone for a full-width testimonial. Project pages stay neutral: an area pill in the header and the light tone on the testimonial card. Clients take their main area's colour. Text on colour is always ink.
- **Wove Mind cards:** three in a row, 560px tall (440px on mobile), never stretched. Two posts become list rows. The card is chosen by the data: no series with a cover gives the photo card (A); a series with a cover gives the series card (F); a series without a cover gives the series text card (G).
- **Project cards:** card A, three across; two columns on client pages.
- Home is the approved A6 design. Build it as designed. Don't swap in shared components where they differ.

## Content model

Page types: home, service, impact area, client, project, Wove Mind post, people, person, announcement, jobs, contact, default, error.
Projects, clients, posts, people, testimonials and announcements are separate lists. Pages pull from them. Fields: `docs/content-model.md`.

Roles: Team (writes Wove Mind posts), Director (projects and announcements), Web manager (clients, impact areas, people, pages, publishing).

English is the default language. Irish is added per page.

## Checks before a pull request

- `node tools/build-tokens.mjs --check`
- `php -l` on changed PHP files
- The page works at 390, 768, 1024 and 1440 wide, by keyboard, and with no console errors
- No new hex values or pixel sizes outside `tokens.css`

## Local

`php -S localhost:8010 kirby/router.php` (also in `.claude/launch.json`).
