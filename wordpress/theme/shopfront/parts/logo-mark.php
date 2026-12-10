<?php
/** @var string $class */
$rects = [[6, 2, 16, 4, 'right'], [2, 6, 4, 4, 'top'], [6, 10, 12, 4, 'left'], [18, 14, 4, 4, 'top'], [2, 18, 16, 4, 'right']];
?>
<svg class="<?php sf_a(sf_cls('overflow-visible', $class ?? '')); ?>" viewBox="0 0 24 24" aria-hidden="true" data-mark><?php foreach ($rects as [$x, $y, $w, $h, $o]) : ?><rect x="<?php echo $x; ?>" y="<?php echo $y; ?>" width="<?php echo $w; ?>" height="<?php echo $h; ?>" fill="currentColor" style="transform-origin:<?php echo $o; ?>;transform-box:fill-box"></rect><?php endforeach; ?></svg>
