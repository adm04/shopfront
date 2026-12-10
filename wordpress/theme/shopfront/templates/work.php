<?php
$p = sf_page('work-page');
$hero = ['tag' => $p['hero']['tag'], 'meta' => $p['hero']['meta'], 'lines' => [$p['hero']['line1'], $p['hero']['line2']], 'intro' => $p['hero']['intro']];
sf_meta(['title' => $p['seoTitle'], 'description' => $hero['intro']]);
get_header();
sf_part('page-hero', $hero);
$c = 'data-astro-cid-nntkhrjw';
?>
<section class="bg-paper px-5 pb-24 md:px-8 md:pb-[120px] xl:px-10 xl:pb-40" data-cursor="View project" data-cursor-zone="[data-cover]" <?php echo $c; ?>>
  <div class="mx-auto flex max-w-[1600px] flex-col gap-[72px] md:gap-24 xl:gap-[120px]" <?php echo $c; ?>>
    <?php foreach (sf_projects() as $pr) : ?>
    <a href="<?php echo esc_url($pr['url_page']); ?>" class="flex flex-col gap-7" <?php echo $c; ?>>
      <div class="cover relative h-[280px] overflow-clip md:h-[480px] xl:h-[760px]" data-cover data-img-reveal <?php echo $c; ?>>
        <?php echo sf_img($pr['cover'], $pr['coverAlt'], ['class' => 'cover__img absolute inset-0 size-full object-cover object-top', 'sizes' => '(min-width: 1440px) 1360px, 100vw', 'data-astro-cid-nntkhrjw' => true]); ?>
      </div>
      <div class="flex flex-col gap-6 md:flex-row md:gap-10" data-reveal <?php echo $c; ?>>
        <div class="flex flex-col gap-3 md:flex-1" <?php echo $c; ?>>
          <p class="type-label flex items-center gap-2.5" <?php echo $c; ?>>
            <span class="text-cobalt-text" <?php echo $c; ?>><?php sf_e($pr['sector']); ?></span>
            <span class="text-muted" <?php echo $c; ?>>·</span>
            <span class="text-muted" <?php echo $c; ?>><?php sf_e($pr['location']); ?></span>
          </p>
          <h2 class="project-title" <?php echo $c; ?>><?php sf_e($pr['title']); ?></h2>
        </div>
        <div class="flex flex-col gap-4 md:flex-1 md:pt-2" <?php echo $c; ?>>
          <p class="type-h4 max-w-[520px] text-muted" <?php echo $c; ?>><?php sf_e($pr['summary']); ?></p>
          <p class="type-small" <?php echo $c; ?>><?php sf_e($pr['services']); ?></p>
          <p class="type-small text-cobalt-text" <?php echo $c; ?>><?php sf_e($p['viewProject']); ?></p>
        </div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</section>
<?php
sf_part('next-step');
get_footer();
