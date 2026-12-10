<?php
/** @var array $plan */
$f = !empty($plan['featured']);
?>
<div class="<?php sf_a(sf_cls('flex flex-1 flex-col gap-8 rounded-[2px] p-8', $f ? 'bg-cobalt text-ink [--hover-line:var(--color-ink)]' : 'bg-paper shadow-[inset_0_0_0_1px_var(--color-line)]')); ?>">
  <div class="flex items-center justify-between gap-4">
    <h3 class="type-h3"><?php sf_e($plan['name']); ?></h3>
    <p class="type-caps"><?php sf_e($plan['term']); ?></p>
  </div>
  <div class="flex flex-wrap items-baseline gap-x-2.5 gap-y-1">
    <p class="type-price"><?php sf_e($plan['price']); ?></p>
    <p class="<?php sf_a(sf_cls('type-small', $f ? 'text-ink' : 'text-muted')); ?>"><?php sf_e($plan['per']); ?></p>
  </div>
  <p class="<?php sf_a(sf_cls('type-body', $f ? 'text-ink' : 'text-muted')); ?>"><?php sf_e($plan['text']); ?></p>
  <ul class="<?php sf_a(sf_cls('hover-list line-t', $f ? '[--line:var(--color-cobalt-line)]' : '')); ?>">
    <?php foreach ($plan['features'] as $feat) : ?>
    <li class="hover-row type-small flex items-center gap-3 line-b py-[11px]"><span class="size-[5px] shrink-0 bg-current"></span><?php sf_e($feat); ?></li>
    <?php endforeach; ?>
  </ul>
  <?php sf_part('button', ['label' => $plan['cta'], 'href' => '/contact', 'variant' => $f ? 'light' : 'cobalt', 'class' => 'self-start']); ?>
</div>
