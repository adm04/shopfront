import { EMAIL } from './site';

export const about = {
  hero: {
    tag: 'About',
    meta: '(EU-based, remote)',
    lines: ['Small team,', 'local focus.'] as [string, string],
    intro: 'Shopfront helps local and small businesses look great online, get found on Google and turn visitors into customers.',
  },
  story: {
    title: 'Good local businesses deserve websites as good as their work.',
    paragraphs: [
      'Shopfront is a small, EU-based team of designers and developers. We work remotely with businesses across Europe, the UK and India.',
      'Our clients are roofers, dentists, gyms, tutors and shops: people who are great at what they do and want more customers, not more jargon. We build the website, get it found on Google, and stay on to keep it working.',
    ],
  },
  values: [
    { title: 'Plain talk', text: 'No jargon. We explain everything in words that make sense.' },
    { title: 'Results first', text: 'Every page has one job: more calls, bookings or sales.' },
    { title: 'Fixed prices', text: 'You know the cost before we start. No surprise invoices.' },
    { title: 'Here after launch', text: 'We keep your site fast, safe and up to date.' },
  ],
};

export const servicesPage = {
  hero: {
    tag: 'Services',
    meta: '(5 services, 1 team)',
    lines: ['Everything you', 'need online.'] as [string, string],
    intro: 'Brand, website, hosting, SEO and AI agents, all from one team. Pick one, or let us handle it all.',
  },
};

export const workPage = {
  tag: 'Work',
  meta: '(Selected clients)',
  lines: ['Selected', 'work.'] as [string, string],
  intro: 'Websites, brands and growth for local and small businesses.',
};

export const privacy = {
  tag: 'Legal',
  meta: '(Updated 29 November 2026)',
  lines: ['Privacy', 'policy.'] as [string, string],
  intro: 'How Shopfront collects, uses and protects the information you share with us through this website.',
  clauses: [
    {
      title: 'What we collect',
      text: 'When you contact us we collect your name, email, business details and anything you choose to tell us about your project. We may also collect anonymous usage data, such as pages visited and device type, to understand how the site is used.',
    },
    {
      title: 'How we use it',
      text: 'We use your details only to reply to your enquiry and, if we work together, to run the project. We never sell your data.',
    },
    {
      title: 'Cookies',
      text: 'This site does not use advertising or tracking cookies. It only stores a small setting in your browser so the intro animation is skipped on repeat visits.',
    },
    {
      title: 'Keeping it safe',
      text: 'Your information is stored with trusted providers and kept only as long as needed for the purpose it was collected.',
    },
    {
      title: 'Your rights',
      text: `You can ask to see, correct or delete the information we hold about you at any time by writing to ${EMAIL}.`,
    },
  ],
};

export const pricingPage = {
  hero: {
    tag: 'Pricing',
    meta: '(Three ways to start)',
    lines: ['Clear scope,', 'honest prices.'] as [string, string],
    intro: 'Three simple packages with a fixed price agreed before we start. Not sure which fits? Book a free call.',
  },
  extras: ['Fixed price agreed up front, with no surprise invoices', 'Plain-English updates every week'],
};

export const blogPage = {
  tag: 'Blog',
  meta: '(Notes for local businesses)',
  lines: ['Plain-English', 'growth notes.'] as [string, string],
  intro: 'Practical guides on websites, local SEO and AI for small businesses. No jargon, no fluff, just what to do next.',
};
