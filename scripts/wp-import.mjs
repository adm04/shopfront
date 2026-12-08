// One-time copy of the Markdown posts and case studies into WordPress, with every field filled.
// Needs WP_URL, WP_USER and WP_APP_PASSWORD (Users → Profile → Application Passwords).
// Safe to run again: anything whose slug already exists in WordPress is skipped.
import { readFile, readdir } from 'node:fs/promises';
import path from 'node:path';
import { parse } from 'yaml';
import { marked } from 'marked';

const WP_URL = process.env.WP_URL?.replace(/\/+$/, '');
const { WP_USER, WP_APP_PASSWORD } = process.env;
const CASE_STUDY_TYPE = process.env.WP_CASE_STUDY_TYPE || 'case_study';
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

async function read(dir) {
  const out = [];
  for (const f of (await readdir(dir)).filter((f) => f.endsWith('.md'))) {
    const raw = await readFile(path.join(dir, f), 'utf8');
    const [, fm, body] = raw.match(/^---\r?\n([\s\S]*?)\r?\n---\r?\n?([\s\S]*)$/);
    out.push({ slug: f.replace(/\.md$/, ''), data: parse(fm), body: body.trim(), dir });
  }
  return out;
}

const uploaded = new Map();
async function upload(dir, rel, alt) {
  const file = path.resolve(dir, rel);
  if (uploaded.has(file)) return uploaded.get(file);
  const name = path.basename(file);
  const type = { '.png': 'image/png', '.webp': 'image/webp', '.avif': 'image/avif' }[path.extname(name)] || 'image/jpeg';
  const media = await wp('media', { method: 'POST', body: await readFile(file), headers: { 'Content-Type': type, 'Content-Disposition': `attachment; filename="${name}"` } });
  await wp(`media/${media.id}`, { method: 'POST', body: { alt_text: alt } });
  uploaded.set(file, media.id);
  return media.id;
}

async function tagIds(names) {
  const ids = [];
  for (const name of names) {
    const found = (await wp(`tags?search=${encodeURIComponent(name)}&per_page=100`)).find((t) => t.name.toLowerCase() === name.toLowerCase());
    ids.push(found ? found.id : (await wp('tags', { method: 'POST', body: { name } })).id);
  }
  return ids;
}

const exists = async (type, slug) => (await wp(`${type}?slug=${slug}&status=publish,draft,private`)).length > 0;

for (const { slug, data: d, body, dir } of await read('src/data/posts')) {
  if (await exists('posts', slug)) {
    console.log(`skip post ${slug} (already in WordPress)`);
    continue;
  }
  const acf = {
    seo_title: d.seoTitle,
    meta_description: d.description,
    article_type: d.category,
    keywords: (d.keywords || []).join('\n'),
    industry: d.industry || '',
    services: d.services || [],
    takeaways: (d.takeaways || []).join('\n'),
  };
  (d.faqs || []).forEach((f, i) => Object.assign(acf, { [`faq_${i + 1}_question`]: f.question, [`faq_${i + 1}_answer`]: f.answer }));
  await wp('posts', {
    method: 'POST',
    body: {
      slug,
      status: d.draft ? 'draft' : 'publish',
      title: d.title,
      excerpt: d.excerpt,
      content: await marked.parse(body),
      date_gmt: new Date(d.date).toISOString().slice(0, 19),
      featured_media: await upload(dir, d.cover, d.coverAlt),
      tags: await tagIds(d.tags || []),
      acf,
    },
  });
  console.log(`post ${slug}`);
}

for (const { slug, data: d, dir } of await read('src/data/projects')) {
  if (await exists(CASE_STUDY_TYPE, slug)) {
    console.log(`skip case study ${slug} (already in WordPress)`);
    continue;
  }
  const acf = {
    order: d.order,
    sector: d.sector,
    industry: d.industry || '',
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
  for (const [i, g] of (d.gallery || []).entries()) acf[`gallery_${i + 1}`] = await upload(dir, g.src, g.alt);
  await wp(CASE_STUDY_TYPE, {
    method: 'POST',
    body: { slug, status: 'publish', title: d.title, menu_order: d.order, featured_media: await upload(dir, d.cover, d.coverAlt), acf },
  });
  console.log(`case study ${slug}`);
}
console.log('Done.');
