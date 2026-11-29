import type { ServiceSlug } from './services';

// To add a niche, add one entry here. Its page, nav link, homepage card and form option are generated from it.
export const industries: {
  slug: string;
  name: string;
  card: string;
  description: string;
  hero: { lines: [string, string]; intro: string };
  pains: string[];
  builds: { title: string; text: string }[];
  services: ServiceSlug[];
  faqs: { question: string; answer: string }[];
}[] = [
  {
    slug: 'roofing',
    name: 'Roofing & home services',
    card: 'Quote forms and local SEO that bring in jobs, not just clicks.',
    description: 'Websites, local SEO and quote forms for roofers and home service businesses. Get found on Google and turn visits into booked jobs.',
    hero: {
      lines: ['More calls,', 'more booked jobs.'],
      intro: 'We build websites for roofers and home service pros that show up on Google, earn trust fast and make it easy to ask for a quote.',
    },
    pains: [
      'Homeowners pick whoever shows up first on Google Maps.',
      'Your old site looks bad on a phone, so people leave.',
      'Quote requests come in by text, email and voicemail and get lost.',
      'Competitors with worse work have better reviews online.',
    ],
    builds: [
      { title: 'Instant quote form', text: 'A short form that asks the right questions, so you can price the job before you call back.' },
      { title: 'Click-to-call everywhere', text: 'One tap from any page to your phone. Most of your customers are on mobile.' },
      { title: 'Service area pages', text: 'A page for each town you cover, so you show up when people search nearby.' },
      { title: 'Before & after gallery', text: 'Real photos of your work, the best proof you can give.' },
    ],
    services: ['websites', 'seo', 'ai-agents', 'hosting-maintenance'],
    faqs: [
      { question: 'Can you help me show up on Google Maps?', answer: 'Yes. We set up and optimise your Google Business Profile and build local pages for the areas you serve.' },
      { question: 'Can people request a quote at night?', answer: 'Yes. The quote form works 24/7, and an AI assistant can answer common questions and collect details while you sleep.' },
      { question: 'I don’t have good photos. Is that a problem?', answer: 'No. We can start with what you have and show you how to take simple job photos that sell.' },
    ],
  },
  {
    slug: 'dental',
    name: 'Dental clinics',
    card: 'Online booking and a site that puts nervous patients at ease.',
    description: 'Websites, online booking and local SEO for dental clinics. Fill your chair with new patients from Google.',
    hero: {
      lines: ['A fuller chair,', 'fewer phone calls.'],
      intro: 'We build dental websites that patients trust, with online booking that fills your calendar without tying up the front desk.',
    },
    pains: [
      'Your front desk spends hours on booking calls.',
      'New patients can’t tell your clinic apart from the one next door.',
      'Your site doesn’t show prices, treatments or the team.',
      'You rank below clinics with fewer reviews.',
    ],
    builds: [
      { title: 'Online booking', text: 'Patients pick a time that suits them, day or night. It connects to the booking tool you already use.' },
      { title: 'Treatment pages', text: 'Clear pages for each treatment, with what to expect and what it costs.' },
      { title: 'Meet the team', text: 'Friendly faces and short bios that calm nervous patients before they arrive.' },
      { title: 'Review flow', text: 'A simple way to ask happy patients for a Google review after their visit.' },
    ],
    services: ['websites', 'seo', 'ai-agents', 'brand-design'],
    faqs: [
      { question: 'Can it connect to our booking software?', answer: 'In most cases, yes. We work with the common dental booking tools, or we can set up a simple one for you.' },
      { question: 'Can an AI assistant answer patient questions?', answer: 'Yes. It can answer questions about opening hours, prices and treatments, and book appointments. Medical questions go to your team.' },
      { question: 'Will the site follow health advertising rules?', answer: 'We write the copy carefully and you approve everything before it goes live.' },
    ],
  },
  {
    slug: 'furniture',
    name: 'Furniture stores & showrooms',
    card: 'Show your range online and get more people through the door.',
    description: 'Websites, product catalogues and local SEO for furniture stores and showrooms. Turn online browsers into showroom visitors.',
    hero: {
      lines: ['Browse online,', 'buy in store.'],
      intro: 'We build furniture websites that show your range beautifully and give shoppers a reason to visit the showroom.',
    },
    pains: [
      'Shoppers research online first and you aren’t in the results.',
      'Your catalogue is out of date or not online at all.',
      'Photos don’t do your pieces justice.',
      'People don’t know your opening hours or where to park.',
    ],
    builds: [
      { title: 'Product catalogue', text: 'Your range online, sorted by room and style, easy for your team to update.' },
      { title: 'Visit & reserve', text: 'Shoppers can reserve a piece or book a showroom visit in a couple of clicks.' },
      { title: 'Store info that converts', text: 'Hours, map, parking and delivery info, right where people look for it.' },
      { title: 'Optional online checkout', text: 'Sell smaller pieces online when you’re ready.' },
    ],
    services: ['websites', 'seo', 'brand-design', 'hosting-maintenance'],
    faqs: [
      { question: 'Do I need online checkout?', answer: 'Not always. Many showrooms do better with “reserve” or “book a visit”. We’ll help you choose.' },
      { question: 'Can my team add new products?', answer: 'Yes. You get a simple editor and a short training session.' },
      { question: 'Can you take product photos?', answer: 'Yes. We can arrange a local photographer, or work from your own photos and help you take better ones.' },
    ],
  },
  {
    slug: 'ecommerce',
    name: 'E-commerce brands',
    card: 'Product pages and checkout built to turn visitors into buyers.',
    description: 'Online store design, product pages, checkout and SEO for e-commerce brands. More sales from the traffic you already have.',
    hero: {
      lines: ['More sales from', 'the same traffic.'],
      intro: 'We design and build online stores with product pages that sell and a checkout that people actually finish.',
    },
    pains: [
      'Visitors add to cart, then leave.',
      'Product pages don’t answer buyers’ questions.',
      'The store is slow, especially on phones.',
      'Your brand looks like every other store on the same theme.',
    ],
    builds: [
      { title: 'Product pages that sell', text: 'Clear photos, real benefits, sizes, shipping and reviews, all above the fold.' },
      { title: 'A smoother checkout', text: 'Fewer steps, more payment options and no surprise costs.' },
      { title: 'Fast on every phone', text: 'Quick load times keep buyers in the store and help with Google.' },
      { title: 'AI shopping assistant', text: 'Answers product and order questions 24/7 and helps people pick the right item.' },
    ],
    services: ['websites', 'brand-design', 'seo', 'ai-agents'],
    faqs: [
      { question: 'Which platform do you use?', answer: 'Usually Shopify. For special needs we use WooCommerce or build a custom store. We’ll recommend what fits your size and budget.' },
      { question: 'Can you improve my current store instead of rebuilding?', answer: 'Often, yes. We start with a free audit and tell you what will make the biggest difference.' },
      { question: 'How do I know it’s working?', answer: 'We track sales, conversion rate and abandoned carts, and share a simple monthly report.' },
    ],
  },
  {
    slug: 'cafes',
    name: 'Cafés & restaurants',
    card: 'Menus, reservations and maps that bring hungry people in.',
    description: 'Websites with menus, reservations and local SEO for cafés and restaurants. Get found nearby and fill more tables.',
    hero: {
      lines: ['Fuller tables,', 'every day.'],
      intro: 'We build café and restaurant websites with a menu people can read on a phone, easy reservations and a spot on the map.',
    },
    pains: [
      'Your menu is a blurry PDF that nobody can read on a phone.',
      'People can’t book a table without calling.',
      'You don’t show up when someone searches “café near me”.',
      'Opening hours on Google are wrong or missing.',
    ],
    builds: [
      { title: 'Mobile-friendly menu', text: 'A menu that’s easy to read and easy for you to change when the specials do.' },
      { title: 'Table reservations', text: 'Guests book in seconds. It works with the reservation tool you already use, or a simple new one.' },
      { title: 'Google Maps presence', text: 'Correct hours, photos and menu on Google, so you show up nearby.' },
      { title: 'Orders & events', text: 'Optional takeaway ordering, gift cards and event bookings.' },
    ],
    services: ['websites', 'seo', 'brand-design', 'ai-agents'],
    faqs: [
      { question: 'Can I update the menu myself?', answer: 'Yes. Changing a dish or price takes a minute, no tech skills needed.' },
      { question: 'Do you set up online ordering?', answer: 'We can connect your site to an ordering service, or add a simple one.' },
      { question: 'Can you help with Instagram too?', answer: 'We can design post templates and link your Instagram feed to the site. Day-to-day social media management isn’t part of our packages.' },
    ],
  },
  {
    slug: 'fitness',
    name: 'Gyms & fitness studios',
    card: 'Class pages and free-trial sign-ups that turn browsers into members.',
    description: 'Websites, local SEO and lead capture for gyms and fitness studios. Fill your classes and sign up more members.',
    hero: {
      lines: ['More trials,', 'more members.'],
      intro: 'We build gym and studio websites that show off your classes, prove you get results and make booking a free trial easy.',
    },
    pains: [
      'People can’t tell which classes you run, or when.',
      'Trial requests come in by DM and get lost.',
      'You have great reviews, but nobody sees them on your site.',
      'With more than one branch, people don’t know which is closest.',
    ],
    builds: [
      { title: 'Free-trial sign-up', text: 'A short form or popup that books the first visit and sends it straight to you.' },
      { title: 'Class & timetable pages', text: 'Every class explained, with times, levels and who it’s for.' },
      { title: 'Branch pages with maps', text: 'One page per location, with directions, hours and photos.' },
      { title: 'WhatsApp & call buttons', text: 'One tap to ask a question, the way your members already talk to you.' },
    ],
    services: ['websites', 'seo', 'ai-agents', 'brand-design'],
    faqs: [
      { question: 'Can people book a trial online?', answer: 'Yes. A trial form or booking tool sends every request to your phone or inbox.' },
      { question: 'Can it show our class timetable?', answer: 'Yes, and your team can update it without calling us.' },
      { question: 'We have several branches. Is that a problem?', answer: 'No. Each branch gets its own page, so it can show up in local searches.' },
    ],
  },
  {
    slug: 'education',
    name: 'Colleges & tuition centres',
    card: 'Course pages and easy enrolment that parents and students trust.',
    description: 'Websites, local SEO and enrolment forms for colleges, schools and tuition centres. More enquiries, assessments and applications.',
    hero: {
      lines: ['More enquiries,', 'more enrolments.'],
      intro: 'We build education websites that earn parents’ and students’ trust and make it easy to book an assessment or apply.',
    },
    pains: [
      'Parents can’t quickly see what you teach and who it’s for.',
      'Your accreditations and results are buried.',
      'Enquiries come in by phone only, during office hours.',
      'Students can’t find out how to apply.',
    ],
    builds: [
      { title: 'Course pages', text: 'One clear page per course or subject, with levels, timings and fees.' },
      { title: 'Book an assessment or apply', text: 'Simple forms that work on a phone, any time of day.' },
      { title: 'Trust up front', text: 'Ofsted, accreditations and parent or student reviews where people look first.' },
      { title: 'AI enquiry assistant', text: 'Answers common questions about courses, fees and dates, and passes leads to your team.' },
    ],
    services: ['websites', 'seo', 'ai-agents', 'hosting-maintenance'],
    faqs: [
      { question: 'Can parents book a free assessment online?', answer: 'Yes. The form collects the child’s age, subject and availability, and sends it to you.' },
      { question: 'Can you add our accreditations and reviews?', answer: 'Yes. We put them where parents and students look first.' },
      { question: 'Can our staff update course details?', answer: 'Yes. Courses, dates and fees are easy to edit.' },
    ],
  },
];
