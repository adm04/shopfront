<?php
$t = $home['services'];
$c = 'data-astro-cid-llfaw2b6';
?>
<section class="relative bg-fog" data-cursor="What we do" data-services <?php echo $c; ?>>
  <div class="container-x mx-auto flex max-w-[1680px] flex-col gap-12 pt-10 pb-24 md:pb-[120px] xl:gap-[88px] xl:pb-[200px]" <?php echo $c; ?>>
    <div class="flex flex-col items-center gap-5 md:gap-6 xl:gap-7" <?php echo $c; ?>>
      <p class="tag" <?php echo $c; ?>><?php sf_e($t['tag']); ?></p>
      <?php sf_part('big-title', ['lines' => [$t['line1'], $t['line2']]]); ?>
      <a href="<?php echo esc_url(sf_url('/services')); ?>" class="text-link type-small" <?php echo $c; ?>><?php sf_e($t['link']); ?></a>
    </div>
    <ul class="line-b" data-services-list <?php echo $c; ?>>
      <?php foreach (sf_collection('services') as $i => $s) : $link = sf_url("/services/{$s['slug']}"); ?>
      <li data-preview="<?php echo esc_url(sf_img_url($s['image'], 'medium_large')); ?>" class="service-row group relative flex flex-col pt-7 pb-8 md:flex-row md:gap-8 md:pt-11 md:pb-[52px] xl:gap-10" data-service-row <?php echo $c; ?>>
        <span class="pointer-events-none absolute inset-x-0 top-0 h-px bg-line" <?php echo $c; ?>></span>
        <span class="service-row__line pointer-events-none absolute -bottom-px left-0 z-[2] h-px w-0 bg-cobalt" <?php echo $c; ?>></span>
        <div class="flex flex-1 flex-col gap-3.5 xl:flex-row xl:gap-10" <?php echo $c; ?>>
          <div class="flex flex-1 gap-4 md:gap-6" <?php echo $c; ?>>
            <p class="service-row__num type-label w-10 shrink-0 text-muted" <?php echo $c; ?>><?php echo sf_pad($i + 1); ?></p>
            <h3 class="service-row__title type-h2 flex-1" <?php echo $c; ?>><a href="<?php echo esc_url($link); ?>" <?php echo $c; ?>><?php sf_e($s['title']); ?></a></h3>
          </div>
          <div class="flex flex-1 flex-col gap-3 pl-14 md:gap-[18px] md:pl-16 xl:pt-1.5 xl:pl-0" <?php echo $c; ?>>
            <p class="service-row__summary type-body max-w-[380px] text-muted [text-wrap:pretty]" <?php echo $c; ?>><?php sf_e($s['summary']); ?></p>
            <p class="type-label text-muted" <?php echo $c; ?>><?php sf_e($s['tags']); ?></p>
          </div>
        </div>
        <div class="relative mt-6 ml-14 h-[220px] overflow-clip md:hidden" data-img-reveal <?php echo $c; ?>>
          <?php echo sf_img($s['image'], $s['imageAlt'], ['class' => 'absolute inset-0 size-full object-cover', 'sizes' => 'calc(100vw - 88px)', 'data-astro-cid-llfaw2b6' => true]); ?>
        </div>
        <div class="hidden h-px w-[200px] shrink-0 md:block xl:w-[280px]" data-media-slot <?php echo $c; ?>></div>
        <div class="service-row__btn hidden md:block" <?php echo $c; ?>>
          <?php sf_part('button', ['label' => $t['button'], 'href' => "/services/{$s['slug']}", 'variant' => 'secondary', 'cid' => 'llfaw2b6']); ?>
        </div>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="services-preview pointer-events-none" aria-hidden="true" data-services-preview <?php echo $c; ?>></div>
</section>
