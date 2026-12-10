<?php
/** @var bool $wide */
$wide ??= false;
$s = sf_settings();
$t = $s['nextStep'];
$c = 'data-astro-cid-itlpipdb';
?>
<section class="<?php sf_a(sf_cls('bg-cobalt-deep px-5 py-[88px] text-paper md:px-8 md:py-28', $wide ? 'lg:px-10 lg:py-[140px]' : 'xl:px-10 xl:py-[140px]')); ?>" data-cursor="Say hello" <?php echo $c; ?>>
  <div class="mx-auto flex max-w-[1600px] flex-col gap-10" <?php echo $c; ?>>
    <p class="tag" <?php echo $c; ?>><?php sf_e($t['tag']); ?></p>
    <h2 class="next-title flex flex-col" <?php echo $c; ?>>
      <span class="block" data-text-reveal="line" data-tr-blur="8" data-tr-y="28" data-tr-stagger="0.05" <?php echo $c; ?>><?php sf_e($t['line1']); ?></span>
      <span class="block text-sky" data-text-reveal="line" data-tr-blur="8" data-tr-y="28" data-tr-stagger="0.15" <?php echo $c; ?>><?php sf_e($t['line2']); ?></span>
    </h2>
    <div class="flex flex-col items-start gap-6 md:flex-row md:items-center md:gap-8" <?php echo $c; ?>>
      <?php sf_part('button', ['label' => $s['general']['ctaPrimary'], 'href' => '/contact', 'variant' => 'light', 'cid' => 'itlpipdb']); ?>
      <a href="<?php echo esc_url(sf_url('/contact?audit=1')); ?>" class="text-link type-small" <?php echo $c; ?>><?php sf_e($s['general']['ctaAudit']); ?></a>
    </div>
  </div>
</section>
