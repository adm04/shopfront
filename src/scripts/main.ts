import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { prefersReducedMotion } from './lib/dom';
import { initSmoothScroll } from './smooth-scroll';
import { initAdaptiveHeader, initBackToTop, initMarkHover, initPageTransition, runLoader } from './site';
import { initMenu } from './menu';
import { initCrosshair } from './crosshair';
import { initKineticWordmarks } from './kinetic-wordmark';
import { initBlockReveals, initImageReveals, initReveals, initTextReveals } from './reveals';
import { initChromeBlob, initExpandMedia, initHeroMeta } from './hero';
import { initServicesPreview } from './services-preview';
import { initZoomReveal } from './zoom-reveal';
import { initCardParallax } from './card-parallax';
import { initPixelEdges, initProcessLines } from './process';
import { initQuoteDeck } from './quote-deck';
import { initContactForms } from './contact-form';

gsap.registerPlugin(ScrollTrigger);

initMenu();
initContactForms();
initKineticWordmarks();
initAdaptiveHeader();
initBackToTop();

if (!prefersReducedMotion()) {
  initSmoothScroll();
  initPageTransition();
  runLoader();
  initMarkHover();
  initCrosshair();
  initHeroMeta();
  initReveals();
  initBlockReveals();
  initImageReveals();
  document.fonts.ready.then(initTextReveals);
  initServicesPreview();
  initCardParallax();
  initQuoteDeck();
  document.fonts?.ready.then(() => ScrollTrigger.refresh());
  window.addEventListener('load', () => ScrollTrigger.refresh());
}
initChromeBlob();
initExpandMedia();
initZoomReveal();
initPixelEdges();
initProcessLines();
