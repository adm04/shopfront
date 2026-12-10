// Home page. Content comes from src/data/content/*.json (filled from WordPress at build time).
import home from './content/home.json';
import testimonialData from './content/testimonials.json';
import planData from './content/plans.json';
import { img } from '@/utils/images';

export const homeContent = home;

// The photos that swap while the scroll-zoom section opens up.
export const zoomImages = home.zoom.images.map((z) => ({ src: img(z.image), alt: z.alt }));
export const heroMeta = home.hero.meta;
export const hero = { ...home.hero, image: img(home.hero.image) };
export const steps = home.process.steps;

// Only show real quotes the clients approved: EU law bans publishing invented reviews.
export const testimonialsApproved = home.testimonials.show;
export const testimonials = testimonialData;

export const included = home.pricing.included;
// Prices in EUR, excluding VAT.
export const plans = planData;
export const faqs = home.faq.items;
