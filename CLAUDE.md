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
- Folders excluded from any static export (add each to the Simply Static exclude list when it is set up):
  - `/previews` (standalone design previews, not part of the site)

## Forms
- Apply and contact forms must not post to the server.
- On submit, show an inline message saying this is a demo site and nothing was sent.

## Chatbot
- An AI chatbot will be added later as a JavaScript widget calling a Cloudflare Worker. It will match candidates to open jobs and answer employer questions.
- Do not build it yet, but structure the job data so it can be exported as a JSON file at build time.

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
