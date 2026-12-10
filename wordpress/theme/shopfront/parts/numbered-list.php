<?php /** @var array $items @var bool $dots (dots instead of numbers) */ ?>
<ul class="line-t lg:flex-[2]" data-reveal>
  <?php foreach ($items as $i => $item) : ?>
  <?php if (!empty($dots)) : ?>
  <li class="flex items-center gap-4 line-b py-5"><span class="size-[5px] shrink-0 bg-current"></span><span class="type-h4"><?php sf_e($item); ?></span></li>
  <?php else : ?>
  <li class="flex items-start gap-4 line-b py-5"><span class="type-label w-6 shrink-0 pt-1 text-muted"><?php echo sf_pad($i + 1); ?></span><span class="type-h4"><?php sf_e($item); ?></span></li>
  <?php endif; ?>
  <?php endforeach; ?>
</ul>
