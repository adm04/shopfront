<?php /** @var array $steps */ ?>
<ol class="grid auto-rows-fr grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
  <?php foreach ($steps as $i => $step) : ?>
  <li class="flex flex-col gap-3.5 self-start bg-paper px-7 pt-7 pb-8" data-reveal data-reveal-delay="<?php echo round($i * 0.08, 2); ?>">
    <p class="type-label text-cobalt-text"><?php sf_e($step['label']); ?></p>
    <h3 class="type-h2"><?php sf_e($step['title']); ?></h3>
    <p class="type-body text-muted"><?php sf_e($step['text']); ?></p>
  </li>
  <?php endforeach; ?>
</ol>
