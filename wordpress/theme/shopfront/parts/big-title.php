<?php
/** @var array $lines @var string $tag @var string $accent @var string $class @var bool $reveal */
$tag ??= 'h2';
$accent ??= 'text-cobalt-text';
$fx = ($reveal ?? true) ? ' data-text-reveal="line" data-tr-blur="8" data-tr-y="28"' : '';
?>
<<?php echo $tag; ?> class="<?php sf_a(sf_cls('type-display flex flex-col items-center text-center', $class ?? '')); ?>"><span class="block"<?php echo $fx; ?> data-tr-stagger="0.05"><?php sf_e($lines[0]); ?></span><span class="<?php sf_a(sf_cls('block', $accent)); ?>"<?php echo $fx; ?> data-tr-stagger="0.15"><?php sf_e($lines[1]); ?></span></<?php echo $tag; ?>>
