<?php $t = $home['work']; ?>
<section id="work" class="bg-fog pt-[88px] pb-24 md:pt-[110px] md:pb-[120px] xl:pt-[140px] xl:pb-40" data-cursor="View project" data-cursor-zone="[data-project-card]" data-parallax>
  <div class="flex flex-col items-center gap-12 px-2.5 md:gap-14 md:px-3 xl:gap-[72px] xl:px-[15px]">
    <div class="flex w-full max-w-[1650px] flex-col gap-7 px-1.5 md:gap-8 md:px-3 xl:gap-10 xl:px-[25px]">
      <h2 class="type-h1 max-w-[760px] [text-wrap:balance]"><?php sf_e($t['title']); ?></h2>
      <div class="type-small flex flex-col gap-6 md:flex-row md:gap-12">
        <div class="flex flex-col gap-2.5 md:w-[230px]">
          <p><?php sf_e($t['whatTag']); ?></p>
          <p class="text-muted"><?php sf_e($t['whatText']); ?></p>
        </div>
        <div class="flex flex-col gap-2.5 md:w-[230px]">
          <p><?php sf_e($t['availabilityTag']); ?></p>
          <p class="text-muted"><?php sf_e($t['availabilityText']); ?></p>
        </div>
      </div>
      <a href="<?php echo esc_url(sf_url('/work')); ?>" class="text-link type-small w-max"><?php sf_e($t['link']); ?></a>
    </div>
    <div class="flex w-full flex-col gap-2.5 md:grid md:grid-cols-2 md:gap-3 xl:gap-[15px]">
      <?php foreach (array_slice(sf_projects(), 0, 4) as $p) sf_part('project-card', ['p' => $p]); ?>
    </div>
  </div>
</section>
