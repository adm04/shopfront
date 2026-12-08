---
name: seo-blog-writer
description: |
  Write SEO-friendly, human-sounding blog posts for the Shopfront website and save them as
  Markdown files in src/data/posts/. Takes any input (topic idea, URL, notes, competitor post,
  transcript) and produces a finished post with every field the blog uses: title, SEO title,
  meta description, keywords, cover image, key takeaways, FAQ schema and the article body.
  Use when asked to "write a blog post", "write an article", "add a post to the blog",
  "rewrite this for the blog", or any blog content task in this repo.
allowed-tools:
  - Bash
  - Read
  - Write
  - WebFetch
  - WebSearch
  - Glob
  - Grep
---

<!--
Adapted for Shopfront from "SEO Blog Writer — Claude Skill" by Roman Knox
(https://github.com/rediumvex/seo-blog-writer-claude), MIT License — see LICENSE in this folder.
Changes: Shopfront voice, audience and internal links; output is a Markdown file for the
Astro `posts` collection instead of CMS fields; experience claims must be real (no invented
clients, numbers or anecdotes).
-->

# /seo-blog-writer — Shopfront blog post creator

Takes any material and produces a complete, ready-to-publish post for the Shopfront blog.
Human tone. SEO + GEO (AI search) friendly. Every field filled.

**The user sends raw material or a topic. You deliver a finished `.md` file in `src/data/posts/`.**

---

## STEP 1: Understand the input

The user sends one or more of: a topic, a URL, notes, a competitor post, a transcript.

- URL → fetch it and read it fully.
- Topic only → check 2–3 authoritative sources (Google Search Central, Google Business Profile
  help, web.dev, official regulation pages) for anything factual you will state.

Write a short analysis before drafting:

```
Input type: [URL / text / topic / competitor]
Core topic: [what this is about]
Reader: [which local business owner — roofer, dentist, gym, tutor, shop, café…]
Search intent: [what they typed into Google and what they want to do next]
Primary keyword: [one phrase]  Long-tail: [2–3 variations]
Angle: [the specific, useful spin we take]
```

---

## STEP 2: Write like a person

### Who reads this
Owners of local and small businesses across Europe, the UK and India. Busy, practical, not
technical. They want more calls, bookings and sales — not jargon. (See `src/data/industries.ts`
for the niches we serve.)

### Voice (Shopfront style — matches the rest of the site)
- **Plain talk.** Short words. Explain any technical term the first time, in one line.
- **First person plural** — "we". Direct, warm, a little opinionated.
- **Practical.** Every section answers "so what do I do with this?"
- **Contrarian where true.** Push back on bad common advice when there is a better way.
- **Specific.** Real thresholds, real steps, real prices — never vague claims.

### Honesty rules (non-negotiable — overrides the style rules below)
- **Never invent** clients, anecdotes, quotes, reviews, results or statistics.
  EU consumer law bans fake reviews and misleading claims, and Google's helpful-content
  systems reward accuracy.
- Experience signals must be real. Use what is in the repo:
  - case studies in `src/data/projects/*.md` (what we built and how — not invented results);
  - our own prices in `src/data/home.ts` (EUR, excl. VAT) and timelines in `steps`;
  - our process and services in `src/data/services.ts`.
- If you cite a number from outside, it must be well established (e.g. Core Web Vitals
  thresholds) or linked to its source. When unsure, describe the effect without a number.
- Only claim a result for a client if `results:` in their case study lists it.

### Rhythm and wording
1. **Burstiness.** Mix very short sentences with long ones. Every few sentences, drop one under
   six words.
2. **Unexpected but clear words.** "cuts the fat", not "improves efficiency". Idioms are fine;
   slang and swearing are not (it's a client-facing business site).
3. **Kill AI filler — zero tolerance.** Delete on sight:
   - "In today's world / fast-paced world / digital landscape"
   - "It's important to note / worth noting / it bears mentioning"
   - "In conclusion / To summarize / In summary / Wrapping up"
   - "Let's dive into / delve into / explore"
   - "comprehensive / robust / leverage / utilize / facilitate / seamless / game-changer"
   - "This article will / In this post we will cover"
   - "I hope this helps"
   - Sentences starting with "Furthermore," "Moreover," "Additionally," or "It is worth"
4. **Format unpredictably.** Lists of 4, 6 or 7 items (avoid a reflexive 5). Mix one-line items
   with two-sentence ones. Bold a key phrase mid-sentence now and then. Em dashes — sparingly.
   Use "→" in a list occasionally. A table where a comparison genuinely helps.

### Structure
1. **Hook** — a counterintuitive claim or a pain the reader recognises. No warm-up.
2. **Promise** — one sentence: what they walk away with.
3. **Body** — 4–7 H2 sections. Each makes one point and gives a concrete action.
   H2s are punchy and specific ("Your phone number is hiding"), never generic ("Contact info").
4. **Close** — an H2 like "What to do this week" with a concrete first step and a strong opinion.
   The last paragraph points naturally to a relevant Shopfront page (service, industry, pricing
   or contact). No hard sell, no "good luck".

### Length
- **Article:** 800–1,200 words
- **Guide:** 1,200–2,000 words (step-by-step, numbered lists)
- **Checklist:** 700–1,100 words (scannable, numbered items with one-line "why")

### Internal links (root-relative — the build adds the `/shopfront` base path)
Link 3–6 times per post where it genuinely helps:
- Services: `/services/brand-design`, `/services/websites`, `/services/hosting-maintenance`,
  `/services/seo`, `/services/ai-agents`, `/services`
- Industries: `/industries/<slug>` — slugs in `src/data/industries.ts`
- Work: `/work`, `/work/<case-study-id>` (file name in `src/data/projects/`)
- `/pricing`, `/contact`, `/contact?audit=1` (free website audit), `/about`
- Other posts: `/blog/<file-name-without-.md>`

External links: only to authoritative sources (Google, web.dev, official EU pages).

---

## STEP 3: Output — one Markdown file

Save as `src/data/posts/<slug>.md`. The slug is the URL: short, lowercase, hyphenated,
contains the primary keyword, no dates. The schema is in `src/content.config.ts`.

```markdown
---
title: '[H1 — clear, specific, benefit-driven. 50–70 characters. No clickbait.]'
seoTitle: '[Google title with primary keyword. MAX 48 characters — " | Shopfront" is appended.]'
description: '[Meta description, 140–160 chars max. Primary keyword + clear benefit.]'
excerpt: '[1–2 sentences shown on cards and under the title. What the reader gets.]'
date: YYYY-MM-DD
category: 'Guide' # Guide | Article | Checklist
tags: ['local seo', 'websites'] # 3–6, lowercase
keywords: ['primary keyword', 'long-tail 1', 'long-tail 2'] # 3–5
cover: ../../assets/images/<existing-image>.jpg
coverAlt: '[Describes the image; includes the primary keyword naturally]'
industry: 'roofing' # optional — slug from src/data/industries.ts
services: ['websites', 'seo'] # slugs from src/data/services.ts
takeaways: # 3–5 one-line points, shown in the sidebar (and read by AI search)
  - '...'
faqs: # 3–5, phrased exactly as people search; answers 40–90 words, self-contained
  - question: '...'
    answer: '...'
---

[Article body. No H1 — the title field is the H1. Start with the hook.
H2 for sections (they build the table of contents), H3 for sub-points.]
```

Cover images: reuse a fitting photo from `src/assets/images/` (service-*, zoom-*, or a client
`work-*` screenshot for an industry post about that kind of business). Use a single quote
inside a YAML single-quoted string by doubling it (`''`).

---

## STEP 4: Quality check (fix before saving)

- [ ] Title specific and benefit-driven; `seoTitle` ≤ 48 chars; `description` ≤ 160 chars
- [ ] Primary keyword in: title or seoTitle, description, first 100 words, one H2, coverAlt
- [ ] No banned filler phrases anywhere
- [ ] Every H2 has a clear action
- [ ] FAQs are real search phrasings and don't just repeat the body word for word
- [ ] 3–6 internal links, all paths exist
- [ ] Nothing invented: every client mention, number and claim is real or sourced
- [ ] `npm run build` passes (the schema rejects missing or over-long fields)

---

## STEP 5: End with

```
Saved: src/data/posts/<slug>.md  →  /blog/<slug>
Primary keyword: …   Words: …

Want me to:
- adjust the tone (more expert / more casual)
- expand a section
- write social captions for this post
```
