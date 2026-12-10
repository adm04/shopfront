<?php
$ind = null;
foreach (sf_industries() as $i) if ($i['slug'] === get_queried_object()->post_name) $ind = $i;
$t = sf_page('industries-page');
$g = sf_settings()['general'];
$work = array_values(array_filter(sf_projects(), fn ($p) => $p['industry'] === $ind['slug']));
$related = array_values(array_filter(array_map(fn ($slug) => sf_find('services', $slug), $ind['services'])));
sf_meta([
    'title' => sf_fill($t['seoTitle'], ['name' => $ind['name']]),
    'description' => $ind['description'],
    'schema' => [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => "Websites, SEO & AI for {$ind['name']}",
        'description' => $ind['description'],
        'provider' => ['@type' => 'Organization', 'name' => $g['siteName'], 'url' => home_url('/')],
        'audience' => ['@type' => 'BusinessAudience', 'name' => $ind['name']],
    ],
]);
get_header();
sf_part('page-hero', ['tag' => $t['heroTag'], 'meta' => "({$ind['name']})", 'lines' => $ind['lines'], 'intro' => $ind['hero']['intro']]);
?>
<section class="bg-paper px-5 py-[88px] md:px-8 md:py-28 xl:px-10 xl:py-[140px]" data-cursor="Sound familiar?">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-10 lg:flex-row">
    <div class="flex flex-col gap-5 lg:flex-1">
      <p class="tag"><?php sf_e($t['painsTag']); ?></p>
      <h2 class="type-h1 max-w-[560px]" data-text-reveal="line" data-tr-blur="10" data-tr-y="28" data-tr-stagger="0.05"><?php sf_e($t['painsTitle']); ?></h2>
    </div>
    <?php sf_part('numbered-list', ['items' => $ind['pains']]); ?>
  </div>
</section>
<section class="bg-fog px-5 py-[88px] md:px-8 md:py-28 xl:px-10 xl:py-[140px]" data-cursor="What we build">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-14">
    <?php sf_part('section-head', ['tag' => $t['buildsTag'], 'title' => $t['buildsTitle']]); ?>
    <ul class="grid auto-rows-fr grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
      <?php foreach ($ind['builds'] as $i => $b) : ?>
      <li class="flex flex-col gap-3.5 self-start bg-paper px-7 pt-7 pb-8" data-reveal data-reveal-delay="<?php echo round($i * 0.08, 2); ?>">
        <p class="type-label text-cobalt-text"><?php echo sf_pad($i + 1); ?></p>
        <h3 class="type-h3"><?php sf_e($b['title']); ?></h3>
        <p class="type-body text-muted"><?php sf_e($b['text']); ?></p>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<section class="bg-paper px-5 py-[88px] md:px-8 md:py-28 xl:px-10 xl:py-[140px]" data-cursor="Services">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-14">
    <?php sf_part('section-head', ['tag' => $t['servicesTag'], 'title' => $t['servicesTitle']]); ?>
    <ul class="line-t">
      <?php foreach ($related as $s) : ?>
      <li class="line-b">
        <a href="<?php echo esc_url(sf_url("/services/{$s['slug']}")); ?>" class="flex flex-col gap-2 py-6 md:flex-row md:items-baseline md:gap-10">
          <h3 class="type-h3 md:flex-1"><?php sf_e($s['title']); ?></h3>
          <p class="type-body text-muted md:flex-1"><?php sf_e($s['summary']); ?></p>
          <span class="type-small"><?php sf_e($t['learnMore']); ?></span>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php if ($work) : ?>
<section class="bg-fog px-2.5 py-[88px] md:px-3 md:py-28 xl:px-[15px] xl:py-[140px]" data-cursor="View project" data-cursor-zone="[data-project-card]" data-parallax>
  <div class="mx-auto flex max-w-[1650px] flex-col gap-14">
    <div class="px-1.5 md:px-3 xl:px-[25px]">
      <?php sf_part('section-head', ['tag' => $t['workTag'], 'title' => sf_fill($t['workTitle'], ['name' => mb_strtolower($ind['name'])])]); ?>
    </div>
    <div class="flex w-full flex-col gap-2.5 md:grid md:grid-cols-2 md:gap-3 xl:gap-[15px]">
      <?php foreach ($work as $pr) sf_part('project-card', ['p' => $pr]); ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php
sf_part('faq', ['class' => 'bg-paper px-5 pb-24 md:px-8 md:pb-[120px] xl:px-10 xl:pb-40', 'page' => true, 'items' => $ind['faqs']]);
sf_part('next-step');
get_footer();
