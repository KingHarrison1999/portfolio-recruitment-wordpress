# Maison Vivienne: project context

## Project
- Marketing site for Maison Vivienne, a fictional boutique hotel in Bordeaux.
- Portfolio piece aimed at UK web agencies.
- Custom theme built from scratch. No page builders, no starter themes, no CSS frameworks.

## Pages
- Home
- Rooms (listing)
- Single Room
- About/Amenities
- Contact

## Content model
- Rooms are a custom post type registered in the theme.
- Uses the FREE Advanced Custom Fields plugin only. Do not use Pro-only features: Repeater, Flexible Content, Gallery, Options Pages, or ACF Blocks. For multiple images, use several separate image fields.
- Register all ACF field groups in PHP (`acf_add_local_field_group`) inside `/inc` so they are version controlled.

## Static export
- The finished site will be exported to static HTML with the Simply Static plugin.
- Nothing on the front end may depend on PHP at runtime: no server-side form handling, no admin-ajax, no WordPress search.

## Chatbot
- An AI chatbot will be added later as a JavaScript widget calling a separate Cloudflare Worker. Do not build it yet.

## Content and references
- Copy lives in `/content`.
- Layout reference screenshots live in `/reference` and are for layout only: never copy their text, images or branding.

## Writing style
- Natural UK English.
- No em dashes.

## Git
- Run commands from the project root as separate simple commands.
- Never prefix with `cd` or chain with `&&`.
