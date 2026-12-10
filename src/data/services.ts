// Services. Content comes from src/data/content/services.json (filled from WordPress at build time).
import data from './content/services.json';
import { img } from '@/utils/images';
import { withBase } from '@/utils/url';

export type ServiceSlug = string;

export const services = data.map((s) => ({ ...s, image: img(s.image), faqs: s.faqs as { question: string; answer: string }[] }));

export const SERVICE_LINKS = services.map((s) => ({ label: s.title, href: withBase(`/services/${s.slug}`) }));
