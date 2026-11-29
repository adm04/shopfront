# Shopfront

Website for **Shopfront** — brand design, websites, hosting, SEO, and AI agents for local and small businesses.

**Live site:** [adm04.github.io/shopfront](https://adm04.github.io/shopfront/)

## Tech Stack

- **Framework:** [Astro](https://astro.build/)
- **Styling:** [Tailwind CSS v4](https://tailwindcss.com/)
- **Animations & Smooth Scroll:** [GSAP](https://gsap.com/) & [Lenis](https://lenis.darkroom.engineering/)
- **Language:** TypeScript (strict)
- **SEO:** `@astrojs/sitemap`, structured JSON-LD (`Organization` & `Service`), and `robots.txt`

## Prerequisites

- **Node.js:** `>= 22.12.0` (see `engines` in `package.json`)

## Getting Started

```bash
npm install
npm run dev
```

The dev server starts at `http://localhost:4321/shopfront/`.

## Commands

| Command           | Action                                         |
| ----------------- | ---------------------------------------------- |
| `npm install`     | Install dependencies                           |
| `npm run dev`     | Start local dev server                         |
| `npm run check`   | Type-check `.astro` and `.ts` files            |
| `npm run build`   | Build static production output to `./dist/`    |
| `npm run preview` | Preview the production build locally           |

## Project Structure

```text
├── .github/workflows/
│   └── deploy.yml          # GitHub Pages build & deploy workflow
├── public/                 # Static assets (favicons, manifest, hero video)
├── src/
│   ├── assets/             # Local fonts & optimized images
│   ├── components/         # Layout, section, and UI components
│   ├── data/               # Site copy, navigation, services, industries, case studies
│   ├── layouts/            # Base page layout
│   ├── pages/              # File-based routes (/, /services, /industries, /work, /pricing, /about, /contact, /privacy)
│   ├── scripts/            # Client-side interactions (animations, cursor, contact form)
│   └── utils/              # Helpers (SEO metadata, class merging, base-path URLs)
└── astro.config.mjs        # Astro site, base path, font, and Vite config
```

## Editing Content

| What                          | Where                      |
| ----------------------------- | -------------------------- |
| Homepage copy, packages, FAQ  | `src/data/home.ts`         |
| Industries (one per niche)    | `src/data/industries.ts`   |
| Services                      | `src/data/services.ts`     |
| Case studies                  | `src/data/projects/*.md`   |
| Other pages (About, Work)     | `src/data/pages.ts`        |
| Email, city, nav, socials     | `src/data/site.ts`         |
| Site URL & base path          | `astro.config.mjs`         |

- **Adding an industry:** Add an entry to `src/data/industries.ts`. Its detail page, navigation link, homepage card, and contact form option are generated automatically.
- **Placeholders:** Template placeholders are wrapped in `[brackets]`. Search for `[` across `src/` to find and replace them.
- **Contact form:** Submissions open the visitor's mail client via `mailto:`. To post to a form backend instead, update `src/scripts/contact-form.ts`.
- **Internal links:** Use `withBase()` from `src/utils/url.ts` for root-relative paths so routes and public assets respect Astro's `base` path.

## Deployment

Pushing to `main` triggers [.github/workflows/deploy.yml](.github/workflows/deploy.yml), which installs dependencies, runs `npm run build`, and deploys `./dist` to GitHub Pages.

If you move the site to a custom domain, update `site` and remove `base` in `astro.config.mjs`.

## Image credits

Homepage, scroll-section and service photos are from [Unsplash](https://unsplash.com) (free under the Unsplash License), by
Per Lööv, Kelly Sikkema, Hal Gatewood, Lucas George Wendt, Christina @ wocintechchat.com, UX Indonesia, Vitaly Gariev,
Amper, Tyler, Solen Feyissa and Aideal Hwa.
