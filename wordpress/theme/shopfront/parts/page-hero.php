<?php
/** @var string $tag @var string $meta @var array $lines @var string $intro @var bool $wide */
$wide ??= false;
$fx = ' data-text-reveal="line" data-tr-blur="8" data-tr-y="28"';
?>
<section class="<?php sf_a(sf_cls('bg-fog px-5 pt-[120px] pb-16 md:px-8 md:pt-36 md:pb-[88px]', $wide ? 'lg:px-10 lg:pt-[168px] lg:pb-28' : 'xl:px-10 xl:pt-[168px] xl:pb-28')); ?>" data-cursor="Scroll">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-12">
    <div class="flex items-center justify-between line-b pb-5">
      <p class="tag"><?php sf_e($tag); ?></p>
      <p class="type-label text-muted"><?php sf_e($meta); ?></p>
    </div>
    <h1 class="type-display flex flex-col">
      <span class="block"<?php echo $fx; ?> data-tr-stagger="0.05"><?php sf_e($lines[0]); ?></span>
      <span class="block text-cobalt-text"<?php echo $fx; ?> data-tr-stagger="0.15"><?php sf_e($lines[1]); ?></span>
    </h1>
    <?php if (!empty($intro)) : ?>
    <div class="flex flex-col gap-6 md:flex-row md:gap-10" data-reveal>
      <div class="min-h-[100px] flex-1 max-md:hidden"></div>
      <p class="<?php sf_a(sf_cls('type-h4 text-muted md:flex-1', $wide ? 'lg:w-[560px] lg:flex-none' : 'xl:w-[560px] xl:flex-none')); ?>"><?php sf_e($intro); ?></p>
    </div>
    <?php endif; ?>
  </div>
</section>
