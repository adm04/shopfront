<?php
$post_obj = get_queried_object();
$p = sf_post($post_obj);
$body = sf_post_body($post_obj);
$t = sf_page('blog-page')['detail'];
$g = sf_settings()['general'];
$c = 'data-astro-cid-zg7dkzxc';

$others = array_values(array_filter(sf_posts(), fn ($o) => $o['id'] !== $p['id']));
$same = array_filter($others, fn ($o) => $p['industry'] && $o['industry'] === $p['industry']);
$rest = array_filter($others, fn ($o) => !$p['industry'] || $o['industry'] !== $p['industry']);
$related = array_slice(array_merge($same, $rest), 0, 3);
$services = array_values(array_filter(array_map(fn ($slug) => sf_find('services', $slug), $p['services'])));
$industry = $p['industry'] ? sf_find('industries', $p['industry']) : null;
$og = $p['cover'] ? sf_img_url($p['cover'], 'large') : '';

sf_meta([
    'title' => $p['seoTitle'],
    'description' => $p['description'],
    'image' => $og,
    'schema' => [
        [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $p['title'],
            'description' => $p['description'],
            'image' => $og,
            'datePublished' => gmdate('c', $p['date']),
            'dateModified' => gmdate('c', $p['modified']),
            'keywords' => implode(', ', $p['keywords']),
            'articleSection' => $p['category'],
            'mainEntityOfPage' => $p['link'],
            'author' => ['@type' => 'Organization', 'name' => $g['siteName'], 'url' => home_url('/')],
            'publisher' => ['@type' => 'Organization', 'name' => $g['siteName'], 'url' => home_url('/')],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => sf_url('/blog')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $p['title'], 'item' => $p['link']],
            ],
        ],
    ],
]);
get_header();
?>
<section class="bg-fog px-5 pt-28 pb-12 md:px-8 md:pt-[136px] md:pb-16 lg:px-10 lg:pt-40 lg:pb-20" data-cursor="Scroll" <?php echo $c; ?>>
  <div class="mx-auto flex max-w-[1600px] flex-col gap-8" <?php echo $c; ?>>
    <a href="<?php echo esc_url(sf_url('/blog')); ?>" class="text-link type-small w-max" <?php echo $c; ?>><?php sf_e($t['back']); ?></a>
    <p class="type-label flex flex-wrap items-center gap-2.5" <?php echo $c; ?>>
      <span class="text-cobalt-text" <?php echo $c; ?>><?php sf_e($p['category']); ?></span>
      <span class="text-muted" <?php echo $c; ?>>·</span>
      <time class="text-muted" datetime="<?php echo esc_attr(gmdate('c', $p['date'])); ?>" <?php echo $c; ?>><?php sf_e(sf_date($p['date'])); ?></time>
      <span class="text-muted" <?php echo $c; ?>>·</span>
      <span class="text-muted" <?php echo $c; ?>><?php sf_e($p['readingTime']); ?></span>
    </p>
    <h1 class="post-title max-w-[1200px] [text-wrap:balance]" data-text-reveal="line" data-tr-blur="8" data-tr-y="28" data-tr-stagger="0.05" <?php echo $c; ?>><?php sf_e($p['title']); ?></h1>
    <div class="flex flex-col gap-6 line-t pt-6 md:flex-row md:items-start md:gap-10" data-reveal <?php echo $c; ?>>
      <p class="type-h4 max-w-[680px] text-muted md:flex-[2]" <?php echo $c; ?>><?php sf_e($p['excerpt']); ?></p>
      <ul class="type-label flex flex-wrap gap-2 md:flex-1 md:justify-end" <?php echo $c; ?>>
        <?php foreach ($p['tags'] as $tag) : ?><li class="rounded-full bg-paper px-3 py-1.5" <?php echo $c; ?>><?php sf_e($tag); ?></li><?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
<section class="bg-paper" data-cursor="Read" <?php echo $c; ?>>
  <div class="relative h-[260px] overflow-clip md:h-[440px] lg:h-[640px]" data-img-reveal <?php echo $c; ?>>
    <?php echo sf_img($p['cover'], $p['coverAlt'], ['class' => 'absolute inset-0 size-full object-cover', 'sizes' => '100vw', 'loading' => 'eager', 'data-astro-cid-zg7dkzxc' => true]); ?>
  </div>
</section>
<section class="bg-paper px-5 pt-14 pb-24 md:px-8 md:pt-20 md:pb-[120px] lg:px-10 lg:pt-24 lg:pb-40" data-cursor="Read" <?php echo $c; ?>>
  <div class="mx-auto flex max-w-[1600px] flex-col gap-12 lg:flex-row lg:gap-16" <?php echo $c; ?>>
    <aside class="flex flex-col gap-10 lg:sticky lg:top-24 lg:w-[320px] lg:shrink-0 lg:self-start xl:w-[360px]" data-no-reveal <?php echo $c; ?>>
      <?php if ($p['takeaways']) : ?>
      <div class="flex flex-col gap-4 rounded-[10px] bg-fog p-6" <?php echo $c; ?>>
        <p class="tag" <?php echo $c; ?>><?php sf_e($t['takeaways']); ?></p>
        <ul class="type-small flex flex-col gap-3" <?php echo $c; ?>>
          <?php foreach ($p['takeaways'] as $k) : ?><li class="flex gap-3" <?php echo $c; ?>><span class="text-cobalt-text" aria-hidden="true" <?php echo $c; ?>>→</span><span <?php echo $c; ?>><?php sf_e($k); ?></span></li><?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
      <?php if ($body['toc']) : ?>
      <nav class="flex flex-col gap-4 max-lg:hidden" aria-label="<?php sf_a($t['toc']); ?>" <?php echo $c; ?>>
        <p class="tag" <?php echo $c; ?>><?php sf_e($t['toc']); ?></p>
        <ol class="type-small flex flex-col gap-2.5 line-t pt-4" <?php echo $c; ?>>
          <?php foreach ($body['toc'] as $i => $h) : ?><li class="flex gap-3" <?php echo $c; ?>><span class="text-muted tabular-nums" <?php echo $c; ?>><?php echo sf_pad($i + 1); ?></span><a href="#<?php sf_a($h['slug']); ?>" class="toc-link" <?php echo $c; ?>><?php sf_e($h['text']); ?></a></li><?php endforeach; ?>
        </ol>
      </nav>
      <?php endif; ?>
    </aside>
    <article class="prose min-w-0 flex-1 lg:max-w-[760px]" data-no-reveal <?php echo $c; ?>>
      <?php echo $body['html']; ?>
    </article>
  </div>
</section>
<?php
if ($p['faqs']) sf_part('faq', ['class' => 'px-4 pb-24 md:px-6 md:pb-[120px] xl:px-10 xl:pb-[180px] bg-fog pt-20 md:pt-28 xl:pt-[140px]', 'page' => true, 'items' => $p['faqs'], 'title' => $t['faqTitle'], 'intro' => $t['faqIntro']]);
if ($services || $industry) : ?>
<section class="bg-paper px-5 py-16 md:px-8 md:py-20 lg:px-10" data-cursor="Explore" <?php echo $c; ?>>
  <div class="mx-auto flex max-w-[1600px] flex-col gap-8 md:flex-row md:gap-10" <?php echo $c; ?>>
    <p class="tag md:flex-1" <?php echo $c; ?>><?php sf_e($t['helpTag']); ?></p>
    <ul class="flex flex-col line-t md:flex-[2]" <?php echo $c; ?>>
      <?php if ($industry) : ?>
      <li class="line-b" <?php echo $c; ?>><a href="<?php echo esc_url(sf_url("/industries/{$industry['slug']}")); ?>" class="related-row type-h3 flex items-center justify-between gap-6 py-5" <?php echo $c; ?>><span <?php echo $c; ?>><?php sf_e(sf_fill($t['industryLink'], ['name' => mb_strtolower($industry['name'])])); ?></span><span aria-hidden="true" <?php echo $c; ?>>→</span></a></li>
      <?php endif; ?>
      <?php foreach ($services as $s) : ?>
      <li class="line-b" <?php echo $c; ?>><a href="<?php echo esc_url(sf_url("/services/{$s['slug']}")); ?>" class="related-row type-h3 flex items-center justify-between gap-6 py-5" <?php echo $c; ?>><span <?php echo $c; ?>><?php sf_e($s['title']); ?></span><span aria-hidden="true" <?php echo $c; ?>>→</span></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>
<?php if ($related) : ?>
<section class="bg-fog px-5 py-[88px] md:px-8 md:py-28 lg:px-10 lg:py-[140px]" data-cursor="Read" data-cursor-zone="[data-post-card]" <?php echo $c; ?>>
  <div class="mx-auto flex max-w-[1600px] flex-col gap-12" <?php echo $c; ?>>
    <div class="flex items-end justify-between gap-6" <?php echo $c; ?>>
      <h2 class="type-h1" <?php echo $c; ?>><?php sf_e($t['keepReading']); ?></h2>
      <a href="<?php echo esc_url(sf_url('/blog')); ?>" class="text-link type-small shrink-0" <?php echo $c; ?>><?php sf_e($t['allPosts']); ?></a>
    </div>
    <div class="grid gap-x-4 gap-y-14 md:grid-cols-2 lg:grid-cols-3 lg:gap-x-6" <?php echo $c; ?>>
      <?php foreach ($related as $r) sf_part('post-card', ['post' => $r]); ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php
sf_part('next-step', ['wide' => true]);
get_footer();
