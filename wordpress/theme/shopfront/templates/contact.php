<?php
$p = sf_page('contact-page');
$s = sf_settings();
$hero = ['tag' => $p['hero']['tag'], 'meta' => $p['hero']['meta'], 'lines' => [$p['hero']['line1'], $p['hero']['line2']], 'intro' => $p['hero']['intro']];
sf_meta(['title' => $p['seoTitle'], 'description' => $hero['intro']]);
get_header();
sf_part('page-hero', $hero);
$email = $s['general']['email'];
?>
<section class="bg-fog px-5 pb-24 md:px-8 md:pb-[120px] xl:px-10 xl:pb-40" data-cursor="Say hello">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-12 md:gap-16 xl:flex-row xl:gap-24">
    <div class="flex flex-col gap-10 xl:flex-1" data-reveal>
      <div class="flex flex-col gap-2.5 line-t pt-5">
        <p class="type-label text-muted"><?php sf_e($p['emailLabel']); ?></p>
        <a href="mailto:<?php sf_a($email); ?>" class="text-link type-h3 w-max"><?php sf_e($email); ?></a>
      </div>
      <div class="flex flex-col gap-2.5 line-t pt-5">
        <p class="type-label text-muted"><?php sf_e($p['whereLabel']); ?></p>
        <p class="type-body"><?php sf_e($s['general']['locationText']); ?></p>
      </div>
      <div class="flex flex-col gap-2.5 line-t pt-5">
        <p class="type-label text-muted"><?php sf_e($p['timeLabel']); ?></p>
        <?php sf_part('live-clock', ['dot' => 'var(--color-cobalt)', 'class' => 'text-[17px] leading-[1.3] text-ink']); ?>
        <p class="type-small text-muted"><?php sf_e($s['general']['hours']); ?></p>
      </div>
      <?php if ($s['socials']) : ?>
      <div class="flex flex-col gap-2.5 line-t pt-5">
        <p class="type-label text-muted"><?php sf_e($p['elsewhereLabel']); ?></p>
        <div class="flex items-center gap-5">
          <?php foreach ($s['socials'] as $l) : ?><a href="<?php echo esc_url($l['url']); ?>" target="_blank" rel="noopener" class="text-link type-small"><?php sf_e($l['label']); ?> ↗</a><?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
    <div class="xl:flex-[1.4]" data-reveal data-reveal-delay="0.1">
      <?php sf_part('contact-form'); ?>
    </div>
  </div>
</section>
<?php get_footer();
