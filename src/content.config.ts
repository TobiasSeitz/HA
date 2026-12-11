import { defineCollection, z } from 'astro:content';
import { glob } from 'astro/loaders';

const werkstatttagebuch = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/werkstatttagebuch' }),
  schema: z.object({
    title: z.string(),
    date: z.string(),
    cover: z.string().optional(),
    excerpt: z.string().optional(),
  }),
});

export const collections = { werkstatttagebuch };
