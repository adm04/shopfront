<?php $t = $home['industries']; ?>
<section id="industries" class="bg-fog px-4 pt-10 pb-24 md:px-6 md:pb-[120px] xl:px-10 xl:pb-40" data-cursor="Industries">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-12 xl:gap-16">
    <div class="flex flex-col items-center gap-5 md:gap-6 xl:gap-7">
      <p class="tag"><?php sf_e($t['tag']); ?></p>
      <?php sf_part('big-title', ['lines' => [$t['line1'], $t['line2']]]); ?>
    </div>
    <ul class="grid auto-rows-fr grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
      <?php foreach (sf_collection('industries') as $i => $ind) : ?>
      <li data-reveal data-reveal-delay="<?php echo round(($i % 3) * 0.08, 2); ?>">
        <a href="<?php echo esc_url(sf_url("/industries/{$ind['slug']}")); ?>" class="group flex h-full flex-col gap-4 bg-paper p-7 text-ink shadow-[inset_0_0_0_1px_var(--color-line)] transition-colors duration-300 hover:bg-mindaro focus-visible:bg-mindaro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cobalt-text">
          <p class="type-label text-muted"><?php echo sf_pad($i + 1); ?></p>
          <h3 class="type-h3"><?php sf_e($ind['name']); ?></h3>
          <p class="type-body flex-1 text-muted"><?php sf_e($ind['card']); ?></p>
          <span class="type-small flex items-center gap-1.5"><?php sf_e($t['cardLink']); ?> <span class="transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">→</span></span>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
