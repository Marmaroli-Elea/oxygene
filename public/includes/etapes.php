<?php
$points = [[30, 150, 'Panier'], [210, 118, 'Informations'], [380, 128, 'Paiement'], [560, 70, 'Vérification'], [760, 22, 'Confirmée']];
$pct = [0, 24.4, 47.2, 72.5, 100];
$i = $etapeIndex ?? 0;
?>
<div class="wrap">
  <div class="etapes">
    <svg viewBox="0 -30 800 220" role="img" aria-label="Étape <?= $i + 1 ?> sur 5 : <?= e($points[$i][2]) ?>">
      <path d="M30 150 L210 118 L380 128 L560 70 L760 22 L800 60 L800 190 L0 190 Z" fill="#AA8A66" opacity=".18"/>
      <path d="M30 150 L210 118 L380 128 L560 70 L760 22" fill="none" stroke="#40271E" stroke-opacity=".3" stroke-width="3" stroke-dasharray="2 8" stroke-linecap="round"/>
      <path class="etapes__trace" style="--fin: <?= 100 - $pct[$i] ?>" d="M30 150 L210 118 L380 128 L560 70 L760 22" fill="none" stroke="#6B7330" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" pathLength="100" stroke-dasharray="100" stroke-dashoffset="<?= 100 - $pct[$i] ?>"/>
      <?php foreach ($points as $k => [$x, $y, $label]): ?>
        <circle cx="<?= $x ?>" cy="<?= $y ?>" r="9" fill="<?= $k <= $i ? '#6B7330' : '#D9CBB8' ?>" stroke="#FFFFFF" stroke-width="3"/>
        <text x="<?= $x ?>" y="<?= $y + 32 ?>" text-anchor="middle" fill="#40271E" font-size="15" font-weight="<?= $k === $i ? 700 : 500 ?>"><?= e($label) ?></text>
      <?php endforeach; ?>
      <path d="M760 22 V-18 L784 -10 L760 -2" fill="#6B7330" stroke="#40271E" stroke-width="2" stroke-linejoin="round"/>
      <g transform="translate(<?= $points[$i][0] ?> <?= $points[$i][1] - 26 ?>)">
        <circle r="16" fill="#40271E"/>
        <path d="M-5 6 L0 -7 L5 6 M-3 1 H3" fill="none" stroke="#F2DEC4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </g>
    </svg>
  </div>
</div>