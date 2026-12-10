// Builds the generated parts of the WordPress theme in wordpress/theme/shopfront:
// - assets/: the site's CSS, JS, font, icons and default images, taken from the Astro build
// - data/: field definitions (schema.json, acf-fields.json) and default content
// - import/: everything the one-click import puts into WordPress (import.json + images)
// Then zips the theme to wordpress/shopfront-theme.zip.
// Run: npm run theme
import { execSync } from 'node:child_process';
import { cp, mkdir, readFile, readdir, rm, writeFile } from 'node:fs/promises';
import { existsSync } from 'node:fs';
import path from 'node:path';
import { parse } from 'yaml';
import { marked } from 'marked';
import { caseStudyFields, collections, pages, postFields, template } from '../scripts/wp-schema.mjs';
import { acfGroups } from '../scripts/wp-fields.mjs';

const THEME = 'wordpress/theme/shopfront';
const A = `${THEME}/assets`;
const html = (f) => readFile(f, 'utf8');

// 1. Astro build without WordPress, so the repo content is used.
execSync('npx astro build', { stdio: 'inherit', env: { ...process.env, WP_URL: '' } });

for (const dir of [`${THEME}/assets`, `${THEME}/data`, `${THEME}/import`]) await rm(dir, { recursive: true, force: true });
for (const dir of [`${A}/css`, `${A}/js`, `${A}/fonts`, `${A}/icons`, `${A}/images`, `${THEME}/data/defaults`, `${THEME}/import`]) await mkdir(dir, { recursive: true });

// 2. CSS and inline scripts, gathered from every built page in order of first use.
const pagesHtml = [];
const walk = async (dir) => {
  for (const e of await readdir(dir, { withFileTypes: true })) {
    const p = path.join(dir, e.name);
    if (e.isDirectory() && e.name !== '_astro') await walk(p);
    else if (e.name.endsWith('.html')) pagesHtml.push(await html(p));
  }
};
await walk('dist');

const css = [];
const modules = [];
const seen = new Set();
const add = (list, text) => {
  if (!seen.has(text)) seen.add(text) && list.push(text);
};
let fontFile;
for (const page of pagesHtml) {
  const head = page.slice(0, page.indexOf('</head>'));
  for (const m of head.matchAll(/<link rel="stylesheet" href="([^"]+)">|<style>([\s\S]*?)<\/style>/g)) {
    if (m[1]) add(css, await html(`dist${m[1].replace(/^\/shopfront/, '')}`));
    else if (m[2].includes('@font-face')) fontFile ||= m[2].match(/url\("([^"]+\.woff2)"\)/)[1];
    else add(css, m[2]);
  }
  for (const m of page.matchAll(/<script type="module">([\s\S]*?)<\/script>/g)) add(modules, m[1]);
}
const fontName = path.basename(fontFile);
await cp(`dist${fontFile.replace(/^\/shopfront/, '')}`, `${A}/fonts/geist.woff2`);
const fontCss = (await Promise.resolve(pagesHtml[0].match(/<style>(@font-face[\s\S]*?)<\/style>/)[1])).replace(/url\("[^"]+"\)/, 'url("../fonts/geist.woff2")');
await writeFile(`${A}/css/site.css`, [fontCss, ...css].join('\n'));
await writeFile(`${A}/js/inline.js`, modules.join('\n'));
const main = (await readdir('dist/_astro')).find((f) => f.startsWith('BaseLayout') && f.endsWith('.js'));
await cp(`dist/_astro/${main}`, `${A}/js/main.js`);
console.log(`theme: ${css.length} stylesheets, ${modules.length} inline scripts, font ${fontName}`);

// 3. Icons and default images (also used by the import). Large photos are scaled to 2000px to keep the zip small.
for (const f of await readdir('public')) await cp(`public/${f}`, `${A}/icons/${f}`);
await cp('src/assets/images', `${A}/images/images`, { recursive: true });
execSync(`python3 -c "
import glob
from PIL import Image
for f in glob.glob('${A}/images/images/*.jpg'):
    im = Image.open(f)
    im.thumbnail((2000, 2000))
    im.save(f, quality=80, optimize=True, progressive=True)
"`);

// 4. Field definitions and default content.
await writeFile(`${THEME}/data/schema.json`, JSON.stringify({ pages, collections, postFields, caseStudyFields }));
await writeFile(`${THEME}/data/acf-fields.json`, JSON.stringify(acfGroups()));
for (const f of await readdir('src/data/content')) await cp(`src/data/content/${f}`, `${THEME}/data/defaults/${f}`);

// 5. Import data: every post WordPress needs, with ACF meta (name, field key, value).
const images = new Map(); // source file → name inside import/images
const image = (file) => {
  if (!images.has(file)) images.set(file, path.basename(file));
  return images.get(file);
};

function toMeta(fields, json, name0, key0) {
  json ||= {};
  const out = [];
  for (const fd of fields) {
    const name = name0 + fd.name;
    const key = `${key0}_${fd.name}`.replace(/-/g, '_');
    const v = json[fd.name];
    if (fd.type === 'group') {
      out.push({ name, key, value: '' }, ...toMeta(fd.fields, v, `${name}_`, key));
    } else if (fd.type === 'list') {
      (v || []).slice(0, fd.max).forEach((item, i) => out.push({ name: `${name}_${i + 1}`, key: `${key}_${i + 1}`, value: '' }, ...toMeta(fd.fields, item, `${name}_${i + 1}_`, `${key}_${i + 1}`)));
    } else if (fd.type === 'lines') out.push({ name, key, value: (v || []).join('\n') });
    else if (fd.type === 'bool') out.push({ name, key, value: v ? '1' : '0' });
    else if (fd.type === 'image') v && out.push({ name, key, image: image(`src/assets/${v}`), alt: json[`${fd.name}Alt`] ?? json.alt ?? '' });
    else if (fd.type === 'rel') v && v.length && out.push({ name, key, rel: { type: fd.postType, [fd.multiple ? 'slugs' : 'slug']: v } });
    else out.push({ name, key, value: v ?? '' });
  }
  return out;
}

const markdown = async (dir) => {
  const out = [];
  for (const f of (await readdir(dir)).filter((f) => f.endsWith('.md')).sort()) {
    const [, fm, body] = (await html(path.join(dir, f))).match(/^---\r?\n([\s\S]*?)\r?\n---\r?\n?([\s\S]*)$/);
    out.push({ slug: f.replace(/\.md$/, ''), d: parse(fm), body: body.trim(), dir });
  }
  return out;
};
const content = async (name) => JSON.parse(await html(`src/data/content/${name}.json`));

const items = [];
for (const c of collections) {
  for (const [i, item] of (await content(c.key)).entries()) {
    items.push({ type: c.postType, slug: item.slug, title: item[c.titleKey], menu_order: i + 1, meta: toMeta(c.fields, item, '', `field_sf_${c.key}`) });
  }
}
for (const { slug, d, dir } of await markdown('src/data/projects')) {
  const json = { ...d, results: undefined, gallery: undefined, industry: d.industry };
  (d.results || []).forEach((r, i) => Object.assign(json, { [`result_${i + 1}_value`]: r.value, [`result_${i + 1}_label`]: r.label }));
  const meta = toMeta(caseStudyFields.filter((f) => f.type !== 'image'), json, '', 'field_sf_case');
  (d.gallery || []).forEach((g, i) => meta.push({ name: `gallery_${i + 1}`, key: `field_sf_case_gallery_${i + 1}`, image: image(path.resolve(dir, g.src)), alt: g.alt }));
  items.push({ type: 'case_study', slug, title: d.title, menu_order: d.order, featured: image(path.resolve(dir, d.cover)), featuredAlt: d.coverAlt, meta });
}
for (const { slug, d, body, dir } of await markdown('src/data/posts')) {
  if (d.draft) continue;
  const json = {
    seo_title: d.seoTitle,
    meta_description: d.description,
    article_type: d.category,
    keywords: (d.keywords || []).join('\n'),
    industry: d.industry,
    services: d.services || [],
    takeaways: (d.takeaways || []).join('\n'),
  };
  (d.faqs || []).forEach((f, i) => Object.assign(json, { [`faq_${i + 1}_question`]: f.question, [`faq_${i + 1}_answer`]: f.answer }));
  items.push({
    type: 'post',
    slug,
    title: d.title,
    date: new Date(d.date).toISOString(),
    excerpt: d.excerpt,
    // Plain quotes in text, so WordPress curls them as the site did.
    content: (await marked.parse(body)).replace(/>[^<]+</g, (t) => t.replace(/&#39;/g, "'").replace(/&quot;/g, '"')),
    tags: d.tags || [],
    featured: image(path.resolve(dir, d.cover)),
    featuredAlt: d.coverAlt,
    meta: toMeta(postFields, json, '', 'field_sf_post'),
  });
}
for (const [i, pg] of pages.entries()) {
  items.push({ type: 'sf_page', slug: pg.key, title: pg.title, menu_order: i + 1, template: template(pg.key), meta: toMeta(pg.fields, await content(pg.key), '', `field_sf_${pg.key}`) });
}
// Every image to import is one of the theme's default images.
for (const [file, name] of images) {
  if (!existsSync(`${A}/images/images/${name}`)) throw new Error(`Image ${file} must be in src/assets/images`);
}
await writeFile(`${THEME}/import/import.json`, JSON.stringify({ items }));
console.log(`theme: ${items.length} items and ${images.size} images to import`);

// 6. Zip.
await rm('wordpress/shopfront-theme.zip', { force: true });
execSync('zip -qr ../shopfront-theme.zip shopfront -x "*.DS_Store"', { cwd: 'wordpress/theme' });
console.log('wordpress/shopfront-theme.zip');
