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

const posts = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/data/posts' }),
  schema: ({ image }) =>
    z.object({
      title: z.string().max(80),
      // Shown in the browser tab and Google. " | Shopfront" is added, so keep this to 48 characters.
      seoTitle: z.string().max(48),
      description: z.string().max(160),
      excerpt: z.string(),
      date: z.coerce.date(),
      updated: z.coerce.date().optional(),
      category: z.enum(['Guide', 'Article', 'Checklist']),
      tags: z.array(z.string()).min(1),
      keywords: z.array(z.string()).min(1).max(5),
      cover: image(),
      coverAlt: z.string(),
      // Slugs from src/data/industries.ts and src/data/services.ts, used for related links.
      industry: z.string().optional(),
      services: z.array(z.string()).default([]),
      takeaways: z.array(z.string()).max(6).default([]),
      faqs: z.array(z.object({ question: z.string(), answer: z.string() })).max(5).default([]),
      draft: z.boolean().default(false),
    }),
});

export const collections = { projects, posts };
