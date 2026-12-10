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

On WordPress, everything is edited there (see WordPress theme below). In this repo, the content lives in these files:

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

## WordPress theme

The whole site is also available as a WordPress theme, in `wordpress/theme/shopfront/`. It renders the same HTML, CSS and animations as the Astro site, and every text, image, service, industry, testimonial, package, case study and blog post is editable in WordPress.

### Install

1. A WordPress site that can upload themes and plugins (on WordPress.com: any paid plan).
2. Plugins → Add New: install and activate **Advanced Custom Fields** (free). It provides the editing screens.
3. Appearance → Themes → Add New → Upload Theme: upload `shopfront-theme.zip` (built by `npm run theme`), then activate it.
4. Appearance → **Shopfront import** → Import content. It adds all current content and images (about 20 seconds) and sets blog addresses to `/blog/post-name/`.

### Where things are in WordPress

| On the website | In WordPress |
| --- | --- |
| Site name, email, menus, footer, buttons, contact form, 404 | Site content → Site settings |
| Each page's text and photos | Site content → Home page, About page, Services page, … |
| Services, industries, testimonials, packages | Their own menus. "Order" (Page attributes) sets the order |
| Blog posts | Posts. Featured image = cover. Extra fields under the editor |
| Case studies | Case Studies. Featured image = cover |

Lists such as FAQs or steps have numbered boxes (FAQ 1, FAQ 2, …); empty boxes are left out. The site still works if ACF is switched off; only the editing screens go away.

### Changing the theme's code

`npm run theme` rebuilds the theme's generated parts (`assets/`, `data/`, `import/`) from the Astro site and writes `wordpress/shopfront-theme.zip`. The PHP templates in `wordpress/theme/shopfront/` mirror the Astro components. Field definitions are in `scripts/wp-schema.mjs`.

### Headless mode (optional)

Instead of the theme, the Astro site can keep running on GitHub Pages and pull content from WordPress at build time (`scripts/wp-sync.mjs`, switched on by the `WP_URL` repository variable). Not needed when the theme is used.

## Deployment

Pushing to `main` triggers [.github/workflows/deploy.yml](.github/workflows/deploy.yml), which installs dependencies, runs `npm run build`, and deploys `./dist` to GitHub Pages.

If you move the site to a custom domain, update `site` and remove `base` in `astro.config.mjs`.

## Image credits

Homepage, scroll-section and service photos are from [Unsplash](https://unsplash.com) (free under the Unsplash License), by
Per Lööv, Kelly Sikkema, Hal Gatewood, Lucas George Wendt, Christina @ wocintechchat.com, UX Indonesia, Vitaly Gariev,
Amper, Tyler, Solen Feyissa and Aideal Hwa.
