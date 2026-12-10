// ACF field groups built from scripts/wp-schema.mjs. The WordPress theme loads them itself;
// run this file to also write wordpress/acf-fields.json for a manual ACF → Tools → Import.
import { writeFile } from 'node:fs/promises';
import { pathToFileURL } from 'node:url';
import { caseStudyFields, collections, pages, postFields, template } from './wp-schema.mjs';

const acfType = {
  text: { type: 'text' },
  url: { type: 'url' },
  number: { type: 'number' },
  textarea: { type: 'textarea', rows: 3, new_lines: '' },
  lines: { type: 'textarea', rows: 5, new_lines: '' },
  image: { type: 'image', return_format: 'array', preview_size: 'medium', library: 'all' },
  bool: { type: 'true_false', ui: 1 },
};

function field(fd, key) {
  const k = `${key}_${fd.name}`.replace(/-/g, '_');
  const base = { key: k, label: fd.label, name: fd.name, instructions: fd.instructions || '', required: fd.required ? 1 : 0 };
  if (fd.maxlength) base.maxlength = fd.maxlength;
  switch (fd.type) {
    case 'group':
      return [{ ...base, type: 'group', layout: 'block', sub_fields: fd.fields.flatMap((s) => field(s, k)) }];
    case 'list':
      return Array.from({ length: fd.max }, (_, i) => ({
        ...base,
        key: `${k}_${i + 1}`,
        name: `${fd.name}_${i + 1}`,
        label: `${fd.label} ${i + 1}`,
        type: 'group',
        layout: 'row',
        sub_fields: fd.fields.flatMap((s) => field(s, `${k}_${i + 1}`)),
      }));
    case 'rel':
      return [{ ...base, type: 'post_object', post_type: [fd.postType], return_format: 'object', multiple: fd.multiple ? 1 : 0, allow_null: 1, ui: 1 }];
    case 'select':
      return [{ ...base, type: 'select', choices: Object.fromEntries(fd.choices.map((c) => [c, c])), default_value: fd.default, return_format: 'value' }];
    default:
      return [{ ...base, ...acfType[fd.type] }];
  }
}

// Top-level groups become tabs so long pages stay easy to scan.
function fields(list, key) {
  const out = [];
  const tabbed = list.some((fd) => fd.type === 'group' || fd.type === 'list');
  if (tabbed && list[0].type !== 'group') out.push({ key: `${key}_tab_main`, label: 'Main', name: '', type: 'tab', placement: 'top' });
  for (const fd of list) {
    if (tabbed && fd.type === 'group') out.push({ key: `${key}_tab_${fd.name}`, label: fd.label, name: '', type: 'tab', placement: 'top' });
    out.push(...field(fd, key));
  }
  return out;
}

const groupFor = (key, title, list, param, value, order) => ({
  key: `group_sf_${key}`.replace(/-/g, '_'),
  title,
  fields: fields(list, `field_sf_${key}`),
  location: [[{ param, operator: '==', value }]],
  menu_order: order,
  position: 'normal',
  style: 'seamless',
  label_placement: 'top',
  instruction_placement: 'label',
  active: true,
  show_in_rest: 1,
  description: '',
});

export const acfGroups = () => [
  ...pages.map((p, i) => groupFor(p.key, `Shopfront: ${p.title}`, p.fields, 'post_template', template(p.key), i)),
  ...collections.map((c, i) => groupFor(c.key, `Shopfront: ${c.key}`, c.fields, 'post_type', c.postType, 20 + i)),
  groupFor('post', 'Shopfront: blog post', postFields, 'post_type', 'post', 30),
  groupFor('case', 'Shopfront: case study', caseStudyFields, 'post_type', 'case_study', 31),
];

if (import.meta.url === pathToFileURL(process.argv[1]).href) {
  const groups = acfGroups();
  await writeFile('wordpress/acf-fields.json', JSON.stringify(groups, null, 2) + '\n');
  console.log(`wordpress/acf-fields.json: ${groups.length} field groups`);
}
