// One definition of every editable field. It drives:
// - wordpress/acf-fields.json (npm run wp:fields)
// - the WordPress → site sync (wp-sync.mjs) and the one-time import (wp-import.mjs)
// JSON content lives in src/data/content/. Field names here are the JSON keys.

const f = (type) => (name, label, o = {}) => ({ type, name, label, ...o });
export const text = f('text');
export const area = f('textarea'); // multi-line text
export const lines = f('lines'); // JSON string[] ↔ textarea, one item per line
export const image = f('image'); // JSON path under src/assets ↔ ACF image
export const bool = f('bool');
export const num = f('number');
export const url = f('url');
export const group = (name, label, fields) => ({ type: 'group', name, label, fields });
export const list = (name, label, max, fields, o = {}) => ({ type: 'list', name, label, max, fields, ...o }); // JSON object[] ↔ numbered groups
export const rel = (name, label, postType, o = {}) => ({ type: 'rel', name, label, postType, ...o }); // JSON slug (or slug[] when multiple) ↔ ACF post object

const hero = (o = {}) =>
  group('hero', 'Page header', [text('tag', 'Small label'), text('meta', 'Label on the right'), text('line1', 'Big title, line 1'), text('line2', 'Big title, line 2 (blue)'), area('intro', 'Intro', o)]);
const seo = [text('seoTitle', 'SEO title', { instructions: 'Browser tab and Google. " | Shopfront" is added.' })];
const head = (name, label, extra = []) => group(name, label, [text('tag', 'Small label'), text('title', 'Title'), ...extra]);
const faq = [text('question', 'Question'), area('answer', 'Answer')];

// Each page section is one "Site content" entry in WordPress, matched by its template.
export const pages = [
  {
    key: 'settings',
    title: 'Site settings',
    fields: [
      group('general', 'General', [
        text('siteName', 'Site name'),
        text('seoTitle', 'Default SEO title'),
        area('seoDescription', 'Default meta description'),
        text('email', 'Email'),
        text('city', 'City / region'),
        text('timeZone', 'Time zone', { instructions: 'IANA name, e.g. Europe/Berlin or Asia/Kolkata.' }),
        text('hours', 'Opening hours'),
        text('locationText', 'Where we are'),
        text('replyText', 'Reply time'),
        text('ctaPrimary', 'Main button text'),
        text('ctaAudit', 'Audit link text'),
      ]),
      list('nav', 'Menu link', 8, [text('label', 'Label'), text('url', 'Link', { instructions: 'e.g. /pricing. /services and /#industries get dropdowns.' })]),
      list('footerLinks', 'Footer link', 10, [text('label', 'Label'), text('url', 'Link')]),
      list('socials', 'Social profile', 6, [text('label', 'Label'), url('url', 'Link')]),
      group('header', 'Header', [text('menuLabel', 'Mobile menu: open'), text('closeLabel', 'Mobile menu: close'), text('allPrefix', 'Mobile menu: "All …" prefix'), text('remote', 'Mobile menu: after the city')]),
      group('footer', 'Footer', [
        text('sayHello', 'Contact label'),
        text('sayHelloText', 'Contact text'),
        text('shippedTag', 'Featured project label'),
        rel('shippedProject', 'Featured project', 'case_study'),
        text('tagline', 'Bottom line'),
        text('backToTop', 'Back to top'),
      ]),
      group('nextStep', '"Next step" banner', [text('tag', 'Small label'), text('line1', 'Title, line 1'), text('line2', 'Title, line 2')]),
      group('notFound', '404 page', [text('seoTitle', 'SEO title'), text('heading', 'Heading'), area('text', 'Text'), text('button', 'Button'), text('link', 'Link')]),
      group('form', 'Contact form', [
        text('name', 'Name label'),
        text('namePlaceholder', 'Name placeholder'),
        text('email', 'Email label'),
        text('emailPlaceholder', 'Email placeholder'),
        text('business', 'Business label'),
        text('businessPlaceholder', 'Business placeholder'),
        text('website', 'Website label'),
        text('required', '"Required" error'),
        text('invalidEmail', 'Bad email error'),
        text('industry', 'Industry label'),
        text('industryPlaceholder', 'Industry placeholder'),
        text('other', '"Other" option'),
        text('budget', 'Budget label'),
        lines('budgets', 'Budget options', { instructions: 'One per line.' }),
        text('message', 'Message label'),
        text('messagePlaceholder', 'Message placeholder'),
        text('auditMessage', 'Message pre-filled from the audit link'),
        text('privacy', 'Privacy note'),
        text('submit', 'Send button'),
        text('thanks', 'Thank-you title'),
        area('thanksText', 'Thank-you text'),
      ]),
    ],
  },
  {
    key: 'home',
    title: 'Home page',
    fields: [
      group('hero', 'Hero', [
        lines('meta', 'Top labels', { instructions: 'Three lines.' }),
        area('headline', 'Headline'),
        area('subtext', 'Text under the headline'),
        image('image', 'Big photo'),
        text('imageAlt', 'Big photo description'),
        text('bandLabel', 'Photo label'),
        area('bandTitle', 'Photo title'),
      ]),
      group('zoom', 'Scroll-zoom photos', [
        text('label', 'Top label'),
        text('word1', 'Left word'),
        text('word2', 'Right word'),
        list('images', 'Photo', 6, [image('image', 'Photo'), text('alt', 'Description')]),
      ]),
      group('industries', 'Industries section', [text('tag', 'Small label'), text('line1', 'Title, line 1'), text('line2', 'Title, line 2'), text('cardLink', 'Card link text')]),
      group('services', 'Services section', [text('tag', 'Small label'), text('line1', 'Title, line 1'), text('line2', 'Title, line 2'), text('link', 'Link'), text('button', 'Button')]),
      group('process', 'Process section', [
        text('line1', 'Title, line 1'),
        text('line2', 'Title, line 2'),
        list('steps', 'Step', 4, [text('label', 'Label'), text('title', 'Title'), area('text', 'Text')]),
      ]),
      group('work', 'Work section', [area('title', 'Title'), text('whatTag', '"What we do" label'), area('whatText', '"What we do" text'), text('availabilityTag', 'Availability label'), text('availabilityText', 'Availability text'), text('link', 'Link')]),
      group('pricing', 'Packages section', [
        text('tag', 'Small label'),
        text('line1', 'Title, line 1'),
        text('line2', 'Title, line 2'),
        text('includedTag', '"Always included" label'),
        lines('included', 'Always included', { instructions: 'One per line.' }),
        area('note', 'Note'),
        text('link', 'Link'),
      ]),
      group('testimonials', 'Testimonials section', [
        bool('show', 'Show testimonials', { instructions: 'Only with real quotes the clients approved.' }),
        text('tag', 'Small label'),
        text('line1', 'Title, line 1'),
        text('line2', 'Title, line 2'),
      ]),
      group('faq', 'FAQ section', [text('tag', 'Small label'), text('title', 'Title'), area('intro', 'Intro'), list('items', 'FAQ', 8, faq)]),
      head('blog', 'Blog section', [area('aside', 'Text'), text('link', 'Link')]),
      group('contact', 'Contact section', [text('tag', 'Small label'), area('title', 'Title')]),
    ],
  },
  {
    key: 'about',
    title: 'About page',
    fields: [
      ...seo,
      hero(),
      group('story', 'Our story', [text('tag', 'Small label'), area('title', 'Title'), lines('paragraphs', 'Paragraphs', { instructions: 'One paragraph per line.' })]),
      group('values', 'Values', [text('tag', 'Small label'), text('title', 'Title'), area('intro', 'Intro'), list('items', 'Value', 4, [text('title', 'Title'), area('text', 'Text')])]),
    ],
  },
  {
    key: 'services-page',
    title: 'Services page',
    fields: [
      ...seo,
      hero(),
      text('includesLabel', '"Includes" label'),
      text('learnMore', '"Learn more" link'),
      head('process', 'Process section', [area('aside', 'Text')]),
      head('pricing', 'Packages section', [area('aside', 'Text')]),
      group('detail', 'Each service page', [
        text('heroLine2', 'Big title, line 2'),
        text('includedTag', '"What’s included" label'),
        text('includedTitle', '"What’s included" title'),
        text('processTag', 'Process label'),
        text('processTitle', 'Process title'),
        area('processAside', 'Process text'),
        text('deliverablesTag', 'Deliverables label'),
        text('deliverablesTitle', 'Deliverables title'),
      ]),
    ],
  },
  {
    key: 'industries-page',
    title: 'Industry pages',
    fields: [
      text('seoTitle', 'SEO title', { instructions: '{name} is replaced with the industry name.' }),
      text('heroTag', 'Small label'),
      text('painsTag', 'Problems label'),
      text('painsTitle', 'Problems title'),
      text('buildsTag', '"What we build" label'),
      text('buildsTitle', '"What we build" title'),
      text('servicesTag', 'Services label'),
      text('servicesTitle', 'Services title'),
      text('learnMore', '"Learn more" link'),
      text('workTag', 'Work label'),
      text('workTitle', 'Work title', { instructions: '{name} is replaced with the industry name in lower case.' }),
    ],
  },
  {
    key: 'work-page',
    title: 'Work page',
    fields: [
      ...seo,
      hero(),
      text('viewProject', '"View project" link'),
      group('detail', 'Each case study page', [
        text('back', 'Back link'),
        text('visit', '"Visit the live site" link'),
        text('client', '"Client" label'),
        text('location', '"Location" label'),
        text('sector', '"Sector" label'),
        text('role', '"What we did" label'),
        text('challenge', '"Challenge" label'),
        text('approach', '"Approach" label'),
        text('results', '"Results" label'),
      ]),
    ],
  },
  {
    key: 'pricing-page',
    title: 'Pricing page',
    fields: [
      ...seo,
      hero(),
      head('packages', 'Packages section', [area('aside', 'Text')]),
      head('included', '"Always included" section', [lines('extras', 'Extra items (after the home page list)', { instructions: 'One per line.' })]),
    ],
  },
  {
    key: 'blog-page',
    title: 'Blog page',
    fields: [
      ...seo,
      hero(),
      group('detail', 'Each post page', [
        text('back', 'Back link'),
        text('takeaways', '"Key takeaways" label'),
        text('toc', '"On this page" label'),
        text('faqTitle', 'FAQ title'),
        area('faqIntro', 'FAQ intro'),
        text('helpTag', '"How we can help" label'),
        text('industryLink', 'Industry link', { instructions: '{name} is replaced with the industry name in lower case.' }),
        text('readPost', '"Read the post" link'),
        text('keepReading', '"Keep reading" title'),
        text('allPosts', '"All posts" link'),
      ]),
    ],
  },
  {
    key: 'contact-page',
    title: 'Contact page',
    fields: [...seo, hero(), text('emailLabel', 'Email label'), text('whereLabel', '"Where we are" label'), text('timeLabel', 'Local time label'), text('elsewhereLabel', 'Social links label')],
  },
  {
    key: 'privacy-page',
    title: 'Privacy page',
    fields: [...seo, hero({ instructions: '{email} is replaced with the site email.' }), list('clauses', 'Section', 10, [text('title', 'Title'), area('text', 'Text', { instructions: '{email} is replaced with the site email.' })])],
  },
];

// Lists edited as their own post types. Title and slug come from the post; order from "Order" (page attributes).
export const collections = [
  {
    key: 'services',
    postType: 'service',
    titleKey: 'title',
    fields: [
      area('summary', 'Summary'),
      area('description', 'Meta description'),
      text('tags', 'Tags line', { instructions: 'e.g. Logo · Identity · Guidelines' }),
      image('image', 'Photo'),
      text('imageAlt', 'Photo description'),
      lines('included', 'What’s included', { instructions: 'One per line.' }),
      lines('deliverables', 'Deliverables', { instructions: 'One per line.' }),
      list('faqs', 'FAQ', 5, faq),
    ],
  },
  {
    key: 'industries',
    postType: 'industry',
    titleKey: 'name',
    fields: [
      area('card', 'Home page card text'),
      area('description', 'Meta description'),
      group('hero', 'Page header', [text('line1', 'Big title, line 1'), text('line2', 'Big title, line 2'), area('intro', 'Intro')]),
      lines('pains', 'Problems', { instructions: 'One per line.' }),
      list('builds', 'What we build', 4, [text('title', 'Title'), area('text', 'Text')]),
      rel('services', 'Services that help most', 'service', { multiple: true }),
      list('faqs', 'FAQ', 5, faq),
    ],
  },
  {
    key: 'testimonials',
    postType: 'testimonial',
    titleKey: 'name',
    fields: [area('quote', 'Quote'), text('role', 'Sector · city')],
  },
  {
    key: 'plans',
    postType: 'plan',
    titleKey: 'name',
    fields: [text('term', 'Timeline'), text('price', 'Price'), text('per', 'Price note'), area('text', 'Text'), lines('features', 'Features', { instructions: 'One per line.' }), text('cta', 'Button text'), bool('featured', 'Highlight this package')],
  },
];

// Blog posts and case studies are synced to Markdown by wp-sync.mjs; these are only their ACF fields.
export const postFields = [
  text('seo_title', 'SEO title', { instructions: 'Max 48 characters. Empty uses the post title.', maxlength: 48 }),
  area('meta_description', 'Meta description', { instructions: 'Max 160 characters. Empty uses the excerpt.', maxlength: 160 }),
  { type: 'select', name: 'article_type', label: 'Type', choices: ['Guide', 'Article', 'Checklist'], default: 'Article' },
  area('keywords', 'Keywords', { instructions: 'One per line, up to 5.' }),
  rel('industry', 'Industry', 'industry'),
  rel('services', 'Related services', 'service', { multiple: true }),
  area('takeaways', 'Key takeaways', { instructions: 'One per line, up to 6.' }),
  ...[1, 2, 3, 4, 5].flatMap((i) => [text(`faq_${i}_question`, `FAQ ${i}: question`), area(`faq_${i}_answer`, `FAQ ${i}: answer`)]),
];

export const caseStudyFields = [
  num('order', 'Order', { instructions: 'Lower numbers show first.', required: true }),
  text('sector', 'Sector', { required: true }),
  rel('industry', 'Industry', 'industry'),
  text('location', 'Location', { required: true }),
  url('url', 'Live website', { required: true }),
  text('year', 'Year'),
  area('summary', 'Summary', { required: true }),
  text('services', 'Services', { instructions: 'e.g. Website · Brand', required: true }),
  text('client', 'Client', { instructions: 'Empty uses the title.' }),
  text('role', 'Our role', { required: true }),
  area('challenge', 'Challenge', { required: true }),
  area('approach', 'Approach', { required: true }),
  ...[1, 2, 3].flatMap((i) => [text(`result_${i}_value`, `Result ${i}: number`, { instructions: 'Only real, client-approved numbers.' }), text(`result_${i}_label`, `Result ${i}: label`)]),
  image('gallery_1', 'Gallery image 1'),
  image('gallery_2', 'Gallery image 2'),
];

export const template = (key) => `sf-${key}`;
