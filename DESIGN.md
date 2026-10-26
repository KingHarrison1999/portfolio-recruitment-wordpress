# Affinity Talent design brief

The source of truth is `previews/preview-c.html`. Every build step follows this file and matches that preview. If they disagree, the preview wins on look; this file wins on scope.

Style: modern and playful. Deep teal base, pink and mint accents, chunky rounded shapes, thick dark outlines and hard offset shadows. No photography.

## Colour

| Token | Hex | Use |
| --- | --- | --- |
| `--teal` | `#0E4D45` | Header, hero, filter panel, stats band, CTA band, teal button, work style pill, unselected chips |
| `--teal-2` | `#13665B` | Header pill bar, filter boxes, stat tiles, quick links, hero square blob, CTA dots |
| `--teal-deep` | `#062B26` | Body text, all outlines, hard shadows, footer background |
| `--pink` | `#FF7AB6` | Primary buttons, selected chips, slider fill, highlight word, candidate panel, blobs. Fills only, never body text on light |
| `#FF94C4` | | Hover on flat pink buttons (header, search) |
| `--pink-ink` | `#B3175E` | Pink text on light backgrounds (taglines), focus ring |
| `#8C1049` | | Contract type pill text |
| `--pink-soft` | `#FFE1EE` | Contract type pill background |
| `--mint` | `#BFF0DC` | Hero chip, mint button, employer panel, highlight underline, hover on quick links and "more" link |
| `--mint-soft` | `#E2F6EC` | Search fields, salary badge |
| `#FFD3B8` | | Third job card avatar (peach) |
| `--cream` | `#F3F8F4` | Page background, CTA box, location pill, wave fill |
| `--white` | `#FFFFFF` | Cards, search bar, white button, inputs |
| `--muted` | `#3F5B56` | Secondary text on light (company, CTA text, salary period) |
| `--on-teal-muted` | `#CFEDE4` | Secondary text on teal (lede, footer text, "Clear all") |
| `#C9DDD7` | | Thin borders on location pill and save icon |
| `#4D6964` | | Input placeholder text |

## Type

- **Headings and display:** Fredoka 500, 600, 700. Line height 1.08, letter spacing -0.01em.
- **Body and UI:** Nunito Sans 400, 600, 700, 800. Body 17px / 1.6.
- Google Fonts: `Fredoka:wght@500;600;700` and `Nunito+Sans:opsz,wght@6..12,400;6..12,600;6..12,700;6..12,800`.

| Role | Font | Size | Weight |
| --- | --- | --- | --- |
| Hero h1 | Fredoka | `clamp(42px, 7.4vw, 84px)`, max 14ch | 700 |
| CTA h2 | Fredoka | `clamp(36px, 5.4vw, 64px)` | 700 |
| Stat number | Fredoka | `clamp(38px, 5vw, 56px)` / 1 | 700 |
| Section h2 | Fredoka | `clamp(32px, 4.6vw, 52px)` | 700 |
| Panel h3 | Fredoka | `clamp(32px, 4vw, 46px)` | 700 |
| Filter title | Fredoka | 24px | 600 |
| Job card h3 | Fredoka | 23px | 600 |
| Logo | Fredoka | 22px | 700 |
| Salary badge | Fredoka | 20px / 1.1 | 600 |
| Lede | Nunito Sans | `clamp(17px, 2vw, 20px)` | 400 |
| Large body (panels, CTA) | Nunito Sans | 18 to 19px | 600 |
| Button, filter label, footer h4 | Fredoka | 17px (18px footer h4) | 600 |
| Body | Nunito Sans | 17px | 400 |
| Tagline | Nunito Sans | 15px, pink-ink | 800 |
| Company, footer | Nunito Sans | 15px | 600 |
| Pills, chips, counts | Nunito Sans | 14px | 700 to 800 |
| Salary period | Nunito Sans | 13px | 700 |

## Spacing, radius, borders, shadows

- **Container:** max 1200px. Side gutter 16px, 32px from 768px.
- **Spacing steps used:** 4, 6, 8, 10, 12, 14, 16, 18, 20, 22, 24, 28, 32, 36, 40, 48, 56, 64, 72px.
- **Section padding:** 72px top and bottom. Stats 64px. Hero 48px top, 120px bottom.
- **Radius:** pill `999px`, `--r` 28px (cards, search, filter panel, stat tiles), `--r-sm` 18px (inner boxes, avatar), 14px (inputs, salary badge), 26px (panel icon, mobile header bar), 40px (paths panels, CTA box), 48px top corners (stats band).
- **Borders:** 3px `--teal-deep` on buttons, cards, search, panels, avatars. 2px on pills, save icon and chip focus. Footer divider 2px dashed `--teal-2`.
- **Hard offset shadows (no blur, always `--teal-deep`):**
  - Button: `4px 4px 0`, hover `6px 6px 0` with `translate(-2px, -2px)`, active `1px 1px 0` with `translate(2px, 2px)`
  - Job card: `6px 6px 0` (`--shadow`), hover `9px 9px 0` with `translate(-3px, -3px)`
  - Search bar: `8px 8px 0`
  - Paths panels: `10px 10px 0`
  - Buttons inside the header, search and filter panel are flat (no shadow).
- **Focus:** 3px solid `--pink-ink`, 3px offset. On teal surfaces the ring is `--mint` and on pink ones `--teal-deep`, so it keeps 3:1 against what is behind it.
- **Breakpoints:** 700, 760, 768, 860, 900, 990px.

## Components

- **Buttons:** pill, Fredoka 600 17px, 15px 24px padding, 3px outline, hard shadow. Variants: pink (primary), mint, white, teal (white text). Optional trailing arrow icon.
- **Pills (job facts):** 14px, weight 800, 6px 12px. Location: cream with 2px `#C9DDD7` border and pin icon. Contract type: pink-soft with `#8C1049` text. Work style: teal with white text.
- **Chip (hero eyebrow):** mint pill with a pink circle holding an icon.
- **Quick links:** small teal-2 pills under the search bar, mint on hover.
- **Job card:** white, 3px outline, 28px radius, 6px shadow, 22px padding. Top row: 54px rounded avatar (pink, mint or peach) with a line icon. Then title (whole card is the link), anonymous company line, mint-soft salary badge with "a year" or "a day", pills at the bottom. Do not build the heart save button: there are no saved jobs.
- **Search bar:** white, 3px outline, 8px shadow. Keyword field, location field and pink "Find jobs" button. Stacked below 900px; a single pill row from 900px (the one-field 404 search from 760px).
- **Filter chips:** checkbox inside a label. Off: teal with white text. On: pink with dark text. Focus: 2px white border.
- **Salary slider:** 6px teal track, pink fill between two white knobs with 4px pink rings, min and max values below. Must be two real range inputs styled to match.
- **Stat tiles:** teal-2 tiles in a teal band with rounded top corners. Tile 2 is pink, tile 4 is mint. Big Fredoka number, short label. 2 columns, 4 from 900px.
- **Blob shapes:** inline SVG. Large pink blob, mint circle and rotated teal-2 square in the hero. Dashed circle and dashed square on the paths panels. 3x3 dot grid and rotated pink square in the CTA box. Decorative, `aria-hidden`.
- **Wavy divider:** 60px inline SVG wave in cream, overlapping the bottom of a teal section by 59px.
- **Highlight word:** pink word in a heading with a hand-drawn mint underline SVG.
- **Icons:** inline SVG line icons from one sprite, 2.4 stroke, round caps.

## Header and footer

- **Header:** teal band with a teal-2 rounded pill bar. Logo (two overlapping pink and mint circles plus wordmark), nav (Jobs, For Employers, Contact) and a pink **Sign up** button that links to Contact. On mobile the nav drops to its own scrolling row.
- **Footer:** teal-deep. Brand column plus Candidates, Employers and Contact columns. Dashed divider and base line with the fictional agency notice.

## Homepage section order

1. Header
2. Hero: chip, h1 with highlight word, lede, search bar, quick links, blobs
3. Wavy divider
4. Latest jobs: tagline, h2, "See all jobs" link, filter panel beside a 2-column job card grid
5. Paths: pink candidate panel and mint employer panel side by side
6. Stats band
7. CTA box on teal
8. Footer

## Jobs page

- Hero band in teal with the wavy divider, then the filter panel and results.
- **Filters (left column, 300px, from 990px):** keyword search, then filter chips for sector, location, contract type and work style, then the salary slider, "Show X jobs" button and "Clear all". Location uses chips here, not the preview's select.
- **Mobile:** filters sit in a collapsed drawer (`details`/`summary` with the live count) above the results.
- **Results bar:** live results count ("Showing 6 of 12 live roles") and a sort select: Newest first, Highest salary.
- **Grid:** job cards, 1 column, 2 from 700px.
- All filtering, search and sorting is client-side vanilla JS over the loaded jobs.
- Read these URL parameters on load (sent by the homepage search and filter panel): `q`, `where`, `sector[]`, `location`, `contract_type[]`, `work_style[]`, `salary_min`, `salary_max`. Quick links send `sector` or `work_style` as a single value. The jobs page also writes `sort` and keeps the URL in sync as filters change. `where` becomes the location when it names one, otherwise it is added to the keyword.
- Salary filtering uses yearly figures: day rate x 220, hourly rate x 1650. Cards always show the original salary.

## Single job page

1. Title block on teal with wavy divider: title, anonymous company line, salary badge
2. Key facts as pills: location, contract type, work style, sector, closing date, reference
3. Summary
4. Responsibilities, requirements and benefits as tick lists
5. Sticky Apply button (bottom bar on mobile, sticky side card on desktop) that scrolls to an inline apply form with the demo message
6. Similar jobs: up to 3 job cards from the same sector

## Scope

- Pages: Home, Jobs, Single Job, For Employers, Contact. Nothing else.
- No logins, accounts, modals or saved jobs.
- Sign up links to Contact.
