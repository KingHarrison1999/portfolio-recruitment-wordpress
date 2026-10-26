# Affinity Talent: project context

## Project
- Marketing site and job board for Affinity Talent, a recruitment agency based in London, recruiting for marketing, creative and digital roles across the UK.
- Fictional business. Portfolio piece aimed at UK web agencies.
- Custom theme built from scratch. No page builders, no starter themes, no CSS frameworks, no job board plugins.
- Theme slug and text domain: `affinity-recruitment`. Prefix PHP functions with `affinity_recruitment_`.

## Visual approach
- Every build step must follow `DESIGN.md` and match `previews/preview-c.html`.
- No photography.
- Visuals come from typography, colour, spacing, inline SVG icons, salary and tag badges, stats, and simple illustrations built in HTML and CSS.

## Pages
- Home
- Jobs (listing)
- Single Job
- For Employers
- Contact
- Nothing else. No logins, accounts, modals or saved jobs.

## Content model
- Custom post type `job`.
- Custom taxonomies registered in PHP:
  - sector
  - location
  - contract type (permanent, contract, freelance)
  - work style (remote, hybrid, office)
- Job ACF fields:
  - salary minimum
  - salary maximum
  - salary period (per year, per day)
  - company description (anonymous)
  - short summary
  - responsibilities
  - requirements
  - benefits
  - closing date
  - reference number
- Uses the FREE Advanced Custom Fields plugin only. Do not use Pro-only features: Repeater, Flexible Content, Gallery, Options Pages, or ACF Blocks.
- Register all ACF field groups in PHP (`acf_add_local_field_group`) inside `/inc` so they are version controlled.
- Page copy fields (Home, For Employers, Contact) are defined with their seed values in `inc/page-fields.php`. Text and textarea fields only.
- Seed script: `inc/seed.php`, run by an admin at `/wp-admin/?at_seed=1`. Safe to run more than once.

## Jobs page filtering
- Client-side filtering in vanilla JS by sector, location, contract type, work style and salary range.
- Keyword search over the loaded jobs.
- No server-side filtering and no WordPress search.

## Static export
- The finished site will be exported to static HTML with the Simply Static plugin.
- Nothing on the front end may depend on PHP at runtime: no server-side forms, no admin-ajax.
- Simply Static exports to `/static-export` in this folder (local directory, relative URLs, cleared before each export). Smart crawl is off (it forces the whole of wp-includes into the export, and core files ignore the exclude list), so pages are found by following links from the four additional URLs; every job must stay linked from `/jobs/`. `assets/` and `jobs.json` are listed as additional files. `jobs.json` is rebuilt when an export starts.
- Folders excluded from any static export (all are in the Simply Static exclude list, with `/reference`, `/content` and `/static-export`):
  - `/previews` (standalone design previews, not part of the site)
  - `/chatbot-worker` (Cloudflare Worker source, deployed separately with wrangler)
  - `/graphify-out` (local knowledge graph output, also git-ignored)
- Files that must be in the export: `wp-content/uploads/affinity-talent/jobs.json` (linked from `<head>`, so the crawler finds it; add it to Simply Static's additional files too).

## Build and caching
- Theme CSS and JS are enqueued as `.min` copies. The six sitewide stylesheets load as one bundle, `assets/css/site.min.css`. Edit the originals, then run `npm run build` (esbuild) from the theme root before exporting. A `.min` file older than its source is skipped in favour of the source.
- `inc/export.php` writes `_headers`, `robots.txt` and `sitemap.xml` to the root of `static-export` when an export finishes. `_headers` (Cloudflare Pages security and cache headers) is the theme's `_headers` with the CSP placeholders filled in: a hash of each inline script found in the exported pages, and the chat Worker's origin. New inline scripts are hashed automatically; anything loaded from another origin must be added to the CSP by hand.
- The live address is `AFFINITY_RECRUITMENT_LIVE_URL` in `functions.php` (canonical and Open Graph URLs, sitemap, robots.txt). Keep it in step with `ALLOWED_ORIGINS` in `chatbot-worker/wrangler.jsonc`.

## Forms
- Apply and contact forms must not post to the server.
- On submit, show an inline message saying this is a demo site and nothing was sent.

## Chatbot
- Widget: the launcher button is rendered on every page by `inc/chatbot.php` (styled in `layout.css`). `assets/css/chat-widget.css` and `assets/js/chat-widget.js` load only when it is first clicked. Copy comes from the "Chatbot" tab of the Home page fields; the Worker URL is `AFFINITY_RECRUITMENT_CHAT_ENDPOINT` in `inc/chatbot.php`.
- Worker: `/chatbot-worker` (Cloudflare Workers Free plan). Settings, allowed origins and limits live in `chatbot-worker/wrangler.jsonc`. Deploy with `npm run deploy` from that folder.
- Job searches are answered in code from `jobs.json` (exact titles, salaries and links, no Neurons). Everything else goes to the Workers AI model, with `content/chatbot-knowledge.md` as its facts. Keep that file in step with the other content files, then redeploy the Worker.
- `jobs.json` is rewritten whenever a job is saved. The Worker reads it from the calling site, so job edits reach the chatbot after a re-export without a redeploy.

## Content and references
- Copy lives in `/content`.
- Layout reference screenshots live in `/reference` and are for layout only: never copy their text, images, colours or branding.
- Fictional details must not name or imitate any real recruitment agency or real employer.

## Writing style
- Natural UK English.
- No em dashes.

## Git
- Run commands from the project root as separate simple commands.
- Never prefix with `cd` or chain with `&&`.
