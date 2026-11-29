import { defineCollection } from 'astro:content';
import { z } from 'astro/zod';
import { glob } from 'astro/loaders';

const projects = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/data/projects' }),
  schema: ({ image }) =>
    z.object({
      title: z.string(),
      order: z.number(),
      sector: z.string(),
      year: z.string(),
      summary: z.string(),
      services: z.string(),
      client: z.string(),
      role: z.string(),
      cover: image(),
      coverAlt: z.string(),
      challenge: z.string(),
      approach: z.string(),
      results: z.array(z.object({ value: z.string(), label: z.string() })).length(3),
      gallery: z.array(z.object({ src: image(), alt: z.string() })).length(2),
    }),
});

export const collections = { projects };
