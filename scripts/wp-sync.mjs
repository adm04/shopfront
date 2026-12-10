// Pulls all site content from WordPress before the build:
// - page text and settings → src/data/content/*.json
// - services, industries, testimonials, packages → src/data/content/*.json
// - blog posts and case studies → src/data/posts/*.md and src/data/projects/*.md
// Images are downloaded into src/assets/wp/. Without WP_URL it does nothing and the files in the repo are used.
import { mkdir, readFile, readdir, rm, writeFile } from 'node:fs/promises';
import path from 'node:path';
import TurndownService from 'turndown';
import { gfm } from 'turndown-plugin-gfm';
import { collections, pages, template } from './wp-schema.mjs';
import { WP_URL, api, fromAcf, lines, slugOf, text } from './wp-lib.mjs';

const CONTENT = 'src/data/content';
const IMG_DIR = 'src/assets/wp';

if (!WP_URL) {
  console.log('[wp-sync] WP_URL not set, using the content files in src/data.');
  process.exit(0);
}

async function getAll(route) {
  const items = [];
  for (let page = 1; ; page++) {
    const res = await fetch(`${api(route)}?per_page=100&page=${page}&_embed=1&acf_format=standard`);
    if (res.status === 400 && page > 1) break;
    if (!res.ok) throw new Error(`[wp-sync] ${route}: HTTP ${res.status}`);
    items.push(...(await res.json()));
    if (page >= Number(res.headers.get('x-wp-totalpages') || 1)) break;
  }
  return items.sort((a, b) => (a.menu_order ?? 0) - (b.menu_order ?? 0) || a.date.localeCompare(b.date));
}

// A post type that is missing (snippet not installed yet) means "keep the repo files".
async function tryAll(route) {
  try {
    return await getAll(route);
  } catch (e) {
    console.warn(`${e.message}, keeping the files in the repo.`);
    return [];
  }
}

// Download an image once; returns its file name in src/assets/wp.
const downloaded = new Map();
async function download(url) {
  if (downloaded.has(url)) return downloaded.get(url);
  const name = decodeURIComponent(new URL(url).pathname.split('/').pop()).replace(/[^\w.-]/g, '-');
  const res = await fetch(url);
  if (!res.ok) throw new Error(`[wp-sync] image ${url}: HTTP ${res.status}`);
  await writeFile(path.join(IMG_DIR, name), Buffer.from(await res.arrayBuffer()));
  downloaded.set(url, name);
  return name;
}

// ACF image values come back as an object, a URL or an attachment ID depending on settings.
async function media(v) {
  if (!v) return undefined;
  if (typeof v === 'object') return v.url ? { url: v.url, alt: v.alt || '' } : undefined;
  if (typeof v === 'string') return { url: v, alt: '' };
  const res = await fetch(api(`media/${v}`));
  if (!res.ok) return undefined;
  const m = await res.json();
  return { url: m.source_url, alt: m.alt_text || '' };
}

const byId = {};
const helpers = {
  byId,
  image: async (v) => {
    const m = await media(v);
    return m ? `wp/${await download(m.url)}` : '';
  },
};

// Posts and case studies need a cover. Without a featured image they are left out, with a warning.
async function featured(item) {
  const m = item._embedded?.['wp:featuredmedia']?.[0];
  if (!m?.source_url) {
    console.warn(`[wp-sync] "${item.slug}" has no featured image, so it is left out. Add one in WordPress.`);
    return null;
  }
  return { src: `../../assets/wp/${await download(m.source_url)}`, alt: m.alt_text || text(item.title.rendered) };
}

const fit = (value, max, label, slug) => {
  if (value.length <= max) return value;
  console.warn(`[wp-sync] ${slug}: ${label} is longer than ${max} characters, cut to fit.`);
  return value.slice(0, max - 1).replace(/\s+\S*$/, '') + '…';
};

const td = new TurndownService({ headingStyle: 'atx', codeBlockStyle: 'fenced', bulletListMarker: '-', emDelimiter: '*' });
td.use(gfm);
td.remove(['script', 'style']);
td.addRule('figure', { filter: ['figure'], replacement: (content) => `\n\n${content.trim()}\n\n` });
const localSrc = new Map();
td.addRule('localImages', {
  filter: 'img',
  replacement: (_, node) => `![${(node.getAttribute('alt') || '').replace(/]/g, '')}](${localSrc.get(node.getAttribute('src')) ?? node.getAttribute('src')})`,
});
async function markdown(html) {
  for (const [, src] of html.matchAll(/<img[^>]+src="([^"]+)"/g)) {
    const url = src.replace(/&amp;/g, '&');
    localSrc.set(url, `../../assets/wp/${await download(url)}`);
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

async function replaceMarkdown(dir, files) {
  for (const f of await readdir(dir)) if (f.endsWith('.md')) await rm(path.join(dir, f));
  for (const [name, content] of files) await writeFile(path.join(dir, name), content);
}

const writeJson = (name, data) => writeFile(path.join(CONTENT, `${name}.json`), JSON.stringify(data, null, 2) + '\n');
const readJson = async (name) => JSON.parse(await readFile(path.join(CONTENT, `${name}.json`), 'utf8'));

async function syncCollections() {
  for (const c of collections) {
    const items = await tryAll(c.postType);
    items.forEach((p) => (byId[p.id] = p.slug));
    if (!items.length) {
      console.warn(`[wp-sync] No ${c.key} in WordPress, keeping ${c.key}.json.`);
      continue;
    }
    const out = [];
    for (const p of items) out.push({ slug: p.slug, [c.titleKey]: text(p.title.rendered), ...(await fromAcf(c.fields, p.acf, {}, helpers)) });
    await writeJson(c.key, out);
    console.log(`[wp-sync] ${out.length} ${c.key}`);
  }
}

async function syncProjects() {
  const items = await tryAll('case_study');
  items.forEach((p) => (byId[p.id] = p.slug));
  if (!items.length) return console.warn('[wp-sync] No case studies in WordPress, keeping the Markdown case studies.');
  const files = [];
  for (const [i, p] of items.entries()) {
    const a = p.acf || {};
    const cover = await featured(p);
    if (!cover) continue;
    const gallery = [];
    for (const g of [a.gallery_1, a.gallery_2]) {
      const m = await media(g);
      if (m) gallery.push({ src: `../../assets/wp/${await download(m.url)}`, alt: m.alt });
    }
    const results = [1, 2, 3].map((n) => ({ value: a[`result_${n}_value`], label: a[`result_${n}_label`] })).filter((r) => r.value && r.label);
    const data = {
      title: text(p.title.rendered),
      order: Number(a.order) || p.menu_order || i + 1,
      sector: a.sector,
      industry: slugOf(a.industry, byId) || undefined,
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
  if (!files.length) return console.warn('[wp-sync] No usable case studies, keeping the Markdown case studies.');
  await replaceMarkdown('src/data/projects', files);
  console.log(`[wp-sync] ${files.length} case studies`);
}

async function syncPosts() {
  const items = await tryAll('posts');
  if (!items.length) return console.warn('[wp-sync] No published posts in WordPress, keeping the Markdown posts.');
  const files = [];
  for (const p of items) {
    const a = p.acf || {};
    const slug = p.slug;
    const title = text(p.title.rendered);
    const excerpt = text(p.excerpt.rendered).replace(/\s*\[…\]$/, '');
    const tags = (p._embedded?.['wp:term'] || []).flat().filter((t) => t.taxonomy === 'post_tag').map((t) => t.name);
    const cover = await featured(p);
    if (!cover) continue;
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
      industry: slugOf(a.industry, byId) || undefined,
      services: (Array.isArray(a.services) ? a.services : []).map((s) => slugOf(s, byId)).filter(Boolean),
      takeaways: lines(a.takeaways).slice(0, 6),
      faqs: [1, 2, 3, 4, 5].map((i) => ({ question: a[`faq_${i}_question`], answer: a[`faq_${i}_answer`] })).filter((f) => f.question && f.answer),
    };
    files.push([`${slug}.md`, frontmatter(data) + '\n' + (await markdown(p.content.rendered)) + '\n']);
  }
  if (!files.length) return console.warn('[wp-sync] No usable posts, keeping the Markdown posts.');
  await replaceMarkdown('src/data/posts', files);
  console.log(`[wp-sync] ${files.length} posts`);
}

async function syncPages() {
  const items = await tryAll('sf_page');
  let n = 0;
  for (const pg of pages) {
    const post = items.find((p) => p.template === template(pg.key)) ?? items.find((p) => p.slug === pg.key);
    if (!post) continue;
    await writeJson(pg.key, await fromAcf(pg.fields, post.acf, await readJson(pg.key), helpers));
    n++;
  }
  console.log(`[wp-sync] ${n} of ${pages.length} page sections from WordPress`);
}

await mkdir(IMG_DIR, { recursive: true });
await syncCollections();
await syncProjects();
await syncPosts();
await syncPages();
