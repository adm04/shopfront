<?php
$s = sf_find('services', get_queried_object()->post_name);
$p = sf_page('services-page');
$t = $p['detail'];
$g = sf_settings()['general'];
sf_meta([
    'title' => $s['title'],
    'description' => $s['description'],
    'schema' => [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $s['title'],
        'description' => $s['description'],
        'provider' => ['@type' => 'Organization', 'name' => $g['siteName'], 'url' => home_url('/')],
        'audience' => ['@type' => 'BusinessAudience', 'name' => 'Small and local businesses'],
    ],
]);
get_header();
sf_part('page-hero', ['tag' => $p['hero']['tag'], 'meta' => "({$s['tags']})", 'lines' => [$s['title'], $t['heroLine2']], 'intro' => $s['summary']]);
?>
<section class="bg-paper px-5 pb-24 md:px-8 md:pb-[120px] xl:px-10 xl:pb-40" data-cursor="What’s included">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-10 lg:flex-row">
    <div class="flex flex-col gap-5 lg:flex-1">
      <p class="tag"><?php sf_e($t['includedTag']); ?></p>
      <h2 class="type-h1 max-w-[560px]" data-text-reveal="line" data-tr-blur="10" data-tr-y="28" data-tr-stagger="0.05"><?php sf_e($t['includedTitle']); ?></h2>
      <div class="relative mt-5 aspect-[4/3] max-w-[560px] overflow-clip" data-img-reveal>
        <?php echo sf_img($s['image'], $s['imageAlt'], ['class' => 'absolute inset-0 size-full object-cover', 'sizes' => '(min-width: 1200px) 560px, 100vw']); ?>
      </div>
    </div>
    <?php sf_part('numbered-list', ['items' => $s['included']]); ?>
  </div>
</section>
<section class="bg-fog px-5 py-[88px] md:px-8 md:py-28 xl:px-10 xl:py-[140px]" data-cursor="How we work">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-14">
    <?php sf_part('section-head', ['tag' => $t['processTag'], 'title' => $t['processTitle'], 'aside' => $t['processAside']]); ?>
    <?php sf_part('steps-grid', ['steps' => sf_page('home')['process']['steps']]); ?>
  </div>
</section>
<section class="bg-paper px-5 py-[88px] md:px-8 md:py-28 xl:px-10 xl:py-[140px]" data-cursor="Deliverables">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-10 lg:flex-row">
    <div class="flex flex-col gap-5 lg:flex-1">
      <p class="tag"><?php sf_e($t['deliverablesTag']); ?></p>
      <h2 class="type-h1 max-w-[560px]" data-text-reveal="line" data-tr-blur="10" data-tr-y="28" data-tr-stagger="0.05"><?php sf_e($t['deliverablesTitle']); ?></h2>
    </div>
    <?php sf_part('numbered-list', ['items' => $s['deliverables'], 'dots' => true]); ?>
  </div>
</section>
<?php
sf_part('faq', ['class' => 'bg-paper px-5 pb-24 md:px-8 md:pb-[120px] xl:px-10 xl:pb-40', 'page' => true, 'items' => $s['faqs']]);
sf_part('next-step');
get_footer();
