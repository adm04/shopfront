// Shared helpers for wp-sync.mjs and wp-import.mjs.

export const WP_URL = process.env.WP_URL?.replace(/\/+$/, '');
// WP_URL is the site address (https://site.com), or a full REST base such as
// https://public-api.wordpress.com/wp/v2/sites/site.wordpress.com for free WordPress.com sites.
const base = WP_URL?.includes('/wp/v2') ? WP_URL : `${WP_URL}/wp-json/wp/v2`;
export const api = (route) => `${base}/${route}`;

const entities = { amp: '&', lt: '<', gt: '>', quot: '"', apos: "'", nbsp: ' ', hellip: '…', ndash: '–', mdash: '—', rsquo: '’', lsquo: '‘', rdquo: '”', ldquo: '“' };
export const text = (html = '') =>
  String(html)
    .replace(/<[^>]*>/g, '')
    .replace(/&#x([0-9a-f]+);/gi, (_, h) => String.fromCodePoint(parseInt(h, 16)))
    .replace(/&#(\d+);/g, (_, d) => String.fromCodePoint(Number(d)))
    .replace(/&([a-z]+);/gi, (m, n) => entities[n.toLowerCase()] ?? m)
    .trim();

export const lines = (v) => (v ? String(v).split(/\r?\n/).map((s) => s.trim()).filter(Boolean) : []);
const missing = (v) => v === null || v === undefined;
const blank = (v) => missing(v) || v === '' || v === false || (Array.isArray(v) && v.length === 0);
const emptyOf = (fd) => ({ lines: [], bool: false, number: 0, rel: fd.multiple ? [] : '', image: '' })[fd.type] ?? '';

// A post object from ACF (object, ID or false) → its slug.
export const slugOf = (v, byId = {}) => (v && typeof v === 'object' ? v.post_name : typeof v === 'number' ? byId[v] || '' : '');

// WordPress ACF values → JSON content. Fields WordPress has never saved (null) keep the JSON default.
// h.image(acfImageValue) → path under src/assets (or '' if none); h.byId: post ID → slug.
export async function fromAcf(fields, acf, defaults, h) {
  acf ||= {};
  defaults ||= {};
  const out = {};
  for (const fd of fields) {
    const v = acf[fd.name];
    const d = defaults[fd.name];
    if (fd.type === 'group') {
      out[fd.name] = await fromAcf(fd.fields, v, d, h);
    } else if (fd.type === 'list') {
      const groups = Array.from({ length: fd.max }, (_, i) => acf[`${fd.name}_${i + 1}`]);
      if (groups.every(missing)) {
        out[fd.name] = d ?? [];
        continue;
      }
      const items = [];
      for (const g of groups) {
        if (missing(g)) continue;
        const item = await fromAcf(fd.fields, g, {}, h);
        if (Object.values(item).some((x) => !blank(x))) items.push(item);
      }
      out[fd.name] = items;
    } else if (missing(v) || (fd.type === 'image' && blank(v))) {
      out[fd.name] = d ?? emptyOf(fd);
    } else {
      out[fd.name] = await value(fd, v, h);
    }
  }
  return out;
}

async function value(fd, v, h) {
  switch (fd.type) {
    case 'lines':
      return lines(v);
    case 'bool':
      return Boolean(v);
    case 'number':
      return Number(v) || 0;
    case 'image':
      return (await h.image(v)) || '';
    case 'rel':
      return fd.multiple ? (Array.isArray(v) ? v : []).map((x) => slugOf(x, h.byId)).filter(Boolean) : slugOf(v, h.byId);
    default:
      return v === false ? '' : String(v);
  }
}

// JSON content → ACF values for the REST API. h.upload(path, alt) → media ID; h.id(postType, slug) → post ID.
export async function toAcf(fields, json, h) {
  json ||= {};
  const out = {};
  for (const fd of fields) {
    const v = json[fd.name];
    if (fd.type === 'group') out[fd.name] = await toAcf(fd.fields, v, h);
    else if (fd.type === 'list') for (const [i, item] of (v || []).slice(0, fd.max).entries()) out[`${fd.name}_${i + 1}`] = await toAcf(fd.fields, item, h);
    else if (fd.type === 'lines') out[fd.name] = (v || []).join('\n');
    else if (fd.type === 'image') out[fd.name] = v ? await h.upload(v, json[`${fd.name}Alt`] ?? json.alt ?? '') : null;
    else if (fd.type === 'rel') out[fd.name] = fd.multiple ? (await Promise.all((v || []).map((s) => h.id(fd.postType, s)))).filter(Boolean) : v ? await h.id(fd.postType, v) : null;
    else if (fd.type === 'bool') out[fd.name] = Boolean(v);
    else out[fd.name] = v ?? '';
  }
  return out;
}
