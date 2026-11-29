# Shopfront

Website for Shopfront: brand design, websites, hosting, SEO and AI agents for local and small businesses.

Built with Astro, Tailwind CSS, GSAP and Lenis.

## Commands

| Command           | Action                              |
| ----------------- | ----------------------------------- |
| `npm install`     | Install dependencies                |
| `npm run dev`     | Dev server at `localhost:4321`      |
| `npm run build`   | Production build to `./dist/`       |
| `npm run preview` | Preview the build                   |
| `npm run check`   | Type-check `.astro` and `.ts` files |

## Editing content

| What                         | Where                       |
| ---------------------------- | --------------------------- |
| Homepage copy, packages, FAQ | `src/data/home.ts`          |
| Industries (one per niche)   | `src/data/industries.ts`    |
| Services                     | `src/data/services.ts`      |
| Case studies                 | `src/data/projects/*.md`    |
| Other pages                  | `src/data/pages.ts`         |
| Email, city, nav, socials    | `src/data/site.ts`          |
| Domain                       | `astro.config.mjs` (`site`) |

To add an industry, add an entry to `src/data/industries.ts`. Its page, nav link, homepage card and contact form option are created from it.

Every placeholder is wrapped in `[brackets]`. Search for `[` to find them.

The contact form opens the visitor's mail app with the enquiry filled in. To post to a form service instead, replace the `mailto:` step in `src/scripts/contact-form.ts`.
