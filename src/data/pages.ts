import { EMAIL } from './site';

export const about = {
  hero: {
    tag: 'About',
    meta: '([City])',
    lines: ['Small team,', 'local focus.'] as [string, string],
    intro: 'Shopfront helps local and small businesses look great online, get found on Google and turn visitors into customers.',
  },
  story: {
    title: '[Your story headline: why you started Shopfront]',
    paragraphs: ['[Story paragraph 1: who you are and where you work]', '[Story paragraph 2: who you help and why]'],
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
  meta: '([Years])',
  lines: ['Selected', 'work.'] as [string, string],
  intro: 'Websites, brands and growth for local and small businesses.',
};

export const privacy = {
  tag: 'Legal',
  meta: '(Updated [date])',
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
      text: '[Describe the cookies and analytics this site uses.]',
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
