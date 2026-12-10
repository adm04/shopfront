<?php $t = $home['pricing']; ?>
<section id="pricing" class="bg-fog px-4 pb-24 md:px-6 md:pb-[120px] xl:px-10 xl:pb-[180px]" data-cursor="Pricing">
  <div class="mx-auto flex max-w-[1600px] flex-col gap-12 xl:gap-16">
    <div class="flex flex-col items-center gap-5 md:gap-6 xl:gap-7">
      <p class="tag"><?php sf_e($t['tag']); ?></p>
      <?php sf_part('big-title', ['lines' => [$t['line1'], $t['line2']], 'reveal' => false]); ?>
    </div>
    <div class="flex flex-col gap-6 xl:flex-row xl:gap-10">
      <div class="flex flex-col gap-4 md:gap-8 xl:max-w-[420px] xl:flex-1 xl:gap-10 xl:pt-8 xl:pr-10">
        <div class="flex flex-col gap-5 max-md:hidden">
          <p class="tag"><?php sf_e($t['includedTag']); ?></p>
          <ul class="line-t">
            <?php foreach ($t['included'] as $i => $item) : ?>
            <li class="flex items-start gap-4 line-b py-3.5"><span class="type-label w-6 shrink-0 pt-px text-muted"><?php echo sf_pad($i + 1); ?></span><span class="type-small"><?php sf_e($item); ?></span></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <p class="type-small max-w-[320px] text-muted"><?php sf_e($t['note']); ?></p>
        <a href="<?php echo esc_url(sf_url('/#contact')); ?>" class="text-link type-small w-max"><?php sf_e($t['link']); ?></a>
      </div>
      <div class="flex flex-col gap-4 lg:flex-row xl:flex-[2]">
        <?php foreach (sf_collection('plans') as $plan) sf_part('plan-card', ['plan' => $plan]); ?>
      </div>
    </div>
  </div>
</section>
