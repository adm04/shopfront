<?php
$s = sf_settings();
$g = $s['general'];
$t = $s['header'];
$name = $g['siteName'];
$c = 'data-astro-cid-isef26zo';

// Menu links; /services and /#industries get dropdowns.
$path = '/' . trim(strtok($_SERVER['REQUEST_URI'] ?? '/', '?'), '/');
$home_path = rtrim((string) parse_url(home_url(), PHP_URL_PATH), '/');
if ($home_path && str_starts_with($path, $home_path)) $path = substr($path, strlen($home_path)) ?: '/';
$section = '/' . explode('/', ltrim($path, '/'))[0];
$children = fn ($url) => match ($url) {
    '/services' => array_map(fn ($x) => ['label' => $x['title'], 'url' => "/services/{$x['slug']}"], sf_collection('services')),
    '/#industries' => array_map(fn ($x) => ['label' => $x['name'], 'url' => "/industries/{$x['slug']}"], sf_collection('industries')),
    default => null,
};
$nav = array_map(fn ($l) => $l + ['children' => $children($l['url'])], $s['nav']);
$current = fn ($url) => $url === $section ? ' aria-current="page"' : '';
$current_child = fn ($url) => rtrim($path, '/') === $url ? ' aria-current="page"' : '';
?><!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php sf_head_meta(); ?>
<link rel="preload" href="<?php echo esc_url(sf_asset('fonts/geist.woff2')); ?>" as="font" type="font/woff2" crossorigin>
<script>
(function () {
  var html = document.documentElement;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return html.classList.add('no-loader');
  html.classList.add('js');
  try {
    if (sessionStorage.getItem('shopfront-loader')) html.classList.add('no-loader');
    var pt = sessionStorage.getItem('shopfront-pt');
    if (pt) {
      html.classList.add('pt-arriving');
      html.dataset.ptLabel = pt;
    }
  } catch (e) {}
})();
</script>
<?php wp_head(); ?>
</head>
<body>
<?php wp_body_open(); ?>
<div class="loader fixed inset-0 z-[2147483000] bg-cobalt" aria-hidden="true" data-loader data-astro-cid-ine6lmuv>
  <span class="loader__mark fixed top-1/2 left-1/2 size-6 text-ink" data-loader-mark data-astro-cid-ine6lmuv><?php sf_part('logo-mark', ['class' => 'size-6']); ?></span>
</div>
<div class="curtain fixed inset-0 z-[2147483000] flex items-center justify-center bg-cobalt text-ink" aria-hidden="true" data-curtain data-astro-cid-ine6lmuv>
  <div class="curtain__inner flex flex-col items-center gap-[18px]" data-astro-cid-ine6lmuv>
    <?php sf_part('logo-mark', ['class' => 'size-7']); ?>
    <span class="curtain__label flex items-center gap-2 text-[13px] leading-none font-medium tracking-[0.02em]" data-curtain-label data-astro-cid-ine6lmuv><?php sf_e($name); ?></span>
  </div>
</div>
<script>
(function () {
  var pt = document.documentElement.dataset.ptLabel;
  if (pt) document.querySelector('[data-curtain-label]').textContent = pt;
})();
</script>

<header class="header fixed inset-x-0 top-0 z-50" data-header data-menu <?php echo $c; ?>>
  <div class="header__bar flex h-16 w-full items-center gap-6 px-5 md:px-8 xl:px-10" <?php echo $c; ?>>
    <div class="flex flex-1 items-center lg:flex-none" data-logo-slot <?php echo $c; ?>>
      <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2.5" aria-label="<?php sf_a("{$name} home"); ?>" data-logo <?php echo $c; ?>>
        <span class="logo-mark relative size-6 text-ink" data-logo-mark <?php echo $c; ?>><?php sf_part('logo-mark', ['class' => 'size-6']); ?></span>
        <span class="logo-word text-[20px] leading-none font-medium tracking-[-0.04em] text-ink" <?php echo $c; ?>><?php sf_e($name); ?></span>
      </a>
    </div>

    <nav class="hidden flex-1 justify-center lg:flex" aria-label="Main" <?php echo $c; ?>>
      <ul class="desk flex items-center gap-1" <?php echo $c; ?>>
        <?php foreach ($nav as $link) : ?>
        <li class="desk__item relative" <?php echo $c; ?>>
          <a href="<?php echo esc_url(sf_url($link['url'])); ?>" class="desk__link type-small flex items-center gap-1.5 rounded-[4px] px-3 py-2"<?php echo $current($link['url']); ?> <?php echo $c; ?>><?php sf_e($link['label']); ?><?php if ($link['children']) : ?><span class="desk__caret" aria-hidden="true" <?php echo $c; ?>>+</span><?php endif; ?></a>
          <?php if ($link['children']) : ?>
          <div class="desk__drop absolute top-full left-0 pt-2" <?php echo $c; ?>>
            <ul class="flex min-w-[240px] flex-col rounded-[4px] bg-paper p-2" <?php echo $c; ?>>
              <?php foreach ($link['children'] as $ch) : ?>
              <li <?php echo $c; ?>><a href="<?php echo esc_url(sf_url($ch['url'])); ?>" class="type-small block rounded-[3px] px-3 py-2"<?php echo $current_child($ch['url']); ?> <?php echo $c; ?>><?php sf_e($ch['label']); ?></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="hidden md:flex lg:flex-none" data-cta-slot <?php echo $c; ?>>
      <?php sf_part('button', ['label' => $g['ctaPrimary'], 'href' => '/contact', 'class' => 'header-cta', 'cid' => 'isef26zo']); ?>
    </div>

    <button type="button" class="menu__bar -mr-2 flex h-11 cursor-pointer items-center gap-3 px-2 lg:hidden" aria-expanded="false" aria-controls="menu-panel" aria-label="<?php sf_a($t['menuLabel']); ?>" data-menu-toggle <?php echo $c; ?>>
      <span class="menu__label type-small relative h-[21px] text-left max-[359px]:hidden" aria-hidden="true" <?php echo $c; ?>>
        <span class="menu__label-closed" <?php echo $c; ?>><?php sf_e($t['menuLabel']); ?></span>
        <span class="menu__label-open" <?php echo $c; ?>><?php sf_e($t['closeLabel']); ?></span>
      </span>
      <span class="menu__burger relative h-[7px] w-5" aria-hidden="true" <?php echo $c; ?>>
        <span class="menu__line menu__line--top" <?php echo $c; ?>></span>
        <span class="menu__line menu__line--bottom" <?php echo $c; ?>></span>
      </span>
    </button>
  </div>

  <div id="menu-panel" class="menu__panel lg:hidden" data-menu-panel <?php echo $c; ?>>
    <div class="min-h-0" <?php echo $c; ?>>
      <div class="flex max-h-[calc(100svh-64px)] flex-col gap-7 overflow-y-auto px-5 pt-4 pb-6 md:px-8" data-lenis-prevent <?php echo $c; ?>>
        <ul class="menu__links flex flex-col" data-menu-links <?php echo $c; ?>>
          <?php foreach ($nav as $link) : ?>
          <li class="line-b" <?php echo $c; ?>>
            <?php if ($link['children']) : ?>
            <details class="menu__group" <?php echo $c; ?>>
              <summary class="type-h3 flex cursor-pointer items-center justify-between py-3"<?php echo $current($link['url']); ?> <?php echo $c; ?>><?php sf_e($link['label']); ?><span class="menu__caret type-small" aria-hidden="true" <?php echo $c; ?>>+</span></summary>
              <ul class="flex flex-col gap-1 pb-4" <?php echo $c; ?>>
                <li <?php echo $c; ?>><a href="<?php echo esc_url(sf_url($link['url'])); ?>" class="type-small block py-1.5 text-muted" <?php echo $c; ?>><?php sf_e($t['allPrefix'] . ' ' . mb_strtolower($link['label'])); ?></a></li>
                <?php foreach ($link['children'] as $ch) : ?>
                <li <?php echo $c; ?>><a href="<?php echo esc_url(sf_url($ch['url'])); ?>" class="type-small block py-1.5"<?php echo $current_child($ch['url']); ?> <?php echo $c; ?>><?php sf_e($ch['label']); ?></a></li>
                <?php endforeach; ?>
              </ul>
            </details>
            <?php else : ?>
            <a href="<?php echo esc_url(sf_url($link['url'])); ?>" class="type-h3 block py-3"<?php echo $current($link['url']); ?> <?php echo $c; ?>><?php sf_e($link['label']); ?></a>
            <?php endif; ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php sf_part('button', ['label' => $g['ctaPrimary'], 'href' => '/contact', 'class' => 'w-full justify-center md:hidden', 'cid' => 'isef26zo']); ?>
        <div class="type-label flex flex-wrap items-center justify-between gap-2" data-menu-contact <?php echo $c; ?>>
          <a href="mailto:<?php sf_a($g['email']); ?>" <?php echo $c; ?>><?php sf_e($g['email']); ?></a>
          <p class="text-muted" <?php echo $c; ?>><?php sf_e("{$g['city']} — {$t['remote']}"); ?></p>
        </div>
      </div>
    </div>
  </div>
</header>

<div class="crosshair pointer-events-none fixed inset-0 z-40 opacity-0" aria-hidden="true" data-crosshair data-astro-cid-ylirjlcr>
  <div class="kc-layer absolute inset-0 overflow-hidden" data-astro-cid-ylirjlcr>
    <div class="crosshair__v absolute inset-y-0 left-0 w-px" data-ch-v data-astro-cid-ylirjlcr></div>
    <div class="crosshair__h absolute inset-x-0 top-0 h-px" data-ch-h data-astro-cid-ylirjlcr></div>
    <div class="crosshair__plus absolute top-0 left-0 hidden size-[15px]" data-ch-plus data-astro-cid-ylirjlcr>
      <i class="absolute top-0 left-[7px] h-[15px] w-px" data-astro-cid-ylirjlcr></i>
      <i class="absolute top-[7px] left-0 h-px w-[15px]" data-astro-cid-ylirjlcr></i>
    </div>
    <div class="crosshair__label absolute top-0 left-0 w-max px-[11px] py-[7px] whitespace-nowrap" data-ch-label data-astro-cid-ylirjlcr>
      <i class="corner top-0 left-0 border-t border-l" data-astro-cid-ylirjlcr></i>
      <i class="corner top-0 right-0 border-t border-r" data-astro-cid-ylirjlcr></i>
      <i class="corner bottom-0 left-0 border-b border-l" data-astro-cid-ylirjlcr></i>
      <i class="corner right-0 bottom-0 border-r border-b" data-astro-cid-ylirjlcr></i>
      <span data-ch-text data-astro-cid-ylirjlcr><?php sf_e($name); ?></span>
    </div>
  </div>
</div>
<main id="top">
