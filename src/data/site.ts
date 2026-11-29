import { industries } from './industries';
import { SERVICE_LINKS } from './services';
import { withBase } from '@/utils/url';

const INDUSTRY_LINKS = industries.map((i) => ({ label: i.name, href: withBase(`/industries/${i.slug}`) }));

export const MARK_RECTS = [
  [6, 2, 16, 4, 'right', 'scaleX', 0],
  [2, 6, 4, 4, 'top', 'scaleY', 1],
  [6, 10, 12, 4, 'left', 'scaleX', 1],
  [18, 14, 4, 4, 'top', 'scaleY', 2],
  [2, 18, 16, 4, 'right', 'scaleX', 2],
] as const;

export const EMAIL = '[hello@yourdomain.com]';

export const CITY = '[City]';
// [Your time zone]: must be a valid IANA name, e.g. 'America/New_York' or 'Asia/Kolkata'.
export const TIME_ZONE = 'UTC';

export const NAV_LINKS: { label: string; href: string; children?: { label: string; href: string }[] }[] = [
  { label: 'Home', href: withBase('/') },
  { label: 'Services', href: withBase('/services'), children: SERVICE_LINKS },
  { label: 'Industries', href: withBase('/#industries'), children: INDUSTRY_LINKS },
  { label: 'Work', href: withBase('/work') },
  { label: 'Pricing', href: withBase('/pricing') },
  { label: 'Contact', href: withBase('/contact') },
];

export const FOOTER_LINKS = [
  { label: 'Services', href: withBase('/services') },
  { label: 'Industries', href: withBase('/#industries') },
  { label: 'Work', href: withBase('/work') },
  { label: 'Pricing', href: withBase('/pricing') },
  { label: 'About', href: withBase('/about') },
  { label: 'Contact', href: withBase('/contact') },
];

export const SOCIAL_LINKS = [
  { label: 'LinkedIn', href: 'https://www.linkedin.com/company/[your-page]' },
  { label: 'Instagram', href: 'https://www.instagram.com/[your-handle]' },
  { label: 'Facebook', href: 'https://www.facebook.com/[your-page]' },
];
