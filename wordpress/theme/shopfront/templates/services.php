<?php
$p = sf_page('services-page');
$home = sf_page('home');
$hero = ['tag' => $p['hero']['tag'], 'meta' => $p['hero']['meta'], 'lines' => [$p['hero']['line1'], $p['hero']['line2']], 'intro' => $p['hero']['intro']];
sf_meta(['title' => $p['seoTitle'], 'description' => $hero['intro']]);
get_header();
sf_part('page-hero', $hero);
?>
<section class="bg-paper px-5 py-10 md:px-8 md:py-12 xl:px-10 xl:py-16" data-cursor="Our services">
  <div class="mx-auto max-w-[1600px]">
    <?php foreach (sf_collection('services') as $i => $s) : ?>
    <a href="<?php echo esc_url(sf_url("/services/{$s['slug']}")); ?>" class="flex flex-col gap-6 line-t py-12 md:flex-row md:gap-14">
      <div class="relative h-60 overflow-clip md:h-80 md:flex-[5] xl:h-[440px]" data-img-reveal>
        <?php echo sf_img($s['image'], $s['imageAlt'], ['class' => 'absolute inset-0 size-full object-cover', 'sizes' => '(min-width: 810px) 42vw, 100vw']); ?>
      </div>
      <div class="flex flex-col gap-5 md:flex-[6]" data-reveal>
        <p class="type-label text-cobalt-text"><?php echo sf_pad($i + 1); ?></p>
        <h2 class="type-h1"><?php sf_e($s['title']); ?></h2>
        <p class="type-h4 max-w-[560px] text-muted"><?php sf_e($s['summary']); ?></p>
        <div class="flex flex-col gap-2 pt-5">
          <p class="type-label text-muted"><?php sf_e($p['includesLabel']); ?></p>
          <p class="type-body"><?php sf_e($s['tags']); ?></p>
        </div>
        <span class="type-small"><?php sf_e($p['learnMore']); ?></span>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</section>
<section class="bg-fog px-5 py-[88px] md:px-8 md:py-28 xl:px-10 xl:py-[140px]" data-cursor="How we work">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-14">
    <?php sf_part('section-head', $p['process']); ?>
    <?php sf_part('steps-grid', ['steps' => $home['process']['steps']]); ?>
  </div>
</section>
<section id="pricing" class="bg-paper px-5 py-[88px] md:px-8 md:py-28 xl:px-10 xl:py-[140px]" data-cursor="Pricing">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-14">
    <?php sf_part('section-head', $p['pricing']); ?>
    <div class="flex flex-col gap-6 lg:flex-row lg:gap-4" data-reveal>
      <?php foreach (sf_collection('plans') as $plan) sf_part('plan-card', ['plan' => $plan]); ?>
    </div>
  </div>
</section>
<?php
sf_part('faq', ['class' => 'bg-paper px-5 pb-24 md:px-8 md:pb-[120px] xl:px-10 xl:pb-40', 'page' => true]);
sf_part('next-step');
get_footer();
