<?php
$p = sf_page('blog-page');
$g = sf_settings()['general'];
$hero = ['tag' => $p['hero']['tag'], 'meta' => $p['hero']['meta'], 'lines' => [$p['hero']['line1'], $p['hero']['line2']], 'intro' => $p['hero']['intro']];
$posts = sf_posts();
sf_meta([
    'title' => $p['seoTitle'],
    'description' => $hero['intro'],
    'schema' => [
        '@context' => 'https://schema.org',
        '@type' => 'Blog',
        'name' => "{$g['siteName']} Blog",
        'description' => $hero['intro'],
        'url' => sf_url('/blog'),
        'publisher' => ['@type' => 'Organization', 'name' => $g['siteName'], 'url' => home_url('/')],
        'blogPost' => array_map(fn ($x) => ['@type' => 'BlogPosting', 'headline' => $x['title'], 'url' => $x['link'], 'datePublished' => gmdate('c', $x['date'])], $posts),
    ],
]);
get_header();
sf_part('page-hero', $hero);
$latest = array_shift($posts);
?>
<section class="bg-paper px-5 pt-16 pb-24 md:px-8 md:pt-20 md:pb-[120px] xl:px-10 xl:pt-24 xl:pb-40" data-cursor="Read" data-cursor-zone="[data-post-card]">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-[72px] md:gap-24">
    <?php if ($latest) sf_part('post-card', ['post' => $latest, 'featured' => true]); ?>
    <div class="grid gap-x-4 gap-y-14 line-t pt-12 md:grid-cols-2 md:gap-y-[72px] lg:grid-cols-3 lg:gap-x-6">
      <?php foreach ($posts as $post) sf_part('post-card', ['post' => $post]); ?>
    </div>
  </div>
</section>
<?php
sf_part('next-step');
get_footer();
