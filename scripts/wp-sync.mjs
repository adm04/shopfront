// Pulls blog posts and case studies from WordPress into src/data/*/ as Markdown before the build.
// Without WP_URL it does nothing, and the committed Markdown files are used.
import { mkdir, readdir, rm, writeFile } from 'node:fs/promises';
import { existsSync } from 'node:fs';
import path from 'node:path';
import TurndownService from 'turndown';
import { gfm } from 'turndown-plugin-gfm';

const WP_URL = process.env.WP_URL?.replace(/\/+$/, '');
const CASE_STUDY_TYPE = process.env.WP_CASE_STUDY_TYPE || 'case_study';
const IMG_DIR = 'src/assets/wp';
const IMG_REL = '../../assets/wp'; // relative to src/data/posts and src/data/projects

if (!WP_URL) {
  console.log('[wp-sync] WP_URL not set, using the Markdown files in src/data.');
  process.exit(0);
}

const api = (route) => `${WP_URL}/wp-json/wp/v2/${route}`;

async function getAll(route) {
  const items = [];
  for (let page = 1; ; page++) {
    const sep = route.includes('?') ? '&' : '?';
    const res = await fetch(`${api(route)}${sep}per_page=100&page=${page}&_embed=1&acf_format=standard`);
    if (res.status === 400 && page > 1) break;
    if (!res.ok) throw new Error(`[wp-sync] ${route}: HTTP ${res.status}`);
    items.push(...(await res.json()));
    if (page >= Number(res.headers.get('x-wp-totalpages') || 1)) break;
  }
  return items;
}

const entities = { amp: '&', lt: '<', gt: '>', quot: '"', apos: "'", nbsp: ' ', hellip: '…', ndash: '–', mdash: '—', rsquo: '’', lsquo: '‘', rdquo: '”', ldquo: '“' };
const text = (html = '') =>
  html
    .replace(/<[^>]*>/g, '')
    .replace(/&#x([0-9a-f]+);/gi, (_, h) => String.fromCodePoint(parseInt(h, 16)))
    .replace(/&#(\d+);/g, (_, d) => String.fromCodePoint(Number(d)))
    .replace(/&([a-z]+);/gi, (m, n) => entities[n.toLowerCase()] ?? m)
    .trim();
const lines = (v) => (v ? String(v).split(/\r?\n/).map((s) => s.trim()).filter(Boolean) : []);
const fit = (value, max, label, slug) => {
  if (value.length <= max) return value;
  console.warn(`[wp-sync] ${slug}: ${label} is longer than ${max} characters, cut to fit.`);
  return value.slice(0, max - 1).replace(/\s+\S*$/, '') + '…';
};

// Download an image once and return its path relative to the content folders.
const downloaded = new Map();
async function image(url) {
  if (!url) return undefined;
  if (downloaded.has(url)) return downloaded.get(url);
  const name = decodeURIComponent(new URL(url).pathname.split('/').pop()).replace(/[^\w.-]/g, '-');
  const res = await fetch(url);
  if (!res.ok) throw new Error(`[wp-sync] image ${url}: HTTP ${res.status}`);
  await writeFile(path.join(IMG_DIR, name), Buffer.from(await res.arrayBuffer()));
  const rel = `${IMG_REL}/${name}`;
  downloaded.set(url, rel);
  return rel;
}

// ACF image fields come back as an object, a URL or an attachment ID depending on settings.
async function acfImage(v) {
  if (!v) return undefined;
  if (typeof v === 'object') return { src: await image(v.url), alt: v.alt || '' };
  if (typeof v === 'string') return { src: await image(v), alt: '' };
  const res = await fetch(api(`media/${v}`));
  if (!res.ok) return undefined;
  const m = await res.json();
  return { src: await image(m.source_url), alt: m.alt_text || '' };
}

async function featured(item) {
  const m = item._embedded?.['wp:featuredmedia']?.[0];
  if (!m?.source_url) throw new Error(`[wp-sync] "${item.slug}" has no featured image. Every post and case study needs one.`);
  return { src: await image(m.source_url), alt: m.alt_text || text(item.title.rendered) };
}

const td = new TurndownService({ headingStyle: 'atx', codeBlockStyle: 'fenced', bulletListMarker: '-', emDelimiter: '*' });
td.use(gfm);
td.remove(['script', 'style']);
td.addRule('figure', { filter: ['figure'], replacement: (content) => `\n\n${content.trim()}\n\n` });

const localSrc = new Map();
td.addRule('localImages', {
  filter: 'img',
  replacement: (_, node) => {
    const src = node.getAttribute('src');
    return `![${(node.getAttribute('alt') || '').replace(/]/g, '')}](${localSrc.get(src) ?? src})`;
  },
});

async function markdown(html) {
  for (const [, src] of html.matchAll(/<img[^>]+src="([^"]+)"/g)) {
    const url = src.replace(/&amp;/g, '&');
    localSrc.set(url, await image(url));
  }
  return td.turndown(html);
}

const frontmatter = (data) =>
  '---\n' +
  Object.entries(data)
    .filter(([, v]) => v !== undefined && v !== '' && !(Array.isArray(v) && v.length === 0))
    .map(([k, v]) => `${k}: ${JSON.stringify(v)}`)
    .join('\n') +
  '\n---\n';

async function replaceDir(dir, files) {
  for (const f of await readdir(dir)) if (f.endsWith('.md')) await rm(path.join(dir, f));
  for (const [name, content] of files) await writeFile(path.join(dir, name), content);
}

async function syncPosts() {
  const items = await getAll('posts');
  if (!items.length) return console.warn('[wp-sync] No published posts in WordPress, keeping the Markdown posts.');
  const files = [];
  for (const p of items) {
    const a = p.acf || {};
    const slug = p.slug;
    const title = text(p.title.rendered);
    const excerpt = text(p.excerpt.rendered).replace(/\s*\[…\]$/, '');
    const tags = (p._embedded?.['wp:term'] || []).flat().filter((t) => t.taxonomy === 'post_tag').map((t) => t.name);
    const cover = await featured(p);
    const faqs = [1, 2, 3, 4, 5].map((i) => ({ question: a[`faq_${i}_question`], answer: a[`faq_${i}_answer`] })).filter((f) => f.question && f.answer);
    const keywords = lines(a.keywords);
    const data = {
      title: fit(title, 80, 'Title', slug),
      seoTitle: fit(a.seo_title || title, 48, 'SEO title', slug),
      description: fit(a.meta_description || excerpt, 160, 'Meta description', slug),
      excerpt,
      date: p.date_gmt + 'Z',
      updated: p.modified_gmt.slice(0, 10) !== p.date_gmt.slice(0, 10) ? p.modified_gmt + 'Z' : undefined,
      category: ['Guide', 'Article', 'Checklist'].includes(a.article_type) ? a.article_type : 'Article',
      tags: tags.length ? tags : ['general'],
      keywords: (keywords.length ? keywords : tags.length ? tags : [title]).slice(0, 5),
      cover: cover.src,
      coverAlt: cover.alt,
      industry: a.industry || undefined,
      services: Array.isArray(a.services) ? a.services : lines(a.services),
      takeaways: lines(a.takeaways).slice(0, 6),
      faqs,
    };
    files.push([`${slug}.md`, frontmatter(data) + '\n' + (await markdown(p.content.rendered)) + '\n']);
  }
  await replaceDir('src/data/posts', files);
  console.log(`[wp-sync] ${files.length} posts`);
}

async function syncProjects() {
  let items;
  try {
    items = await getAll(CASE_STUDY_TYPE);
  } catch (e) {
    return console.warn(`${e.message}. Case study post type not found, keeping the Markdown case studies.`);
  }
  if (!items.length) return console.warn('[wp-sync] No published case studies in WordPress, keeping the Markdown case studies.');
  const files = [];
  for (const [i, p] of items.entries()) {
    const a = p.acf || {};
    const cover = await featured(p);
    const gallery = (await Promise.all([acfImage(a.gallery_1), acfImage(a.gallery_2)])).filter((g) => g?.src);
    const results = [1, 2, 3].map((n) => ({ value: a[`result_${n}_value`], label: a[`result_${n}_label`] })).filter((r) => r.value && r.label);
    const data = {
      title: text(p.title.rendered),
      order: Number(a.order) || p.menu_order || i + 1,
      sector: a.sector,
      industry: a.industry || undefined,
      location: a.location,
      url: a.url,
      year: a.year ? String(a.year) : undefined,
      summary: a.summary,
      services: a.services,
      client: a.client || text(p.title.rendered),
      role: a.role,
      cover: cover.src,
      coverAlt: cover.alt,
      challenge: a.challenge,
      approach: a.approach,
      results,
      gallery,
    };
    files.push([`${p.slug}.md`, frontmatter(data)]);
  }
  await replaceDir('src/data/projects', files);
  console.log(`[wp-sync] ${files.length} case studies`);
}

if (!existsSync(IMG_DIR)) await mkdir(IMG_DIR, { recursive: true });
await syncPosts();
await syncProjects();
