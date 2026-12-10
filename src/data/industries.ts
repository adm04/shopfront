// Industries. Content comes from src/data/content/industries.json (filled from WordPress at build time).
// Each one gets a page, a nav link, a home page card and a contact form option.
import data from './content/industries.json';

export const industries = data.map((i) => ({
  ...i,
  hero: { lines: [i.hero.line1, i.hero.line2] as [string, string], intro: i.hero.intro },
  builds: i.builds as { title: string; text: string }[],
  faqs: i.faqs as { question: string; answer: string }[],
}));
