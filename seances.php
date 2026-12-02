<?php
/* Séances : guidance, soin énergétique, méditation connectée (+ accompagnement personnalisé) */
$page = [
    'cle'         => 'seances',
    'titre'       => 'Séances',
    'description' => 'Guidance, soin énergétique et méditation connectée avec Harmonie Elvina, médium énergéticienne : déroulement, durée et tarifs.',
];
require __DIR__ . '/includes/entete.php';

$detail = ['guidance', 'soin', 'meditation'];
// Trois séances indépendantes, au choix (« ou » entre chaque) ; l'accompagnement est présenté à part.
$sommaire = '<ul class="sommaire sommaire--choix" aria-label="Les trois séances au choix">';
foreach ($detail as $cle) {
    $s = $SEANCES[$cle];
    $sommaire .= '<li><a href="#' . e($cle) . '">' . icone($s['icone']) . e($s['titre']) . '</a></li>';
}
$sommaire .= '</ul><p class="sommaire-suite">Pour aller plus loin, sur plusieurs séances : <a href="#accompagnement">l’accompagnement énergétique personnalisé</a>.</p>';
?>
<?= hero_page('Les séances', 'Trois séances au choix, selon ton besoin du moment : une guidance, un soin énergétique ou une méditation connectée. Chacune est une séance à part entière.', '', [], $sommaire) ?>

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

<section class="section section--lichen" id="accompagnement" aria-labelledby="accompagnement-titre">
  <div class="conteneur ouverture">
    <div class="ouverture__visuel"><?= photo('sentier', 'Un sentier étroit qui s’enfonce dans la forêt', '20rem') ?></div>
    <div>
      <p class="surtitre">Pour aller plus loin, sur plusieurs séances</p>
      <h2 id="accompagnement-titre"><?= e($SEANCES['accompagnement']['titre']) ?></h2>
      <p>Plutôt qu’une séance ponctuelle, un accompagnement sur plusieurs séances, qui peut faire appel à la guidance, au soin énergétique et à la méditation connectée selon ce qui se présente.</p>
      <p><?= e($SEANCES['accompagnement']['accroche']) ?></p>
      <?= infos_seance($SEANCES['accompagnement']['resume']) ?>
      <p><a class="bouton bouton--mousse" href="accompagnement-energetique.php">Découvrir l’accompagnement</a></p>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/bloc-aussi.php'; ?>
<?php require __DIR__ . '/includes/pied.php'; ?>
