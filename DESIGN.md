# Affinity Talent design brief

The source of truth is `previews/preview-c.html` ("the noticeboard"). Every build step follows this file and matches that preview. If they disagree, the preview wins on look; this file wins on scope. The homepage adds four sections that are not in the preview (consultants, testimonial, process, visit us); they are described below and follow the preview's language.

Style: playful but handled. A London agency's noticeboard: jobs pinned up as tickets of different sizes, a taped note slightly off straight, hand-written pink notes, reference numbers and closing dates you would only see on a real board. Deep teal, pink and mint. Thin dark outlines, small radii, flat buttons. No photography, no blobs, no wavy dividers, no hard offset shadows, no stat tiles.

## Colour

| Token | Hex | Use |
| --- | --- | --- |
| `--teal` | `#0E4D45` | Header, page heroes, process band, filter panel, contact details, closing CTA band, big figure, teal button |
| `--teal-2` | `#13665B` | Filter boxes, contact detail boxes, dashed rules on teal, menu button |
| `--teal-deep` | `#062B26` | Body text, all outlines, footer background |
| `--pink` | `#FF7AB6` | Primary buttons, pink words in headings, hand-written notes and process step titles on teal, dashed rule between the closing cards, selected chips, slider. Never body text on light |
| `--pink-hover` | `#FF94C4` | Hover on pink buttons |
| `--pink-ink` | `#B3175E` | Pink text on light: eyebrows, ruled figures, sector labels, ticket notes, focus ring |
| `--pink-soft` | `#FFE1EE` | The ticket closing soonest, "what makes us different" panel, demo notice |
| `--mint` | `#BFF0DC` | Small line above hero headings, quick links, "when" labels and eyebrows on teal |
| `--mint-soft` | `#E2F6EC` | Search fields, ticket hover, consultant box, fees panel, map ground |
| `--peach` | `#FFD3B8` | Portrait backgrounds |
| `--cream` | `#F3F8F4` | Page background, pinned notes, form inputs |
| `--white` | `#FFFFFF` | Tickets, cards, search tray, numbers band, forms |
| `--muted` | `#3F5B56` | Secondary text on light (company, specialism, hours, pay period) |
| `--on-teal-lede` | `#D7EDE6` | Hero lede and intros on teal |
| `--on-teal-muted` | `#CFEDE4` | Footer text and notes on teal |
| `--line` | `#C9DDD7` | Dashed rules on light |
| `--tape` | `rgba(191, 240, 220, .85)` | Strip of tape on pinned notes |

## Type

- **Display:** Fredoka 500, 600, 700. **Body and UI:** Nunito Sans 400 to 800, body 17px / 1.6. Self-hosted in `assets/fonts`.

| Role | Font | Size | Weight |
| --- | --- | --- | --- |
| Home hero h1 | Fredoka | `clamp(44px, 7vw, 92px)` / .92, letter spacing -.02em | 700 |
| Page hero h1 | Fredoka | `clamp(40px, 5.6vw, 72px)` / .95 | 700 |
| Small line above h1 (`.small`) | Fredoka | .42em of the h1 (at least 20px), mint | 600 |
| Big figure | Fredoka | `clamp(64px, 9vw, 120px)` / .9 | 700 |
| Section h2 | Fredoka | `clamp(32px, 4vw, 48px)` / 1 | 700 |
| Card and form h2 | Fredoka | `clamp(28px, 3.2vw, 40px)` | 700 |
| Testimonial | Fredoka | `clamp(22px, 2.6vw, 30px)` / 1.35, teal | 500 |
| Pinned note title | Fredoka | 30px / 1.1 | 600 |
| Ticket title | Fredoka | 22px / 1.15 | 600 |
| Pay | Fredoka | 20px, period in Nunito 13px 700 muted | 600 |
| Button | Fredoka | 18px (17px in the search bar) | 600 |
| Eyebrow (`.eyebrow`) | Nunito Sans | 15px, uppercase, .06em tracking, pink-ink | 600 |
| Ticket reference | Nunito Sans | 12px, .06em tracking, muted | 700 |
| Meta line, links | Nunito Sans | 14 to 15px | 700 to 800 |
| Hand-written note | Fredoka | 13 to 16px, pink, rotated 4 to -8deg | 600 |

## Shape

- **Container:** max 1200px with a 16px gutter, 32px from 768px (1136px of content).
- **Section padding:** 72px. Hero 36px top, 64px bottom, straight bottom edge.
- **Radius:** 10px tickets, cards, panels, buttons (`--r`); 9px inputs and search fields; 8px chips and inner boxes; 14px search tray; 4px pinned notes; round portraits.
- **Outlines:** 1.5px `--teal-deep` on tickets, cards, forms, the numbers band. Day-rate tickets and alternate fee boxes use a dashed outline.
- **Rules:** 1px dashed `--line` between ruled figures and facts; 2px dashed `--teal-2` on teal; 3px dashed pink between the two closing cards.
- **Shadows:** only soft ones. Pinned notes `0 14px 30px rgba(0,0,0,.25)`, the header once scrolled, the chat launcher and dropdown list.
- **Focus:** 3px solid `--pink-ink`, 3px offset. Mint on teal surfaces.
- **Breakpoints:** 560, 600, 700, 860, 900, 960, 990, 1180px.

## Components

- **Header:** teal, logo (pink and mint circles plus wordmark) left, Jobs, For Employers, Contact right. Current page has a 3px pink underline. Sticky; once scrolled it shrinks and gains a soft shadow. Below 860px the nav folds behind a menu button. No Sign up button.
- **Page hero:** teal band. Optional small mint line inside the h1, then the h1, then a lede. No decoration.
- **Search bar:** white tray, two mint-soft fields with icons, pink "Find jobs" button. Wraps on small screens, button full width below 560px.
- **Quick links:** mint underlined text links under the search bar.
- **Pinned note:** cream, 4px radius, rotated 2deg (1deg on phones), strip of tape across the top, soft shadow. On the homepage a hand-written pink note with an arrow points at it from 1180px.
- **Ticket (job card):** white, 1.5px outline, 10px radius, 20px padding. Reference and sector, optional hand-written note top right, title (the whole ticket is the link), anonymous company, pay pushed to the bottom, meta line ("London · Permanent · Hybrid", Remote shown once), optional closing date. Day rates have a dashed outline. Hover: mint-soft and a 3px lift.
- **Buttons:** flat, 10px radius, pink (primary), teal, white, mint. Hover lifts 2px.
- **Text links:** weight 800, underline offset 5px ("All 24 live roles", "6 live roles", "Read the brief").
- **Portraits:** flat drawn heads and shoulders on a coloured square, shown round (`affinity_recruitment_portrait()`), one per consultant plus the client. Decorative.
- **Map:** hand-drawn sketch of the streets from Old Street to Fennimore Yard, 1.5px outline, 10px radius. Decorative; the address is always written out beside it.
- **Filter panel (Jobs):** teal, 10px radius, teal-2 boxes, chips with an 8px radius (teal, pink when on), custom dropdown, two-handle salary slider.
- **Forms:** white card with a 1.5px outline; cream inputs with the same outline; pink submit. Submitting shows a pink-soft demo notice: nothing is sent.

## Homepage section order

1. Header
2. **Hero** (C): small line and h1 with pink words, lede, search, quick links; the pinned job on the right (reference from the fields, newest job if missing)
3. **New this week** (C): six newest jobs after the pinned one, as tickets spanning 5, 4, 3 / 3, 4, 5 of 12 columns from 900px. The one closing soonest is pink with "closes {date}". Link "All {count} live roles" uses the live count.
4. **Numbers** (C): white band, big "19 days", three ruled figures in pink-ink, a short quote. Figures count up.
5. **Who you'll talk to** (from preview B): five consultants with portrait, sector, name, specialism, extension and a "{count} live roles" link to the jobs page filtered by their sector. Counts are the published jobs in each sector. The founder's signature sits under the intro. Each consultant has an anchor, `#consultant-{sector}`, that job pages link to.
6. **Testimonial** (B): the For Employers testimonial with the client's portrait, "Placed by Daniel Osei."
7. **Our process** (B): teal band, four steps with "when" labels (Day 1, Days 2 to 5, Week 2, Offer then 3 months), split by dashed rules.
8. **Come and see us** (B): address, directions and hours from the Contact page fields beside the map.
9. **Closing cards** (C): "Looking for your next role?" and "Got a role to fill?" split by a dashed pink rule.
10. Footer

The short Priya Lambert quote in the numbers band (C) and the full testimonial (B) are the same client; both are kept.

## Jobs page

- Hero with "Live roles" as the small line.
- **Filters (left column, 300px, from 990px):** keyword, sector, location (custom dropdown), contract type, work style, salary slider, "Show X jobs" and "Clear filters". On smaller screens the panel collapses behind a Filters button with the live count.
- **Results bar:** live count ("Showing 6 of 24 live roles") and sort: Newest first, Highest salary, Lowest salary, Closing soonest.
- **Grid:** tickets with their closing date, 1 column, 2 from 700px.
- All filtering, search and sorting is client-side vanilla JS over the loaded jobs. URL parameters read on load: `q`, `where`, `sector[]` or `sector`, `location`, `contract_type[]`, `work_style[]` or `work_style`, `salary_min`, `salary_max`; the page writes `sort` and keeps the URL in sync. `where` becomes the location when it names one, otherwise it joins the keyword.
- Salary filtering uses yearly figures: day rate x 220, hourly rate x 1650. Tickets always show the original pay.

## Single job page

1. Hero: back link, reference and sector as the small line, title, company, pay.
2. Key facts in one outlined strip split by dashed rules: sector, location, contract type, work style (unless it repeats the location), closing date, reference.
3. The role, then what you'll do, need and get as tick lists.
4. **Your consultant for this role:** the sector's consultant with portrait, extension, a link to their card on the homepage and a link to their live roles.
5. Apply form with the demo notice.
6. Desktop: a taped pinned note beside the content (title, pay, closing date, Apply now), sticky. Mobile: a fixed bottom bar with pay and Apply now.
7. Similar roles: up to three tickets from the same sector.

## For Employers page

Hero with Start a brief; figures in a white band (count up); "Who we recruit for" area cards, each naming its consultant and live roles; the process as the staggered dotted timeline on teal (alternating above and below the line from 768px, vertical on phones); the testimonial with portrait; "What makes us different" (pink-soft) and Fees (mint-soft) panels; closing call to action on a teal band.

## Contact page

Hero; the contact form in a white card; a teal details column with office address, directions and the sketch map, phone, emails and opening hours. Phone and email are plain text, never links, because the details are fictional.

## Motion

Scroll reveal on sections and cards below the fold, figure count-up, ticket and card hover, sticky header, chat launcher rising above the copyright bar. All of it is off with reduced motion, and nothing depends on it.

## Scope

- Pages: Home, Jobs, Single Job, For Employers, Contact. Nothing else.
- No logins, accounts, modals or saved jobs.
