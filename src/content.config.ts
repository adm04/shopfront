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
      // Slug from src/data/industries.ts; links the project to that industry page.
      industry: z.string().optional(),
      location: z.string(),
      url: z.url(),
      year: z.string().optional(),
      summary: z.string(),
      services: z.string(),
      client: z.string(),
      role: z.string(),
      cover: image(),
      coverAlt: z.string(),
      challenge: z.string(),
      approach: z.string(),
      // Only add real, client-approved numbers. Empty lists hide the section.
      results: z.array(z.object({ value: z.string(), label: z.string() })).max(3).default([]),
      gallery: z.array(z.object({ src: image(), alt: z.string() })).max(2).default([]),
    }),
});

export const collections = { projects };
