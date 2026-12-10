<?php
$t = $home['zoom'];
$c = 'data-astro-cid-2w2knjic';
$start = 300;
?>
<section class="relative h-[260vh] bg-fog md:h-[300vh] xl:h-[340vh]" data-cursor="Keep scrolling" data-zoom <?php echo $c; ?>>
  <div class="sticky top-0 h-screen w-full overflow-hidden" <?php echo $c; ?>>
    <div class="absolute inset-0 overflow-hidden" style="clip-path:inset(calc(50% - <?php echo $start * 1.25 / 2; ?>px) calc(50% - <?php echo $start / 2; ?>px) round 2px)" data-zoom-clip <?php echo $c; ?>>
      <div class="absolute inset-0 origin-center scale-[1.35]" data-zoom-scale <?php echo $c; ?>>
        <?php foreach ($t['images'] as $i => $img) echo sf_img($img['image'], $img['alt'], ['class' => sf_cls('zoom-img absolute inset-0 size-full object-cover', $i === 0 ? 'is-current' : ''), 'sizes' => '100vw', 'loading' => $i === 0 ? 'eager' : 'lazy', 'data-zoom-img' => true, 'data-astro-cid-2w2knjic' => true]); ?>
      </div>
    </div>
    <p class="zoom-label" data-zoom-top <?php echo $c; ?>><?php sf_e($t['label']); ?></p>
    <h2 class="zoom-word" data-zoom-left <?php echo $c; ?>><?php sf_e($t['word1']); ?></h2>
    <h2 class="zoom-word text-cobalt-text" data-zoom-right <?php echo $c; ?>><?php sf_e($t['word2']); ?></h2>
    <p class="zoom-label tabular-nums" data-zoom-count <?php echo $c; ?>>01 / <?php echo sf_pad(count($t['images'])); ?></p>
  </div>
</section>
