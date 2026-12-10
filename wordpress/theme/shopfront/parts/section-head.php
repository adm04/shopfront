<?php /** @var string $tag @var string $title @var string $aside */ ?>
<div class="flex flex-col gap-6 md:flex-row md:items-end md:gap-10">
  <div class="flex flex-col gap-5 md:flex-1 lg:w-[900px] lg:flex-none">
    <p class="tag"><?php sf_e($tag); ?></p>
    <h2 class="type-h1" data-text-reveal="line" data-tr-blur="10" data-tr-y="28" data-tr-stagger="0.05"><?php sf_e($title); ?></h2>
  </div>
  <?php if (!empty($aside)) : ?><p class="type-body text-muted md:max-w-[420px] md:flex-1 lg:ml-auto"><?php sf_e($aside); ?></p><?php endif; ?>
</div>
