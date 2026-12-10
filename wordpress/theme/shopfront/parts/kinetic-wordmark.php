<?php
/** @var string $text @var string $color @var int $peak @var float $space @var string $class */
$text ??= 'Shopfront';
$color ??= 'var(--color-cobalt)';
$letters = mb_str_split($text);
$face = 'font-family:var(--font-geist);letter-spacing:-0.065em;font-weight:500;font-variation-settings:"wght" 500';
$c = 'data-astro-cid-s35ezgyv';
$glyph = fn ($l) => $l === ' ' ? ' ' : esc_html($l);
?>
<div class="<?php sf_a(sf_cls('kinetic relative w-full', $class ?? '')); ?>" data-kinetic data-peak="<?php echo (int) ($peak ?? 500); ?>" data-space="<?php sf_a($space ?? 0); ?>" <?php echo $c; ?>>
  <span class="kinetic__measure" aria-hidden="true" style="<?php sf_a($face); ?>" data-measure <?php echo $c; ?>><?php foreach ($letters as $l) echo '<span class="inline-block" ' . $c . '>' . $glyph($l) . '</span>'; ?></span>
  <span class="kinetic__measure" aria-hidden="true" style="<?php sf_a(str_replace('500', '700', $face)); ?>" data-measure-peak <?php echo $c; ?>><?php foreach ($letters as $l) echo '<span class="inline-block" ' . $c . '>' . $glyph($l) . '</span>'; ?></span>
  <p class="kinetic__word" aria-label="<?php sf_a($text); ?>" style="<?php sf_a("{$face};color:{$color}"); ?>" data-word="true" <?php echo $c; ?>><?php foreach ($letters as $l) echo '<span class="kinetic__slot" aria-hidden="true" ' . $c . '><span class="kinetic__glyph" ' . $c . '>' . $glyph($l) . '</span></span>'; ?></p>
</div>
