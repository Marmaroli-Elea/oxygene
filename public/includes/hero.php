<section class="hero<?= empty($heroTexte) ? ' hero--petit' : '' ?>">
    <canvas class="hero__terrain" data-terrain data-seed="<?= (int) ($heroSeed ?? 0) ?>" data-pitch="-4" aria-hidden="true"></canvas>
    <div class="wrap hero__content">
        <h1>
            <?= e($heroTitre) ?>
            <?php if (!empty($heroAccent)): ?><span class="hero__accent"><?= e($heroAccent) ?></span><?php endif; ?>
        </h1>
    <?php if (!empty($heroTexte)): ?><p class="hero__texte"><?= e($heroTexte) ?></p><?php endif; ?>
    <?php if (!empty($heroBoutons)): ?>
      <div class="hero__boutons">
        <a href="/categorie.php?slug=vetements" class="btn">Découvrir les produits</a>
        <a href="/a-propos.php" class="btn btn--light">Notre histoire</a>
      </div>
    <?php endif; ?>
  </div>
</section>