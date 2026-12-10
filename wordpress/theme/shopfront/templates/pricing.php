<?php
$p = sf_page('pricing-page');
$home = sf_page('home');
$hero = ['tag' => $p['hero']['tag'], 'meta' => $p['hero']['meta'], 'lines' => [$p['hero']['line1'], $p['hero']['line2']], 'intro' => $p['hero']['intro']];
sf_meta(['title' => $p['seoTitle'], 'description' => $hero['intro']]);
get_header();
sf_part('page-hero', $hero);
?>
<section class="bg-paper px-5 py-[88px] md:px-8 md:py-28 xl:px-10 xl:py-[140px]" data-cursor="Pricing">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-14">
    <?php sf_part('section-head', $p['packages']); ?>
    <div class="flex flex-col gap-6 lg:flex-row lg:gap-4" data-reveal>
      <?php foreach (sf_collection('plans') as $plan) sf_part('plan-card', ['plan' => $plan]); ?>
    </div>
  </div>
</section>
<section class="bg-fog px-5 py-[88px] md:px-8 md:py-28 xl:px-10 xl:py-[140px]" data-cursor="Always included">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-10 lg:flex-row">
    <div class="flex flex-col gap-5 lg:flex-1">
      <p class="tag"><?php sf_e($p['included']['tag']); ?></p>
      <h2 class="type-h1 max-w-[560px]" data-text-reveal="line" data-tr-blur="10" data-tr-y="28" data-tr-stagger="0.05"><?php sf_e($p['included']['title']); ?></h2>
    </div>
    <?php sf_part('numbered-list', ['items' => array_merge($home['pricing']['included'], $p['included']['extras'])]); ?>
  </div>
</section>
<?php
sf_part('faq', ['class' => 'bg-paper px-5 py-24 md:px-8 md:py-[120px] xl:px-10 xl:py-40', 'page' => true]);
sf_part('next-step');
get_footer();
