<?php
/** @var string $label @var string $href @var string $variant @var string $class @var string $cid  Extra: $attrs (array) */
$variant ??= 'cobalt';
$cid = !empty($cid) ? ' data-astro-cid-' . $cid . '="true"' : '';
$extra = '';
foreach ($attrs ?? [] as $k => $v) $extra .= ' ' . $k . '="' . esc_attr($v) . '"';
?>
<a href="<?php echo esc_url(sf_url($href ?? '#')); ?>" class="<?php sf_a(sf_cls('btn', "btn-{$variant}", $class ?? '')); ?>"<?php echo $extra . $cid; ?>><span class="btn__mask"><span class="invisible block" aria-hidden="true"><?php sf_e($label); ?></span><span class="btn__label"><?php sf_e($label); ?></span><span class="btn__label" aria-hidden="true"><?php sf_e($label); ?></span></span></a>
