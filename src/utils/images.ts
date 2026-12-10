import type { ImageMetadata } from 'astro';

// Images referenced from src/data/content/*.json by their path under src/assets, e.g. "images/hero.jpg".
const all = import.meta.glob<ImageMetadata>('/src/assets/**/*.{jpg,jpeg,png,webp,avif,gif}', { eager: true, import: 'default' });

export function img(path: string): ImageMetadata {
  const found = all[`/src/assets/${path}`];
  if (!found) throw new Error(`Image not found: src/assets/${path}`);
  return found;
}
