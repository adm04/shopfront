<?php
$t = sf_settings()['notFound'];
sf_meta(['title' => $t['seoTitle'], 'noindex' => true]);
get_header();
$c = 'data-astro-cid-ibpinaeu';
?>
<section class="bg-fog px-5 pt-40 pb-[120px] md:px-8 md:pt-[180px] md:pb-40 lg:px-10 lg:py-[200px]" data-cursor="Lost?" <?php echo $c; ?>>
  <div class="mx-auto flex max-w-[1600px] flex-col items-center gap-7 text-center" <?php echo $c; ?>>
    <p class="not-found text-cobalt-text" aria-hidden="true" data-text-reveal="line" data-tr-blur="10" data-tr-y="28" data-tr-stagger="0.05" <?php echo $c; ?>>404</p>
    <h1 class="type-h2" <?php echo $c; ?>><?php sf_e($t['heading']); ?></h1>
    <p class="type-body max-w-[440px] text-muted" <?php echo $c; ?>><?php sf_e($t['text']); ?></p>
    <div class="flex items-center justify-center gap-7" <?php echo $c; ?>>
      <?php sf_part('button', ['label' => $t['button'], 'href' => '/', 'cid' => 'ibpinaeu']); ?>
      <a href="<?php echo esc_url(sf_url('/work')); ?>" class="text-link type-small" <?php echo $c; ?>><?php sf_e($t['link']); ?></a>
    </div>
  </div>
</section>
<?php get_footer();
