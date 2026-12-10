// Page text. Content comes from src/data/content/*.json (filled from WordPress at build time).
import aboutData from './content/about.json';
import servicesData from './content/services-page.json';
import workData from './content/work-page.json';
import pricingData from './content/pricing-page.json';
import blogData from './content/blog-page.json';
import contactData from './content/contact-page.json';
import privacyData from './content/privacy-page.json';
import industriesData from './content/industries-page.json';
import { EMAIL, fill } from './site';

type Hero = { tag: string; meta: string; line1: string; line2: string; intro: string };
const hero = (h: Hero) => ({ tag: h.tag, meta: h.meta, lines: [h.line1, h.line2] as [string, string], intro: fill(h.intro, { email: EMAIL }) });
const withHero = <T extends { hero: Hero }>(p: T): Omit<T, 'hero'> & { hero: ReturnType<typeof hero> } => ({ ...p, hero: hero(p.hero) });

export const about = withHero(aboutData);
export const servicesPage = withHero(servicesData);
export const workPage = withHero(workData);
export const pricingPage = withHero(pricingData);
export const blogPage = withHero(blogData);
export const contactPage = withHero(contactData);
export const industriesPage = industriesData;
export const privacy = {
  ...withHero(privacyData),
  clauses: (privacyData.clauses as { title: string; text: string }[]).map((c) => ({ title: c.title, text: fill(c.text, { email: EMAIL }) })),
};
