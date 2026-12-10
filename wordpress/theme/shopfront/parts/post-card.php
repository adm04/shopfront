<?php
/** @var array $post (from sf_post) @var bool $featured @var string $class */
$featured ??= false;
$c = 'data-astro-cid-fmjpsoma';
$readPost = sf_page('blog-page')['detail']['readPost'];
?>
<a href="<?php echo esc_url($post['link']); ?>" class="<?php sf_a(sf_cls('post-card group flex flex-col gap-5', $featured ? 'lg:flex-row lg:gap-10' : '', $class ?? '')); ?>" data-post-card <?php echo $c; ?>>
  <div class="<?php sf_a(sf_cls('post-card__media relative h-[240px] overflow-clip rounded-[10px] bg-bone md:h-[300px]', $featured ? 'lg:h-[520px] lg:flex-[1.4]' : '')); ?>" data-img-reveal <?php echo $c; ?>>
    <?php echo sf_img($post['cover'], $post['coverAlt'], ['class' => 'post-card__img absolute inset-0 size-full object-cover', 'sizes' => $featured ? '(min-width: 1200px) 60vw, 100vw' : '(min-width: 1200px) 33vw, (min-width: 810px) 50vw, 100vw', 'data-astro-cid-fmjpsoma' => true]); ?>
  </div>
  <div class="<?php sf_a(sf_cls('flex flex-col gap-3', $featured ? 'lg:flex-1 lg:justify-end' : '')); ?>" data-reveal <?php echo $c; ?>>
    <p class="type-label flex flex-wrap items-center gap-2.5" <?php echo $c; ?>>
      <span class="text-cobalt-text" <?php echo $c; ?>><?php sf_e($post['category']); ?></span>
      <span class="text-muted" <?php echo $c; ?>>·</span>
      <span class="text-muted" <?php echo $c; ?>><?php sf_e(sf_date($post['date'])); ?></span>
      <span class="text-muted" <?php echo $c; ?>>·</span>
      <span class="text-muted" <?php echo $c; ?>><?php sf_e($post['readingTime']); ?></span>
    </p>
    <h3 class="<?php sf_a(sf_cls('[text-wrap:balance]', $featured ? 'type-h1' : 'type-h3')); ?>" data-no-text-reveal <?php echo $c; ?>><?php sf_e($post['title']); ?></h3>
    <p class="<?php sf_a(sf_cls('max-w-[560px] text-muted [text-wrap:pretty]', $featured ? 'type-h4' : 'type-small')); ?>" <?php echo $c; ?>><?php sf_e($post['excerpt']); ?></p>
    <p class="type-small text-cobalt-text" <?php echo $c; ?>><?php sf_e($readPost); ?></p>
  </div>
</a>
