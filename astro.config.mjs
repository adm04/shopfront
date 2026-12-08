// @ts-check
import { defineConfig, fontProviders } from 'astro/config';
import sitemap from '@astrojs/sitemap';
import { satteri } from '@astrojs/markdown-satteri';
import tailwindcss from '@tailwindcss/vite';

const BASE = '/shopfront';

// Markdown links are written root-relative ("/pricing"). Prefix the base path, and open external links in a new tab.
/** @type {NonNullable<import('@astrojs/markdown-satteri').SatteriProcessorOptions['hastPlugins']>[number]} */
const linkPlugin = () => ({
  name: 'base-links',
  element: {
    filter: ['a'],
    visit(node, ctx) {
      const href = node.properties?.href;
      if (typeof href !== 'string') return;
      if (href.startsWith('/') && !href.startsWith('//') && !href.startsWith(`${BASE}/`)) ctx.setProperty(node, 'href', BASE + href);
      else if (/^https?:/.test(href)) {
        ctx.setProperty(node, 'target', '_blank');
        ctx.setProperty(node, 'rel', 'noopener');
      }
    },
  },
});

export default defineConfig({
  site: 'https://adm04.github.io',
  base: BASE,

  markdown: {
    processor: satteri({ hastPlugins: [linkPlugin] }),
  },

  integrations: [sitemap()],

  image: {
    responsiveStyles: false,
  },

  fonts: [
    {
      provider: fontProviders.local(),
      name: 'Geist',
      cssVariable: '--font-geist-face',
      fallbacks: ['ui-sans-serif', 'system-ui', 'sans-serif'],
      options: {
        variants: [{ src: ['./src/assets/fonts/Geist-Variable.woff2'], weight: '100 900', style: 'normal' }],
      },
    },
  ],

  vite: {
    plugins: [tailwindcss()],
  },
});
