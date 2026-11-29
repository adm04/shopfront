import type { ImageMetadata } from 'astro';
import zoom1 from '@/assets/images/zoom-1.jpg';
import zoom2 from '@/assets/images/zoom-2.jpg';
import zoom3 from '@/assets/images/zoom-3.jpg';
import zoom4 from '@/assets/images/zoom-4.jpg';
import zoom5 from '@/assets/images/zoom-5.jpg';
import zoom6 from '@/assets/images/zoom-6.jpg';

// The six photos that swap while the scroll-zoom section opens up.
export const zoomImages: { src: ImageMetadata; alt: string }[] = [
  { src: zoom1, alt: 'A glowing open door in a dark field at dusk' },
  { src: zoom2, alt: 'Two hands meeting in a handshake under a blue sky' },
  { src: zoom3, alt: 'Two people in knit sweaters against a deep blue sky' },
  { src: zoom4, alt: 'Silhouette of a person in profile against a blue sky' },
  { src: zoom5, alt: 'A single white cloud in a calm blue sky' },
  { src: zoom6, alt: 'Blue sports court with white lines behind a chain-link fence' },
];

export const heroMeta = ['Every business has a shopfront. We build its online version.', 'Brand · Web · SEO · AI agents', 'EU-based & remote · Booking from January 2027'];

export const hero = {
  headline: 'More calls, more bookings, more sales. From a website that works as hard as you do.',
  subtext: 'We design, build and grow websites for local businesses, from roofers to cafés.',
};

export const steps = [
  { label: '01 — Week 1', title: 'Discover', text: 'A free call to learn your business, your customers and what you need the website to do.' },
  { label: '02 — Weeks 2–3', title: 'Design', text: 'We design your brand and pages. You see progress every week and tell us what to change.' },
  { label: '03 — Weeks 4–6', title: 'Build & launch', text: 'We build, test and launch your site, and set up Google so customers can find you.' },
  { label: '04 — Ongoing', title: 'Grow & maintain', text: 'We keep it fast, secure and updated, and keep improving your results month by month.' },
];

// DRAFT wording: these clients gave positive feedback, but the quotes below are not their words yet.
// EU law (Omnibus Directive) bans publishing invented reviews. Replace each quote with the client's
// own words (or get their OK on this wording), then set testimonialsApproved to true to show the section.
export const testimonialsApproved = false;

export const testimonials = [
  { quote: 'Patients find us fast and book in a couple of taps. The new site made a real difference to our emergency calls.', name: 'Night & Day Emergency Dentist', role: 'Dental · Birmingham' },
  { quote: 'Clear, professional and easy to use on a phone. The quote form brings us better enquiries than ever.', name: 'Watkins Flat Roofing', role: 'Roofing · Hertfordshire & London' },
  { quote: 'Our classes and all three branches finally make sense online, and free-trial sign-ups come straight to us.', name: 'Living Well Fitness Studio', role: 'Fitness · Kolkata' },
  { quote: 'A calm, premium store that hotels trust. Ordering samples and custom sizes is now simple.', name: 'Olive Hometex', role: 'E-commerce · Stuttgart' },
  { quote: 'Parents can see what we offer and book a free assessment in minutes.', name: 'Propel Learning', role: 'Education · London' },
  { quote: 'Booking is easier, and new patients tell us the website helped them choose us.', name: 'City Dental Nottingham', role: 'Dental · Nottingham' },
];

export const included = ['A free call before any proposal', 'Mobile-first, fast websites', 'You own your site, domain and files'];

// Prices in EUR, excluding VAT. Edit `price` and `per` to change them.
export const plans = [
  {
    name: 'Starter',
    term: '2–3 weeks',
    price: '€1,490',
    per: 'one-off',
    text: 'A professional website to get you found and get the phone ringing.',
    features: ['Up to 5 pages', 'Mobile-first design', 'Contact or quote form', 'Google Business Profile setup', 'Basic on-page SEO'],
    cta: 'Book a free call',
    featured: false,
  },
  {
    name: 'Growth',
    term: '4–6 weeks',
    price: '€3,490',
    per: 'one-off + €149/mo',
    text: 'Brand, website and local SEO to win more customers in your area.',
    features: ['Logo and brand refresh', 'Up to 10 pages', 'Online booking or quote system', 'Local SEO setup', 'Hosting and maintenance'],
    cta: 'Book a free call',
    featured: true,
  },
  {
    name: 'Full-service',
    term: 'Ongoing',
    price: '€590',
    per: 'per month',
    text: 'Everything we do, including an AI assistant, so you can focus on running the business.',
    features: ['Everything in Growth', 'AI chat and booking assistant', 'Monthly SEO work and reports', 'Unlimited small updates', 'Priority support, 12-month plan'],
    cta: 'Book a free call',
    featured: false,
  },
];

export const faqs = [
  {
    question: 'How much does a website cost?',
    answer: 'Most projects fall between €1,490 and €5,000, depending on pages and features. You get a fixed price before we start, with no surprise invoices.',
  },
  {
    question: 'How long does it take?',
    answer: 'A typical small business website goes live in 2–6 weeks. Bigger projects with branding or online stores take a bit longer.',
  },
  {
    question: 'Who looks after the site after launch?',
    answer: 'We can. Our maintenance plan covers hosting, security, backups, updates and small changes. Or we hand everything over to you.',
  },
  {
    question: 'When will I see results from SEO?',
    answer: 'Google Maps improvements often show in a few weeks. Bigger ranking gains usually take 3–6 months. We report progress every month.',
  },
  {
    question: 'What can an AI agent do for my business?',
    answer: 'It answers customer questions 24/7, books appointments, collects quote requests and sends them straight to you, so you never miss a lead.',
  },
];
