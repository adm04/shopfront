<?php
/** @var string $dot @var string $class */
$g = sf_settings()['general'];
$dot ??= 'currentColor';
$c = 'data-astro-cid-rmae5q6r';
?>
<span class="<?php sf_a(sf_cls('live-clock type-label inline-flex w-max items-center gap-2.5 tracking-[0.01em] tabular-nums', $class ?? '')); ?>" data-clock="<?php sf_a($g['timeZone']); ?>" <?php echo $c; ?>><span class="live-clock__dot size-1.5 rounded-full" style="<?php sf_a("--dot:{$dot};background:{$dot}"); ?>" aria-hidden="true" <?php echo $c; ?>></span><span <?php echo $c; ?>><?php sf_e($g['city']); ?> <span data-clock-h <?php echo $c; ?>>14</span><span class="live-clock__colon" data-clock-colon <?php echo $c; ?>>:</span><span data-clock-m <?php echo $c; ?>>32</span></span></span>
