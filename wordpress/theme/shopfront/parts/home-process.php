<?php
$offsets = [['xl:w-[53%]', 'md:w-[34%]'], ['xl:w-[22%]', 'md:w-[8%]'], ['xl:w-[42%]', 'md:w-[24%]'], ['xl:w-[22%]', 'md:w-[8%]']];
$p = $home['process'];
?>
<section class="relative overflow-clip bg-court px-4 pt-24 pb-[190px] text-paper md:px-6 md:pt-[120px] md:pb-60 xl:px-10 xl:pt-40 xl:pb-[300px]" data-cursor="How we work">
  <div class="pixel-edge pointer-events-none absolute inset-x-0 bottom-0 z-0 h-32 md:h-40 xl:h-48" aria-hidden="true" data-pixel-edge></div>
  <div class="relative mx-auto flex max-w-[1600px] flex-col gap-16 md:gap-12 xl:gap-[120px]">
    <?php sf_part('big-title', ['lines' => [$p['line1'], $p['line2']], 'accent' => 'text-mindaro']); ?>
    <div class="relative flex flex-col gap-14 md:gap-[110px] md:pt-10 xl:gap-[140px]" data-steps>
      <div class="pointer-events-none absolute inset-0 z-0" aria-hidden="true" data-process-lines></div>
      <?php foreach ($p['steps'] as $i => $step) : $o = $offsets[$i % 4]; ?>
      <div class="relative z-[1] flex w-full">
        <div class="h-px shrink-0 <?php sf_a("{$o[0]} {$o[1]}"); ?>"></div>
        <div class="flex w-full gap-3.5 md:w-[400px] xl:w-[460px]" data-step-item data-reveal="40" data-reveal-delay="0.1" data-reveal-amount="0.3">
          <span class="size-1.5 shrink-0 bg-mindaro"></span>
          <div class="flex flex-1 flex-col gap-3">
            <p class="type-label text-mindaro"><?php sf_e($step['label']); ?></p>
            <h3 class="type-h2"><?php sf_e($step['title']); ?></h3>
            <p class="type-body text-paper/90"><?php sf_e($step['text']); ?></p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
