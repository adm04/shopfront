<?php
$h = $home['hero'];
$g = sf_settings()['general'];
$c = 'data-astro-cid-5ivlo7vc';
?>
<section class="relative bg-fog" data-cursor="Scroll" <?php echo $c; ?>>
  <div class="container-x mx-auto flex max-w-[1680px] flex-col gap-7 bg-fog pt-[88px] pb-10 md:min-h-screen md:pt-24 md:pb-12 xl:pt-[108px] xl:pb-16" <?php echo $c; ?>>
    <div class="type-label grid grid-cols-2 gap-x-4 line-b pb-4 md:grid-cols-3 md:gap-x-10" <?php echo $c; ?>>
      <?php foreach ($h['meta'] as $i => $text) : ?>
      <p class="<?php sf_a(sf_cls('hero-meta', $i === 1 ? 'max-md:hidden' : '', $i === 2 ? 'text-right' : '')); ?>" data-hero-meta="<?php echo $i; ?>" <?php echo $c; ?>><?php sf_e($text); ?></p>
      <?php endforeach; ?>
    </div>
    <div class="hero-mask relative isolate pb-3" <?php echo $c; ?>>
      <div class="pointer-events-none absolute inset-0" aria-hidden="true" <?php echo $c; ?>>
        <div class="hero-blob absolute left-1/2" data-blob <?php echo $c; ?>></div>
      </div>
      <div class="relative mix-blend-multiply" <?php echo $c; ?>>
        <?php sf_part('kinetic-wordmark', ['text' => $g['siteName'], 'color' => 'var(--color-cobalt)']); ?>
      </div>
    </div>
    <div class="min-h-6 flex-1 max-md:hidden" aria-hidden="true" <?php echo $c; ?>></div>
    <div class="flex flex-col gap-7 max-md:pt-6 xl:flex-row xl:items-end xl:justify-between xl:gap-10" <?php echo $c; ?>>
      <h1 class="type-h1 [text-wrap:balance] xl:w-[880px] xl:shrink-0" data-reveal data-reveal-amount="0.15" <?php echo $c; ?>>
        <span class="block" data-text-reveal="line" data-tr-blur="10" data-tr-y="28" data-tr-stagger="0.05" <?php echo $c; ?>><?php sf_e($h['headline']); ?></span>
      </h1>
      <div class="flex flex-col gap-6 md:w-[520px] xl:w-[440px]" <?php echo $c; ?>>
        <p class="type-body text-muted" <?php echo $c; ?>><?php sf_e($h['subtext']); ?></p>
        <div class="flex flex-wrap items-center gap-6" <?php echo $c; ?>>
          <?php sf_part('button', ['label' => $g['ctaPrimary'], 'href' => '/contact', 'cid' => '5ivlo7vc']); ?>
          <a href="<?php echo esc_url(sf_url('/contact?audit=1')); ?>" class="text-link type-small" <?php echo $c; ?>><?php sf_e($g['ctaAudit']); ?></a>
        </div>
      </div>
    </div>
  </div>
  <div class="relative h-[70vh] md:h-[80vh] xl:h-screen" data-cursor-dark data-expand <?php echo $c; ?>>
    <div class="absolute inset-0 overflow-hidden" data-expand-frame <?php echo $c; ?>>
      <div class="absolute inset-0 origin-center" data-expand-media <?php echo $c; ?>>
        <?php echo sf_img($h['image'], $h['imageAlt'], ['class' => 'absolute inset-0 size-full object-cover', 'sizes' => '100vw', 'data-astro-cid-5ivlo7vc' => true]); ?>
      </div>
      <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(#0000_35%,#000000c2_100%)]" aria-hidden="true" <?php echo $c; ?>></div>
      <div class="absolute inset-x-0 bottom-0 container-x mx-auto flex max-w-[1680px] flex-col gap-4 pb-10 text-paper md:pb-14 xl:pb-20" data-reveal <?php echo $c; ?>>
        <p class="type-label text-mindaro" <?php echo $c; ?>><?php sf_e($h['bandLabel']); ?></p>
        <h2 class="type-h1 max-w-[900px] [text-wrap:balance]" <?php echo $c; ?>><?php sf_e($h['bandTitle']); ?></h2>
      </div>
    </div>
  </div>
</section>
