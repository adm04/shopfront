<?php
$s = sf_settings();
$t = $s['form'];
$c = 'data-astro-cid-2bgq7omz';
$inputs = [
    ['name', $t['name'], true, 'text', $t['namePlaceholder'], 'name'],
    ['email', $t['email'], true, 'email', $t['emailPlaceholder'], 'email'],
    ['business', $t['business'], false, 'text', $t['businessPlaceholder'], 'organization'],
    ['website', $t['website'], false, 'url', 'https://', 'url'],
];
?>
<form class="cf relative w-full" novalidate data-contact-form data-email="<?php sf_a($s['general']['email']); ?>" data-audit="<?php sf_a($t['auditMessage']); ?>" <?php echo $c; ?>>
  <div class="cf-grid" <?php echo $c; ?>>
    <?php foreach ($inputs as [$name, $label, $required, $type, $placeholder, $auto]) : ?>
    <label class="cf-field" data-field="<?php echo $name; ?>" <?php echo $c; ?>>
      <span class="cf-label" <?php echo $c; ?>><span <?php echo $c; ?>><?php sf_e($label); ?><?php echo $required ? ' *' : ''; ?></span><i <?php echo $c; ?>><?php sf_e($name === 'email' ? $t['invalidEmail'] : $t['required']); ?></i></span>
      <input name="<?php echo $name; ?>" type="<?php echo $type; ?>" class="cf-input" placeholder="<?php sf_a($placeholder); ?>" autocomplete="<?php echo $auto; ?>" <?php echo $c; ?>>
      <span class="cf-line" aria-hidden="true" <?php echo $c; ?>></span>
    </label>
    <?php endforeach; ?>
    <label class="cf-field cf-full" data-field="industry" <?php echo $c; ?>>
      <span class="cf-label" <?php echo $c; ?>><span <?php echo $c; ?>><?php sf_e($t['industry']); ?></span></span>
      <select name="industry" class="cf-input cf-select" <?php echo $c; ?>>
        <option value="" <?php echo $c; ?>><?php sf_e($t['industryPlaceholder']); ?></option>
        <?php foreach (sf_collection('industries') as $ind) : ?><option <?php echo $c; ?>><?php sf_e($ind['name']); ?></option><?php endforeach; ?>
        <option <?php echo $c; ?>><?php sf_e($t['other']); ?></option>
      </select>
      <span class="cf-line" aria-hidden="true" <?php echo $c; ?>></span>
    </label>
    <div class="cf-field cf-full" role="group" aria-label="<?php sf_a($t['budget']); ?>" <?php echo $c; ?>>
      <span class="cf-label" <?php echo $c; ?>><span <?php echo $c; ?>><?php sf_e($t['budget']); ?></span></span>
      <div class="cf-chips" data-chips="single" <?php echo $c; ?>>
        <?php foreach ($t['budgets'] as $b) : ?><button type="button" class="cf-chip" aria-pressed="false" <?php echo $c; ?>><?php sf_e($b); ?></button><?php endforeach; ?>
      </div>
    </div>
    <label class="cf-field cf-full" data-field="message" <?php echo $c; ?>>
      <span class="cf-label" <?php echo $c; ?>><span <?php echo $c; ?>><?php sf_e($t['message']); ?></span></span>
      <textarea name="message" class="cf-input" rows="1" placeholder="<?php sf_a($t['messagePlaceholder']); ?>" <?php echo $c; ?>></textarea>
      <span class="cf-line" aria-hidden="true" <?php echo $c; ?>></span>
    </label>
    <div class="cf-foot cf-full" <?php echo $c; ?>>
      <span class="max-w-[300px] text-[13px] leading-[1.4] text-muted" <?php echo $c; ?>><?php sf_e($t['privacy']); ?></span>
      <button type="submit" class="cf-submit" <?php echo $c; ?>><span class="cf-roll" <?php echo $c; ?>><span <?php echo $c; ?>><?php sf_e($t['submit']); ?></span><span aria-hidden="true" <?php echo $c; ?>><?php sf_e($t['submit']); ?></span></span><span class="cf-arrow" aria-hidden="true" <?php echo $c; ?>>→</span></button>
    </div>
  </div>
  <div class="cf-done hidden" role="status" data-cf-done <?php echo $c; ?>>
    <span class="cf-check" aria-hidden="true" <?php echo $c; ?>><svg width="22" height="22" viewBox="0 0 22 22" fill="none" <?php echo $c; ?>><path d="M4 11.5l4.5 4.5L18 6.5" stroke="#252320" stroke-width="1.6" <?php echo $c; ?>></path></svg></span>
    <p class="text-[40px] leading-[1.05] tracking-[-0.04em]" <?php echo $c; ?>><?php sf_e($t['thanks']); ?></p>
    <p class="max-w-[420px] text-[17px] leading-[1.5] text-muted" <?php echo $c; ?>><?php sf_e($t['thanksText']); ?></p>
  </div>
</form>
