<?php
$p = sf_page('about');
$hero = ['tag' => $p['hero']['tag'], 'meta' => $p['hero']['meta'], 'lines' => [$p['hero']['line1'], $p['hero']['line2']], 'intro' => $p['hero']['intro']];
sf_meta(['title' => $p['seoTitle'], 'description' => $hero['intro']]);
get_header();
sf_part('page-hero', $hero);
?>
<section class="bg-paper px-5 pb-24 md:px-8 md:pb-[120px] xl:px-10 xl:pb-40" data-cursor="Our story">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-6 md:flex-row md:gap-10">
    <div class="flex flex-col gap-5 md:flex-1">
      <p class="tag"><?php sf_e($p['story']['tag']); ?></p>
      <h2 class="type-h3 max-w-[420px]" data-text-reveal="line" data-tr-blur="10" data-tr-y="28" data-tr-stagger="0.05"><?php sf_e($p['story']['title']); ?></h2>
    </div>
    <div class="type-h4 flex flex-col gap-6 md:flex-1" data-reveal>
      <?php foreach ($p['story']['paragraphs'] as $para) : ?><p><?php sf_e($para); ?></p><?php endforeach; ?>
    </div>
  </div>
</section>
<section class="bg-fog px-5 py-[88px] md:px-8 md:py-28 xl:px-10 xl:py-[140px]" data-cursor="What we believe">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-14">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:gap-10">
      <div class="flex flex-col gap-5 md:flex-1 lg:w-[900px] lg:flex-none">
        <p class="tag"><?php sf_e($p['values']['tag']); ?></p>
        <h2 class="type-h1" data-text-reveal="line" data-tr-blur="10" data-tr-y="28" data-tr-stagger="0.05"><?php sf_e($p['values']['title']); ?></h2>
      </div>
      <p class="type-body text-muted md:max-w-[420px] md:flex-1 lg:ml-auto"><?php sf_e($p['values']['intro']); ?></p>
    </div>
    <ul class="grid auto-rows-fr grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
      <?php foreach ($p['values']['items'] as $i => $v) : ?>
      <li class="flex flex-col gap-3.5 self-start line-t pt-6" data-reveal data-reveal-delay="<?php echo round($i * 0.08, 2); ?>">
        <p class="type-label text-cobalt-text"><?php echo sf_pad($i + 1); ?></p>
        <h3 class="type-h3"><?php sf_e($v['title']); ?></h3>
        <p class="type-body text-muted"><?php sf_e($v['text']); ?></p>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php
sf_part('next-step');
get_footer();
