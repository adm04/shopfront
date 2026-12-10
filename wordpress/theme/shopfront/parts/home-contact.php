<?php
$t = $home['contact'];
$g = sf_settings()['general'];
?>
<section id="contact" class="px-4 pt-24 pb-24 md:px-6 md:pt-[120px] md:pb-[120px] xl:px-10 xl:pt-40 xl:pb-40" data-cursor="Say hello">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-12">
    <div class="line-t pt-7">
      <p class="tag"><?php sf_e($t['tag']); ?></p>
    </div>
    <div class="flex flex-col gap-12 md:gap-16 xl:flex-row xl:gap-24">
      <div class="flex flex-col gap-10 xl:flex-1">
        <h2 class="type-h1 max-w-[560px] [text-wrap:balance]" data-text-reveal="line" data-tr-blur="10" data-tr-y="28" data-tr-stagger="0.05"><?php sf_e($t['title']); ?></h2>
        <div class="flex flex-col items-start gap-5" data-reveal>
          <?php sf_part('button', ['label' => $g['ctaPrimary'], 'href' => "mailto:{$g['email']}"]); ?>
          <a href="mailto:<?php sf_a($g['email']); ?>" class="text-link type-h4"><?php sf_e($g['email']); ?></a>
          <p class="type-label text-muted"><?php sf_e($g['replyText']); ?></p>
        </div>
      </div>
      <div class="xl:flex-[1.2]">
        <?php sf_part('contact-form'); ?>
      </div>
    </div>
  </div>
</section>
