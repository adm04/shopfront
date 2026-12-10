<?php
$p = sf_page('privacy-page');
$email = sf_settings()['general']['email'];
$hero = ['tag' => $p['hero']['tag'], 'meta' => $p['hero']['meta'], 'lines' => [$p['hero']['line1'], $p['hero']['line2']], 'intro' => sf_fill($p['hero']['intro'], ['email' => $email])];
sf_meta(['title' => $p['seoTitle'], 'description' => $hero['intro']]);
get_header();
sf_part('page-hero', $hero);
?>
<section class="bg-fog px-5 pb-24 md:px-8 md:pb-[120px] xl:px-10 xl:pb-40" data-cursor="Privacy">
  <div class="mx-auto flex max-w-[1600px] gap-10">
    <div class="min-h-[100px] flex-1 max-md:hidden" aria-hidden="true"></div>
    <div class="flex max-w-[760px] flex-[2] flex-col gap-10">
      <?php foreach ($p['clauses'] as $i => $cl) : ?>
      <div class="flex flex-col gap-3" data-reveal data-reveal-delay="<?php echo round($i * 0.05, 2); ?>">
        <h2 class="type-h3"><?php sf_e($cl['title']); ?></h2>
        <p class="type-body text-muted"><?php sf_e(sf_fill($cl['text'], ['email' => $email])); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php get_footer();
