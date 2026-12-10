<?php
$t = $home['testimonials'];
$items = sf_collection('testimonials');
$cards = [];
while (count($cards) < 10) $cards = array_merge($cards, $items);
$tilt = function ($i) {
    $v = 2 + (($i * 37) % 31) / 10;
    return $i % 2 === 0 ? -$v : $v;
};
$mark = 'M0 24V14.4C0 6.6 3.9 1.8 11.4 0l1.3 3C8.6 4.5 6.6 7.4 6.4 11.4H12V24H0Zm16 0V14.4C16 6.6 19.9 1.8 27.4 0l1.3 3c-4.1 1.5-6.1 4.4-6.3 8.4H28V24H16Z';
$c = 'data-astro-cid-g2ulh75a';
?>
<section class="overflow-clip bg-fog pt-24 pb-[72px] md:pt-[120px] md:pb-24 xl:pt-40 xl:pb-[120px]" data-cursor="Drag" data-cursor-zone="[data-deck]" <?php echo $c; ?>>
  <div class="flex flex-col items-center gap-12 xl:gap-4" <?php echo $c; ?>>
    <div class="flex w-full flex-col items-center gap-5 px-5 md:gap-6 md:px-8 xl:gap-7 xl:px-10" <?php echo $c; ?>>
      <p class="tag" <?php echo $c; ?>><?php sf_e($t['tag']); ?></p>
      <?php sf_part('big-title', ['lines' => [$t['line1'], $t['line2']]]); ?>
    </div>
    <div class="qd-root relative h-[440px] w-full overflow-hidden md:h-[540px] xl:h-[620px]" role="region" aria-label="Client testimonials" data-deck <?php echo $c; ?>>
      <?php foreach ($cards as $i => $card) :
          $tone = $i % 3;
          $zig = $i % 2 === 0 ? 'calc(var(--qd-zig) * -1)' : 'var(--qd-zig)';
          $fill = $tone === 2 ? '#252320' : '#3b6aa0'; ?>
      <div class="qd-card"<?php echo $i >= count($items) ? ' aria-hidden="true"' : ''; ?> style="<?php sf_a("margin-top:{$zig};z-index:{$i};transform:translate3d(calc(var(--qd-w) * " . (0.75 * $i) . "),0,0) rotate({$tilt($i)}deg)"); ?>" data-tilt="<?php echo $tilt($i); ?>" data-qd-card <?php echo $c; ?>>
        <div class="<?php sf_a(sf_cls('qd-inner', $tone < 2 ? 'bg-fog' : 'bg-cobalt text-ink')); ?>" style="transition-delay:<?php echo ($i % 5) * 0.08; ?>s" <?php echo $c; ?>>
          <svg class="qd-mark top-[var(--qd-mt)] left-[var(--qd-ml)]" viewBox="0 0 28 24" aria-hidden="true" <?php echo $c; ?>><path fill="<?php echo $fill; ?>" d="<?php echo $mark; ?>" <?php echo $c; ?>></path></svg>
          <svg class="qd-mark right-[var(--qd-ml)] bottom-[var(--qd-mt)] rotate-180" viewBox="0 0 28 24" aria-hidden="true" <?php echo $c; ?>><path fill="<?php echo $fill; ?>" d="<?php echo $mark; ?>" <?php echo $c; ?>></path></svg>
          <p class="qd-quote" <?php echo $c; ?>><?php sf_e($card['quote']); ?></p>
          <div class="flex flex-col items-center gap-1" <?php echo $c; ?>>
            <span class="text-[15px] leading-[1.3] font-semibold tracking-[-0.005em]" <?php echo $c; ?>><?php sf_e($card['name']); ?></span>
            <span class="<?php sf_a(sf_cls('text-[13px] leading-[1.3] tracking-[0.01em]', $tone === 2 ? 'text-ink' : 'text-muted')); ?>" <?php echo $c; ?>><?php sf_e($card['role']); ?></span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
