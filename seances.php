<?php
/* Séances : guidance, soin énergétique, méditation guidée */
$page = [
    'cle'         => 'seances',
    'titre'       => 'Séances',
    'description' => 'Guidance, soin énergétique et méditation guidée avec Harmonie Elvina, médium énergéticienne : déroulement, durée et tarifs.',
];
require __DIR__ . '/includes/entete.php';

$detail = ['guidance', 'soin', 'meditation'];
// Trois séances indépendantes, au choix (« ou » entre chaque).
$sommaire = '<ul class="sommaire sommaire--choix" aria-label="Les trois séances au choix">';
foreach ($detail as $cle) {
    $s = $SEANCES[$cle];
    $sommaire .= '<li><a href="#' . e($cle) . '">' . icone($s['icone']) . e($s['titre']) . '</a></li>';
}
$sommaire .= '</ul>';
?>
<?= hero_page('Les séances', 'Trois séances au choix, selon ton besoin du moment : une guidance, un soin énergétique ou une méditation guidée. Chacune est une séance à part entière.', '<div class="illustration"><img src="assets/img/illu-seances.svg" width="420" height="460" alt="Dessin : une personne assise en tailleur, de dos, en méditation face au soleil"></div>', [], $sommaire) ?>

<section class="section">
  <div class="conteneur">
<?php foreach ($detail as $cle): $s = $SEANCES[$cle]; ?>
    <article class="bloc-seance" id="<?= e($cle) ?>" aria-labelledby="titre-<?= e($cle) ?>">
      <div class="bloc-seance__texte">
        <div class="bloc-seance__titre"><?= icone($s['icone']) ?><h2 id="titre-<?= e($cle) ?>"><?= e($s['titre']) ?></h2></div>
<?php if ($cle === 'guidance'): ?>
        <p><?= e($s['accroche']) ?></p>
<?php endif; ?>
<?php foreach ($s['texte'] as $para): ?>
        <p><?= e($para) ?></p>
<?php endforeach; ?>
      </div>
      <?= fiche_pratique($s['pratique'], $s['notes']) ?>
    </article>
<?php endforeach; ?>
    <p class="mention">Toutes les prestations que je propose ne se substituent pas à un avis ou à un traitement médical.</p>
  </div>
</section>


<?php require __DIR__ . '/includes/bloc-aussi.php'; ?>
<?php require __DIR__ . '/includes/pied.php'; ?>
