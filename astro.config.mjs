// @ts-check
import { defineConfig, fontProviders } from 'astro/config';
import sitemap from '@astrojs/sitemap';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
  site: 'https://adm04.github.io',
  base: '/shopfront',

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
