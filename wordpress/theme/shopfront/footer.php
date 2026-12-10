<?php
$s = sf_settings();
$g = $s['general'];
$t = $s['footer'];
$name = $g['siteName'];
$c = 'data-astro-cid-oenwriqq';
$shipped = null;
if ($t['shippedProject']) {
    $pid = sf_import_find('case_study', $t['shippedProject']);
    if ($pid) $shipped = sf_project($pid);
}
?>
</main>
<footer class="bg-cobalt text-ink" data-cursor="<?php sf_a($name); ?>" <?php echo $c; ?>>
  <div class="flex flex-col gap-[72px] px-4 pt-8 pb-5 md:px-6 md:pt-9 md:pb-6 xl:px-10 xl:pt-10 xl:pb-7" <?php echo $c; ?>>
    <div class="flex flex-col gap-8 md:flex-row md:gap-10" <?php echo $c; ?>>
      <div class="flex flex-col gap-9 md:flex-1" <?php echo $c; ?>>
        <?php sf_part('logo-mark', ['class' => 'size-9']); ?>
        <ul class="type-small flex flex-col gap-1.5" <?php echo $c; ?>>
          <?php foreach ($s['footerLinks'] as $l) : ?><li <?php echo $c; ?>><a href="<?php echo esc_url(sf_url($l['url'])); ?>" class="footer-link" <?php echo $c; ?>><?php sf_e($l['label']); ?></a></li><?php endforeach; ?>
        </ul>
      </div>
      <div class="flex flex-col md:flex-[1.4]" <?php echo $c; ?>>
        <p class="tag" <?php echo $c; ?>><?php sf_e($t['sayHello']); ?></p>
        <a href="mailto:<?php sf_a($g['email']); ?>" class="text-link type-h2 mt-5 w-max" <?php echo $c; ?>><?php sf_e($g['email']); ?></a>
        <p class="type-small mt-5 max-w-[360px] text-ink" <?php echo $c; ?>><?php sf_e($t['sayHelloText']); ?></p>
      </div>
      <div class="flex flex-col gap-11 md:w-80 xl:w-100" <?php echo $c; ?>>
        <ul class="type-small flex flex-col gap-1.5 md:items-end" <?php echo $c; ?>>
          <?php foreach ($s['socials'] as $l) : ?><li <?php echo $c; ?>><a href="<?php echo esc_url($l['url']); ?>" class="footer-link" target="_blank" rel="noopener" <?php echo $c; ?>><?php sf_e($l['label']); ?> ↗</a></li><?php endforeach; ?>
        </ul>
        <?php if ($shipped) : ?>
        <div class="flex flex-col gap-[14px]" <?php echo $c; ?>>
          <p class="tag" <?php echo $c; ?>><?php sf_e($t['shippedTag']); ?></p>
          <a href="<?php echo esc_url($shipped['url_page']); ?>" class="relative block h-[220px] overflow-hidden" data-img-reveal <?php echo $c; ?>>
            <?php echo sf_img($shipped['cover'], $shipped['coverAlt'], ['class' => 'size-full object-cover object-top', 'sizes' => '(min-width: 1440px) 400px, (min-width: 810px) 320px, 100vw', 'data-astro-cid-oenwriqq' => true]); ?>
            <span class="type-label absolute inset-x-3 bottom-3 flex justify-between" <?php echo $c; ?>>
              <span class="bg-paper px-1.5 py-0.5" <?php echo $c; ?>><?php sf_e($shipped['title']); ?></span>
              <span class="bg-paper px-1.5 py-0.5" <?php echo $c; ?>><?php sf_e($shipped['sector']); ?></span>
            </span>
          </a>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <?php sf_part('kinetic-wordmark', ['text' => $name, 'color' => 'var(--color-mindaro)', 'peak' => 700, 'space' => 0.02]); ?>
    <div class="type-label flex flex-col gap-2.5 md:flex-row md:items-center md:justify-between" <?php echo $c; ?>>
      <p <?php echo $c; ?>>©<?php echo esc_html(wp_date('Y')); ?> <?php sf_e($name); ?></p>
      <?php sf_part('live-clock'); ?>
      <p <?php echo $c; ?>><?php sf_e("{$t['tagline']} · {$g['city']}"); ?></p>
      <a href="#top" class="text-link w-max" <?php echo $c; ?>><?php sf_e($t['backToTop']); ?></a>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
