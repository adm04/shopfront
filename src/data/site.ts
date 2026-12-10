// Site settings. Content comes from src/data/content/settings.json (filled from WordPress at build time).
import settings from './content/settings.json';
import { industries } from './industries';
import { SERVICE_LINKS } from './services';
import { withBase } from '@/utils/url';

type Link = { label: string; url: string };

export const site = settings;
export const EMAIL = settings.general.email;
export const CITY = settings.general.city;
// Must be a valid IANA time zone name.
export const TIME_ZONE = settings.general.timeZone;

const INDUSTRY_LINKS = industries.map((i) => ({ label: i.name, href: withBase(`/industries/${i.slug}`) }));
const children = (url: string) => (url === '/services' ? SERVICE_LINKS : url === '/#industries' ? INDUSTRY_LINKS : undefined);

export const NAV_LINKS: { label: string; href: string; children?: { label: string; href: string }[] }[] = (settings.nav as Link[]).map((l) => ({
  label: l.label,
  href: withBase(l.url),
  children: children(l.url),
}));
export const FOOTER_LINKS = (settings.footerLinks as Link[]).map((l) => ({ label: l.label, href: withBase(l.url) }));
export const SOCIAL_LINKS = (settings.socials as Link[]).map((l) => ({ label: l.label, href: l.url }));

// Replaces {name}-style placeholders in editable text.
export const fill = (text: string, vars: Record<string, string>) => text.replace(/\{(\w+)\}/g, (m, k: string) => vars[k] ?? m);
