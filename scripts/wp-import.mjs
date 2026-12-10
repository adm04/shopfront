// One-time copy of all site content into WordPress, with every field filled:
// services, industries, testimonials, packages, case studies, blog posts and every page section.
// Needs WP_URL, WP_USER and WP_APP_PASSWORD (Users → Profile → Application Passwords).
// Safe to run again: anything whose slug already exists in WordPress is skipped.
import { readFile, readdir } from 'node:fs/promises';
import path from 'node:path';
import { parse } from 'yaml';
import { marked } from 'marked';
import { collections, pages, template } from './wp-schema.mjs';
import { WP_URL, toAcf } from './wp-lib.mjs';

const { WP_USER, WP_APP_PASSWORD } = process.env;
if (!WP_URL || !WP_USER || !WP_APP_PASSWORD) {
  console.error('Set WP_URL, WP_USER and WP_APP_PASSWORD first.');
  process.exit(1);
}
const auth = 'Basic ' + Buffer.from(`${WP_USER}:${WP_APP_PASSWORD.replace(/\s/g, '')}`).toString('base64');

async function wp(route, { method = 'GET', body, headers = {} } = {}) {
  const json = body && !(body instanceof Buffer);
  const res = await fetch(`${WP_URL}/wp-json/wp/v2/${route}`, {
    method,
    headers: { Authorization: auth, ...(json && { 'Content-Type': 'application/json' }), ...headers },
    body: json ? JSON.stringify(body) : body,
  });
  if (!res.ok) throw new Error(`${method} ${route}: HTTP ${res.status} ${await res.text()}`);
  return res.json();
}

// Uploads an image once. `file` is an absolute path.
const uploaded = new Map();
async function uploadFile(file, alt) {
  if (uploaded.has(file)) return uploaded.get(file);
  const name = path.basename(file);
  const type = { '.png': 'image/png', '.webp': 'image/webp', '.avif': 'image/avif' }[path.extname(name)] || 'image/jpeg';
  const media = await wp('media', { method: 'POST', body: await readFile(file), headers: { 'Content-Type': type, 'Content-Disposition': `attachment; filename="${name}"` } });
  if (alt) await wp(`media/${media.id}`, { method: 'POST', body: { alt_text: alt } });
  uploaded.set(file, media.id);
  return media.id;
}

// Slug → post ID, per post type.
const ids = {};
async function id(type, slug) {
  ids[type] ||= {};
  if (!(slug in ids[type])) ids[type][slug] = (await wp(`${type}?slug=${encodeURIComponent(slug)}&status=publish,draft,private`))[0]?.id ?? null;
  return ids[type][slug];
}
const helpers = { id, upload: (p, alt) => uploadFile(path.resolve('src/assets', p), alt) };

async function create(type, slug, body) {
  if (await id(type, slug)) return console.log(`skip ${type} ${slug} (already in WordPress)`);
  const post = await wp(type, { method: 'POST', body: { slug, status: 'publish', ...body } });
  ids[type][slug] = post.id;
  console.log(`${type} ${slug}`);
}

async function tagIds(names) {
  const out = [];
  for (const name of names) {
    const found = (await wp(`tags?search=${encodeURIComponent(name)}&per_page=100`)).find((t) => t.name.toLowerCase() === name.toLowerCase());
    out.push(found ? found.id : (await wp('tags', { method: 'POST', body: { name } })).id);
  }
  return out;
}

async function markdownFiles(dir) {
  const out = [];
  for (const f of (await readdir(dir)).filter((f) => f.endsWith('.md'))) {
    const [, fm, body] = (await readFile(path.join(dir, f), 'utf8')).match(/^---\r?\n([\s\S]*?)\r?\n---\r?\n?([\s\S]*)$/);
    out.push({ slug: f.replace(/\.md$/, ''), data: parse(fm), body: body.trim(), dir });
  }
  return out;
}
const json = async (name) => JSON.parse(await readFile(`src/data/content/${name}.json`, 'utf8'));

// 1. Lists (services first: industries link to them).
for (const c of collections) {
  for (const [i, item] of (await json(c.key)).entries()) {
    await create(c.postType, item.slug, { title: item[c.titleKey], menu_order: i + 1, acf: await toAcf(c.fields, item, helpers) });
  }
}

// 2. Case studies.
for (const { slug, data: d, dir } of await markdownFiles('src/data/projects')) {
  const acf = {
    order: d.order,
    sector: d.sector,
    industry: d.industry ? await id('industry', d.industry) : null,
    location: d.location,
    url: d.url,
    year: d.year || '',
    summary: d.summary,
    services: d.services,
    client: d.client,
    role: d.role,
    challenge: d.challenge,
    approach: d.approach,
  };
  (d.results || []).forEach((r, i) => Object.assign(acf, { [`result_${i + 1}_value`]: r.value, [`result_${i + 1}_label`]: r.label }));
  for (const [i, g] of (d.gallery || []).entries()) acf[`gallery_${i + 1}`] = await uploadFile(path.resolve(dir, g.src), g.alt);
  await create('case_study', slug, { title: d.title, menu_order: d.order, featured_media: await uploadFile(path.resolve(dir, d.cover), d.coverAlt), acf });
}

// 3. Blog posts.
for (const { slug, data: d, body, dir } of await markdownFiles('src/data/posts')) {
  const acf = {
    seo_title: d.seoTitle,
    meta_description: d.description,
    article_type: d.category,
    keywords: (d.keywords || []).join('\n'),
    industry: d.industry ? await id('industry', d.industry) : null,
    services: (await Promise.all((d.services || []).map((s) => id('service', s)))).filter(Boolean),
    takeaways: (d.takeaways || []).join('\n'),
  };
  (d.faqs || []).forEach((f, i) => Object.assign(acf, { [`faq_${i + 1}_question`]: f.question, [`faq_${i + 1}_answer`]: f.answer }));
  await create('posts', slug, {
    status: d.draft ? 'draft' : 'publish',
    title: d.title,
    excerpt: d.excerpt,
    content: await marked.parse(body),
    date_gmt: new Date(d.date).toISOString().slice(0, 19),
    featured_media: await uploadFile(path.resolve(dir, d.cover), d.coverAlt),
    tags: await tagIds(d.tags || []),
    acf,
  });
}

// 4. Page sections, last (settings link to a case study).
for (const [i, pg] of pages.entries()) {
  await create('sf_page', pg.key, { title: pg.title, template: template(pg.key), menu_order: i + 1, acf: await toAcf(pg.fields, await json(pg.key), helpers) });
}

console.log('Done.');
