<?php
$pr = sf_project(get_queried_object());
$t = sf_page('work-page')['detail'];
sf_meta(['title' => $pr['title'], 'description' => $pr['summary']]);
get_header();
$c = 'data-astro-cid-pznzci7v';
$facts = [[$t['client'], $pr['client']], [$t['location'], $pr['location']], [$t['sector'], $pr['sector']], [$t['role'], $pr['role']]];
?>
<section class="bg-fog px-5 pt-28 pb-12 md:px-8 md:pt-[136px] md:pb-16 lg:px-10 lg:pt-40 lg:pb-20" data-cursor="Scroll" <?php echo $c; ?>>
  <div class="mx-auto flex max-w-[1600px] flex-col gap-10" <?php echo $c; ?>>
    <a href="<?php echo esc_url(sf_url('/work')); ?>" class="text-link type-small w-max" <?php echo $c; ?>><?php sf_e($t['back']); ?></a>
    <p class="type-label flex items-center gap-2.5" <?php echo $c; ?>>
      <span class="text-cobalt-text" <?php echo $c; ?>><?php sf_e($pr['sector']); ?></span>
      <span class="text-muted" <?php echo $c; ?>>·</span>
      <span class="text-muted" <?php echo $c; ?>><?php sf_e($pr['location']); ?></span>
    </p>
    <h1 class="project-hero-title" data-text-reveal="line" data-tr-blur="8" data-tr-y="28" data-tr-stagger="0.05" <?php echo $c; ?>><?php sf_e($pr['title']); ?></h1>
    <p class="type-h4 max-w-[640px] text-muted" data-reveal <?php echo $c; ?>><?php sf_e($pr['summary']); ?></p>
    <a href="<?php echo esc_url($pr['url']); ?>" target="_blank" rel="noopener" class="text-link type-small w-max" <?php echo $c; ?>><?php sf_e($t['visit']); ?></a>
    <dl class="grid auto-rows-fr grid-cols-2 gap-6 line-t pt-6 lg:grid-cols-4" data-reveal data-reveal-delay="0.1" <?php echo $c; ?>>
      <?php foreach ($facts as [$term, $value]) : ?>
      <div class="flex flex-col gap-1.5 self-start" <?php echo $c; ?>>
        <dt class="type-label text-muted" <?php echo $c; ?>><?php sf_e($term); ?></dt>
        <dd class="type-body" <?php echo $c; ?>><?php sf_e($value); ?></dd>
      </div>
      <?php endforeach; ?>
    </dl>
  </div>
</section>
<section class="bg-paper pb-20 md:pb-28 lg:pb-[140px]" data-cursor="Case study" <?php echo $c; ?>>
  <div class="relative h-[300px] overflow-clip md:h-[520px] lg:h-[820px]" data-img-reveal <?php echo $c; ?>>
    <?php echo sf_img($pr['cover'], $pr['coverAlt'], ['class' => 'absolute inset-0 size-full object-cover object-top', 'sizes' => '100vw', 'loading' => 'eager', 'data-astro-cid-pznzci7v' => true]); ?>
  </div>
</section>
<section class="bg-paper px-5 pb-24 md:px-8 md:pb-[120px] lg:px-10 lg:pb-40" data-cursor="The story" <?php echo $c; ?>>
  <div class="mx-auto flex max-w-[1600px] flex-col gap-[72px]" <?php echo $c; ?>>
    <?php foreach ([[$t['challenge'], $pr['challenge']], [$t['approach'], $pr['approach']]] as [$label, $text]) : ?>
    <div class="flex flex-col gap-6 line-t pt-7 md:flex-row md:gap-10" <?php echo $c; ?>>
      <p class="tag pt-0 md:flex-1" <?php echo $c; ?>><?php sf_e($label); ?></p>
      <h2 class="type-h3 md:flex-[2]" data-text-reveal="line" data-tr-blur="10" data-tr-y="28" data-tr-stagger="0.05" <?php echo $c; ?>><?php sf_e($text); ?></h2>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php if ($pr['results']) : ?>
<section class="bg-fog px-5 py-[72px] md:px-8 md:py-24 lg:px-10 lg:py-[120px]" data-cursor="Results" <?php echo $c; ?>>
  <div class="mx-auto flex max-w-[1600px] flex-col gap-10" <?php echo $c; ?>>
    <p class="tag" <?php echo $c; ?>><?php sf_e($t['results']); ?></p>
    <div class="flex flex-col md:flex-row" <?php echo $c; ?>>
      <?php foreach ($pr['results'] as $i => $r) : ?>
      <div class="flex flex-col gap-3 line-t pt-6 pb-8 md:flex-1 md:line-l md:px-5 md:pt-1 md:pb-0 lg:px-8" data-reveal data-reveal-delay="<?php echo round($i * 0.1, 2); ?>" <?php echo $c; ?>>
        <p class="result-value text-cobalt-text" <?php echo $c; ?>><?php sf_e($r['value']); ?></p>
        <p class="type-small text-muted" <?php echo $c; ?>><?php sf_e($r['label']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php if ($pr['gallery']) : ?>
<section class="bg-paper px-5 pt-20 pb-24 md:px-8 md:pt-28 md:pb-[120px] lg:px-10 lg:pt-[140px] lg:pb-40" data-cursor="Gallery" <?php echo $c; ?>>
  <div class="mx-auto flex max-w-[1600px] flex-col gap-6 md:flex-row md:gap-4" <?php echo $c; ?>>
    <?php foreach ($pr['gallery'] as $i => $g) : ?>
    <div class="relative h-[260px] overflow-clip md:h-[420px] md:flex-1 lg:h-[640px]" data-img-reveal data-img-reveal-delay="<?php echo round($i * 0.12, 2); ?>" <?php echo $c; ?>>
      <?php echo sf_img($g['src'], $g['alt'], ['class' => 'absolute inset-0 size-full object-cover', 'sizes' => '(min-width: 810px) 50vw, 100vw', 'data-astro-cid-pznzci7v' => true]); ?>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
<?php
sf_part('next-step', ['wide' => true]);
get_footer();
