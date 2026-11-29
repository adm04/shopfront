import type { ImageMetadata } from 'astro';
import { withBase } from '@/utils/url';
import brandImg from '@/assets/images/service-brand-design.jpg';
import webImg from '@/assets/images/service-websites.jpg';
import hostingImg from '@/assets/images/service-hosting.jpg';
import seoImg from '@/assets/images/service-seo.jpg';
import aiImg from '@/assets/images/service-ai-agents.jpg';

export type ServiceSlug = 'brand-design' | 'websites' | 'hosting-maintenance' | 'seo' | 'ai-agents';

// To add a service, add one entry here (and its slug to ServiceSlug).
export const services: {
  slug: ServiceSlug;
  title: string;
  summary: string;
  description: string;
  tags: string;
  image: ImageMetadata;
  imageAlt: string;
  included: string[];
  deliverables: string[];
  faqs: { question: string; answer: string }[];
}[] = [
  {
    slug: 'brand-design',
    title: 'Brand design',
    summary: 'A logo and look that make you the obvious, trusted choice in your area.',
    description: 'Logo, brand identity and brand guidelines for small and local businesses. Look professional everywhere customers see you.',
    tags: 'Logo · Identity · Guidelines',
    image: brandImg,
    imageAlt: 'Brand identity example: logo, app icon and business cards',
    included: [
      'A short call to learn about your business and customers',
      'Logo design, with two rounds of changes',
      'Colours and fonts that work on signs, vans and screens',
      'Business card, social and email templates',
    ],
    deliverables: ['Logo files for print and web', 'Brand guidelines (PDF)', 'Social media and print templates'],
    faqs: [
      { question: 'Can you refresh my current logo instead of starting over?', answer: 'Yes. If people already know your logo, a refresh often works better than a brand-new one.' },
      { question: 'Do I own the logo?', answer: 'Yes. You get all the files and full ownership once the project is paid.' },
    ],
  },
  {
    slug: 'websites',
    title: 'Website design & development',
    summary: 'A fast, mobile-first website that turns visitors into calls, bookings and sales.',
    description: 'Website design and development for small businesses. Fast, mobile-friendly sites built to bring in calls, bookings and sales.',
    tags: 'Design · Build · Mobile-first',
    image: webImg,
    imageAlt: 'Roofing company website design on desktop',
    included: [
      'A plan for your pages, based on what your customers ask',
      'Custom design that matches your brand',
      'Booking, quote or contact forms that land in your inbox',
      'Simple editing, so you can change text and photos yourself',
    ],
    deliverables: ['A live website on your own domain', 'Contact, booking or quote forms', 'A short training video for your team'],
    faqs: [
      { question: 'How long does a website take?', answer: 'Most small business sites go live in 2–6 weeks, depending on size and how fast we get your content.' },
      { question: 'Can I update the site myself?', answer: 'Yes. You can change text, photos and prices without calling us.' },
    ],
  },
  {
    slug: 'hosting-maintenance',
    title: 'Hosting & maintenance',
    summary: 'We keep your site online, fast, secure and up to date, so you never have to think about it.',
    description: 'Website hosting, security, backups and updates for small businesses. Your site stays fast and online while you run your business.',
    tags: 'Hosting · Security · Updates',
    image: hostingImg,
    imageAlt: 'Technician checking servers in a data centre',
    included: [
      'Fast, secure hosting and SSL certificate',
      'Daily backups and uptime monitoring',
      'Software and security updates',
      '2 hours of small changes each month',
    ],
    deliverables: ['Hosting and domain setup', 'Monthly health report', 'Priority support by email'],
    faqs: [
      { question: 'What happens if my site goes down?', answer: 'We get an alert and fix it, usually before you notice.' },
      { question: 'Can you host a site you didn’t build?', answer: 'Usually, yes. We’ll check it first and tell you if anything needs fixing.' },
    ],
  },
  {
    slug: 'seo',
    title: 'SEO',
    summary: 'Show up when local customers search, on Google and on Google Maps.',
    description: 'Local SEO, Google Business Profile and on-page SEO for small businesses. Get found by customers searching nearby.',
    tags: 'Local SEO · Google Business Profile · On-page',
    image: seoImg,
    imageAlt: 'A search bar bridging a business and its customers: stay visible',
    included: [
      'Google Business Profile setup and optimisation',
      'Local pages for the areas you serve',
      'On-page fixes: titles, speed, headings and content',
      'A simple plan to get more reviews',
    ],
    deliverables: ['SEO audit and action plan', 'Optimised Google Business Profile', 'Monthly ranking and traffic report'],
    faqs: [
      { question: 'How soon will I see results?', answer: 'Google Maps changes can show in a few weeks. Bigger ranking gains usually take 3–6 months. We won’t promise a #1 spot, and no one honest will.' },
      { question: 'Do I need to write blog posts?', answer: 'Not always. For local businesses, a strong Google profile and good service pages matter more.' },
    ],
  },
  {
    slug: 'ai-agents',
    title: 'AI agents',
    summary: 'A chatbot and booking assistant that answers customers 24/7 and captures every lead.',
    description: 'AI chatbots, booking assistants and lead capture for small businesses. Answer customers 24/7 and never miss a lead.',
    tags: 'Chatbots · Booking · Automations',
    image: aiImg,
    imageAlt: 'Friendly AI assistant robot working on a laptop',
    included: [
      'A chat assistant trained on your services, prices and FAQs',
      'Booking or quote requests sent straight to you',
      'Simple automations, like follow-up emails and reminders',
      'Hand-off to a real person when needed',
    ],
    deliverables: ['AI assistant on your website', 'Lead and booking notifications', 'Monthly conversation report'],
    faqs: [
      { question: 'Will it say something wrong to my customers?', answer: 'It only answers from information you approve, and it hands tricky questions to you.' },
      { question: 'Do I need technical knowledge?', answer: 'No. We set it up, train it and keep it updated.' },
    ],
  },
];

export const SERVICE_LINKS = services.map((s) => ({ label: s.title, href: withBase(`/services/${s.slug}`) }));
