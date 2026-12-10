<?php
$t = $home['blog'];
$posts = sf_posts(3);
if (!$posts) return;
?>
<section id="blog" class="bg-paper px-5 py-[88px] md:px-8 md:py-28 xl:px-10 xl:py-[140px]" data-cursor="Read" data-cursor-zone="[data-post-card]">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-12 md:gap-16">
    <?php sf_part('section-head', ['tag' => $t['tag'], 'title' => $t['title'], 'aside' => $t['aside']]); ?>
    <div class="grid gap-x-4 gap-y-14 md:grid-cols-2 lg:grid-cols-3 lg:gap-x-6">
      <?php foreach ($posts as $i => $post) sf_part('post-card', ['post' => $post, 'class' => $i === 2 ? 'md:max-lg:hidden' : '']); ?>
    </div>
    <a href="<?php echo esc_url(sf_url('/blog')); ?>" class="text-link type-small w-max"><?php sf_e($t['link']); ?></a>
  </div>
</section>
