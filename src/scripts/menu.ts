import { lockScroll } from './smooth-scroll';

export function initMenu() {
  const menu = document.querySelector<HTMLElement>('[data-menu]');
  const toggle = menu?.querySelector<HTMLButtonElement>('[data-menu-toggle]');
  if (!menu || !toggle) return;

  const setOpen = (open: boolean) => {
    if (open === menu.classList.contains('is-open')) return;
    menu.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
    lockScroll(open);
  };

  toggle.addEventListener('click', () => setOpen(!menu.classList.contains('is-open')));
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && menu.classList.contains('is-open')) {
      setOpen(false);
      toggle.focus();
    }
  });
  document.addEventListener('pointerdown', (e) => {
    if (menu.classList.contains('is-open') && !menu.contains(e.target as Node)) setOpen(false);
  });
  window.matchMedia('(min-width: 1200px)').addEventListener('change', (e) => e.matches && setOpen(false));
}
