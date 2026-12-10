import { withBase } from './url';
import { site } from '@/data/site';

export const SITE_URL = import.meta.env.SITE ?? 'https://www.example.com';
export const SITE_NAME = site.general.siteName;
export const DEFAULT_TITLE = site.general.seoTitle;
export const DEFAULT_DESCRIPTION = site.general.seoDescription;
export const DEFAULT_IMAGE = '/og-image.jpg';

export interface PageMeta {
  title: string;
  description: string;
  canonical: string;
  image: string;
  noindex: boolean;
}

const absolute = (path: string) => new URL(withBase(path), SITE_URL).href;

export function pageMeta(
  options: { title?: string; description?: string; path?: string; image?: string; noindex?: boolean } = {},
): PageMeta {
  return {
    title: options.title ? `${options.title} | ${SITE_NAME}` : DEFAULT_TITLE,
    description: options.description ?? DEFAULT_DESCRIPTION,
    canonical: absolute(options.path ?? '/'),
    image: absolute(options.image ?? DEFAULT_IMAGE),
    noindex: options.noindex ?? false,
  };
}
