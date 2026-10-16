# Affinity Talent chat Worker

Cloudflare Worker behind the chat widget on the Affinity Talent demo site. Runs on the Workers Free plan.

## How it works

- `POST /chat` with `{ "messages": [{ "role": "user", "content": "..." }] }` returns `{ "reply": "..." }`.
- **Job searches** ("find me a remote role", "any data jobs in London?") are matched in code (`src/match.js`) and answered from `jobs.json`, so titles, salaries and links are always exact and use no Neurons.
- **Everything else** (employer questions, how applying works, follow-ups) goes to Workers AI (`@cf/meta/llama-3.1-8b-instruct-fp8`) with `content/chatbot-knowledge.md` as its facts. Replies are cleaned so they only link to real pages on the site.
- **Jobs data** is fetched from the calling site at `/wp-content/uploads/affinity-talent/jobs.json` and cached for five minutes. WordPress rewrites that file whenever a job is saved. If the site cannot be reached (for example the local `.local` site), the copy bundled at deploy time is used.
- **Limits** live in one SQLite Durable Object (`src/limiter.js`): 12 messages per 10 minutes and 40 a day per visitor (held in memory only, keyed by a hashed IP), and 180 model replies a day across everyone, which keeps well inside the free 10,000 Neurons. Job searches do not count towards the daily model cap.
- Nothing about conversations is stored.

## Settings

Everything is in `wrangler.jsonc` under `vars`, including `ALLOWED_ORIGINS` (comma-separated, `*.` for subdomains). Change `affinity-talent` there to the real Cloudflare Pages project name when the site goes live.

## Deploy

```
npm install
npx wrangler login
npm run deploy
```

`npm run deploy` first runs `scripts/sync-data.mjs`, which bundles the chatbot knowledge and a fallback copy of `jobs.json` into `src/generated-data.js`.
