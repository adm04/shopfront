<?php
/** @var array $items */
$c = 'data-astro-cid-bz5ieakd';
?>
<div class="fq-list" data-faq <?php echo $c; ?>>
  <?php foreach ($items as $i => $item) : ?>
  <div class="fq-row" <?php echo $c; ?>>
    <button type="button" class="fq-btn" aria-expanded="false" aria-controls="fq-<?php echo $i; ?>" <?php echo $c; ?>>
      <span class="fq-num" <?php echo $c; ?>><?php echo sf_pad($i + 1); ?></span>
      <span class="fq-q" <?php echo $c; ?>><?php sf_e($item['question']); ?></span>
      <span class="fq-icon" aria-hidden="true" <?php echo $c; ?>></span>
    </button>
    <div class="fq-panel" id="fq-<?php echo $i; ?>" role="region" <?php echo $c; ?>>
      <div <?php echo $c; ?>>
        <p class="fq-a" <?php echo $c; ?>><?php sf_e($item['answer']); ?></p>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
