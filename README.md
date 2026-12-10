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

Everything on the site is editable in WordPress (see below). Without WordPress, edit the files directly:

| What                                           | Where                                   |
| ---------------------------------------------- | --------------------------------------- |
| Site name, email, menus, footer, form, 404     | `src/data/content/settings.json`        |
| Home page text and photos                      | `src/data/content/home.json`            |
| About, Services, Work, Pricing, Blog, Contact, Privacy, industry page text | `src/data/content/*-page.json`, `about.json` |
| Services, industries, testimonials, packages   | `src/data/content/services.json`, `industries.json`, `testimonials.json`, `plans.json` |
| Blog posts                                     | `src/data/posts/*.md`                   |
| Case studies                                   | `src/data/projects/*.md`                |
| Site URL & base path                           | `astro.config.mjs`                      |

Images in the JSON files are paths under `src/assets/`, e.g. `images/hero.jpg`.

- **Adding an industry or service:** its page, menu link, home page card and contact form option are generated automatically.
- **Placeholders:** Template placeholders are wrapped in `[brackets]`. Search for `[` across `src/` to find and replace them.
- **Contact form:** Submissions open the visitor's mail client via `mailto:`. To post to a form backend instead, update `src/scripts/contact-form.ts`.
- **Internal links:** Use `withBase()` from `src/utils/url.ts` for root-relative paths so routes and public assets respect Astro's `base` path.

## WordPress

All content is edited in WordPress; the website itself stays on GitHub Pages. Before each build, `scripts/wp-sync.mjs` pulls everything published in WordPress into `src/data/` and downloads images into `src/assets/wp/`. If `WP_URL` is not set, or a part has nothing published in WordPress yet, the files in the repo are used for that part.

`scripts/wp-schema.mjs` defines every editable field. After changing it, run `npm run wp:fields` and import `wordpress/acf-fields.json` into ACF again.

### One-time setup

1. **WordPress site** (a paid WordPress.com plan, or any host). Settings → Reading: turn on "Discourage search engines".
2. **Plugins:** Advanced Custom Fields (free) and Code Snippets.
3. **Snippet:** Snippets → Add New, paste `wordpress/shopfront.php`, choose "Run snippet everywhere", activate. This adds the menus Services, Industries, Case Studies, Testimonials, Packages and Site content, and rebuilds the site when you publish (fill in the GitHub token first: fine-grained, this repo only, "Actions: Read and write").
4. **Fields:** ACF → Tools → Import → upload `wordpress/acf-fields.json`.
5. **GitHub settings** (Settings → Secrets and variables → Actions):
   - Variable `WP_URL`, e.g. `https://yoursite.wordpress.com`
   - Secrets `WP_USER` and `WP_APP_PASSWORD` (WordPress: Users → Profile → Application Passwords). Only needed for step 6.
6. **Copy the current content in:** Actions → "Copy content into WordPress" → Run workflow. Anything already in WordPress is skipped.

### Where things are in WordPress

| On the website | In WordPress |
| --- | --- |
| Site name, email, menus, footer, buttons, contact form, 404 | Site content → Site settings |
| Each page's text and photos | Site content → Home page, About page, Services page, … |
| Services, industries, testimonials, packages | Their own menus. "Order" (Page attributes) sets the order |
| Blog posts | Posts. Featured image = cover. Extra fields under the editor |
| Case studies | Case Studies. Featured image = cover |

Lists such as FAQs or steps have numbered boxes (FAQ 1, FAQ 2, …). Empty boxes are left out. A field never saved in WordPress keeps the text from the repo.

Changes go live 1 to 2 minutes after you publish. A nightly rebuild runs as well. Run `WP_URL=https://… npm run wp:sync` to pull WordPress content locally.

## Deployment

Pushing to `main` triggers [.github/workflows/deploy.yml](.github/workflows/deploy.yml), which installs dependencies, runs `npm run build`, and deploys `./dist` to GitHub Pages.

If you move the site to a custom domain, update `site` and remove `base` in `astro.config.mjs`.

## Image credits

Homepage, scroll-section and service photos are from [Unsplash](https://unsplash.com) (free under the Unsplash License), by
Per Lööv, Kelly Sikkema, Hal Gatewood, Lucas George Wendt, Christina @ wocintechchat.com, UX Indonesia, Vitaly Gariev,
Amper, Tyler, Solen Feyissa and Aideal Hwa.
