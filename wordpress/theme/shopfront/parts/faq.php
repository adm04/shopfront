<?php
/** FAQ section. @var string $class (full section class) @var bool $page @var array $items @var string $title @var string $intro */
$home = sf_page('home')['faq'];
$items ??= $home['items'];
$title ??= $home['title'];
$intro ??= $home['intro'];
$page ??= false;
$email = sf_settings()['general']['email'];
?>
<section class="<?php sf_a($class); ?>" data-cursor="Questions">
  <div class="<?php sf_a(sf_cls('mx-auto flex max-w-[1600px] flex-col xl:flex-row xl:gap-10', $page ? 'gap-6 md:gap-12' : 'gap-8 pt-7')); ?>">
    <div class="flex flex-col gap-6 xl:flex-1">
      <p class="tag"><?php sf_e($home['tag']); ?></p>
      <h2 class="type-h1" data-text-reveal="line" data-tr-blur="10" data-tr-y="28" data-tr-stagger="0.05"><?php sf_e($title); ?></h2>
      <p class="type-body max-w-[340px] text-muted"><?php sf_e($intro); ?></p>
      <a href="mailto:<?php sf_a($email); ?>" class="text-link type-small w-max"><?php sf_e($email); ?></a>
    </div>
    <div class="xl:flex-[2]">
      <?php sf_part('faq-list', ['items' => $items]); ?>
    </div>
  </div>
</section>
<?php
sf_json_ld([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']]], $items),
]);
