<?php
/* Conditions générales de vente — texte fourni par la cliente (CGV 2026, mise à jour du 26/10/2026),
   mis en forme pour le site : typographie corrigée, « méditation connectée » → « méditation guidée ». */
$page = ['cle' => 'cgv', 'titre' => 'Conditions générales de vente', 'rdv' => false];
require __DIR__ . '/includes/entete.php';
require __DIR__ . '/includes/legal.php';
?>
<?= hero_page('Conditions générales de vente', 'Dernière mise à jour : ' . CGV_MAJ . '.') ?>

<section class="section">
  <div class="conteneur"><div class="prose legale">
    <ul class="liste-feuille">
      <li><?= e(SITE_NOM) ?> — <?= e(LEGAL_NOM) ?></li>
      <li><?= e(LEGAL_STATUT) ?></li>
      <li><?= e(ADRESSE_RUE) ?>, <?= e(ADRESSE_VILLE) ?></li>
      <li>SIRET : <?= e(LEGAL_SIRET) ?></li>
      <li>E-mail : <a href="mailto:<?= e(CGV_EMAIL) ?>"><?= e(CGV_EMAIL) ?></a></li>
    </ul>

    <h2>1. Objet</h2>
    <p>Les présentes Conditions Générales de Vente encadrent les prestations proposées par Harmonie Elvina, réalisées à son cabinet au 3 Chemin du Moulin à Saint-Georges-sur-Baulche, à distance par téléphone ou visioconférence, ou au domicile du client.</p>
    <p>La réservation d’une prestation implique l’acceptation des présentes CGV.</p>

    <h2>2. Les prestations</h2>
    <p>Harmonie Elvina propose les accompagnements suivants :</p>
    <ul class="liste-feuille">
      <li><strong>Guidance à distance</strong> : 30 minutes / 45 €, avec un règlement par virement bancaire lors de la prise de rendez-vous.</li>
      <li><strong>Soin énergétique</strong> : 45 minutes / 70 €, avec un règlement en espèces, en chèque ou par virement bancaire. Si le rendez-vous a lieu à distance, le règlement s’effectue par virement bancaire lors de la prise de rendez-vous.</li>
      <li><strong>Méditation guidée</strong> : entre 20 et 45 minutes / 60 € pour une méditation guidée en cabinet ou au domicile du client (règlement en espèces, en chèque ou par virement bancaire) et 70 € pour une méditation guidée enregistrée et envoyée via WhatsApp (règlement par virement bancaire lors de la prise de rendez-vous).</li>
      <li><strong>Animaux</strong> : communication et/ou soin énergétique — 45 minutes / 70 € (à distance sur photo envoyée en amont avec le prénom, puis retour et échanges par appel téléphonique, ou au domicile du client), avec un règlement en espèces, en chèque ou par virement bancaire. Si le rendez-vous a lieu à distance, règlement par virement bancaire lors de la prise de rendez-vous.</li>
    </ul>
    <p>Si le client souhaite un rendez-vous à son domicile, des frais kilométriques seront calculés au prorata de la distance aller-retour effectuée et seront à régler en plus de la prestation choisie.</p>
    <p>Les prestations proposées sont des séances d’accompagnement médiumnique et énergétique.</p>
    <p>Elles ne constituent ni un acte médical, ni un acte paramédical, ni un suivi psychologique ou thérapeutique.</p>
    <p>Les informations, ressentis et éléments transmis pendant les séances ne constituent pas un diagnostic et ne remplacent pas l’avis ou le suivi d’un professionnel de santé.</p>
    <p>Chaque personne reste libre de ses choix et décisions.</p>

    <h2>3. Réservation</h2>
    <p>Les rendez-vous sont pris en fonction des disponibilités d’Harmonie Elvina Féval, qui vous propose un ou plusieurs créneaux.</p>
    <p>La réservation devient effective après confirmation du rendez-vous et, lorsque cela est prévu, réception du paiement.</p>
    <p>Un message de confirmation de rendez-vous est alors adressé au client.</p>
    <p>Les prestations à distance sont réalisées par téléphone ou visioconférence (avec l’application WhatsApp).</p>
    <p>Pour les prestations en présentiel, le rendez-vous se déroule soit au 3 Chemin du Moulin à Saint-Georges-sur-Baulche, soit au domicile du client.</p>
    <p>Il appartient au client de s’assurer de sa disponibilité à la date et à l’heure convenues et de disposer, pour les prestations à distance, d’un environnement permettant le bon déroulement de la séance (disponibilité durant la séance).</p>

    <h2>4. Tarifs et paiement</h2>
    <p>Les tarifs applicables sont ceux indiqués sur le site au moment de la réservation.</p>
    <p>Harmonie Elvina Féval bénéficie du régime de franchise en base de TVA.</p>
    <p>TVA non applicable — article 293 B du Code général des impôts.</p>
    <p>Pour toute prestation à distance, le règlement par virement bancaire lors de la prise de rendez-vous est obligatoire.</p>
    <p>Les modalités et conditions de paiement sont communiquées au client lors de la confirmation de la commande.</p>

    <h2>5. Annulation et report</h2>
    <p>Toute demande d’annulation ou de report doit être communiquée dans les meilleurs délais.</p>
    <p>En cas d’annulation par Harmonie Elvina Féval, un autre rendez-vous pourra être proposé. Si aucun nouveau rendez-vous ne peut être convenu, et que la prestation a été réglée lors de la réservation, elle sera intégralement remboursée.</p>
    <p>En cas d’annulation par le client moins de 24 heures avant le rendez-vous, la prestation reste due, sous réserve des dispositions légales applicables, notamment concernant le droit de rétractation.</p>
    <p>En cas d’absence au rendez-vous sans prévenir, la prestation est également considérée comme due, sous réserve des dispositions légales applicables.</p>

    <h2>6. Déroulement des séances</h2>
    <p>Les prestations nécessitent un environnement calme permettant de disposer de suffisamment de tranquillité et de confidentialité pendant la séance.</p>
    <p>Pour les séances en présentiel, le client s’engage à se présenter au lieu et à l’heure convenus.</p>
    <p>En cas de comportement violent, menaçant, injurieux, inapproprié ou abusif, Harmonie Elvina Féval se réserve le droit d’interrompre la séance.</p>
    <p>Aucun propos ou comportement à caractère discriminatoire, sexuel, violent ou harcelant ne sera accepté.</p>

    <h2>7. Droit de rétractation</h2>
    <p>Conformément à la réglementation applicable aux contrats conclus à distance, le client consommateur dispose en principe d’un délai de 14 jours pour exercer son droit de rétractation à compter de la conclusion du contrat.</p>
    <p>Lorsque le client souhaite que la prestation commence avant la fin de ce délai, il doit en faire la demande expresse lors de la réservation.</p>
    <p>Lorsque la prestation est entièrement exécutée avant la fin du délai de rétractation, le client ne perd son droit de rétractation que si les conditions légales applicables sont réunies, notamment son accord préalable exprès à l’exécution anticipée et sa reconnaissance de la perte de ce droit une fois la prestation entièrement exécutée.</p>
    <p>Le formulaire type de rétractation est disponible <a href="#retractation">en annexe des présentes CGV</a>.</p>

    <h2>8. Responsabilité et limites des prestations</h2>
    <p>Les prestations proposées par Harmonie Elvina Féval ont pour objectif d’apporter un accompagnement, des éclairages, des pistes de réflexion et des clés de compréhension.</p>
    <p>Elles ne garantissent aucun résultat particulier et ne constituent pas une promesse de changement ou de guérison.</p>
    <p>Elles ne remplacent en aucun cas une consultation auprès d’un médecin, d’un psychologue ou de tout autre professionnel de santé lorsque celle-ci est nécessaire.</p>
    <p>Harmonie Elvina Féval encourage toute personne rencontrant des difficultés médicales ou psychologiques à consulter un professionnel de santé compétent.</p>

    <h2>9. Données personnelles</h2>
    <p>Les données personnelles collectées dans le cadre des réservations et des échanges sont utilisées uniquement pour la gestion des demandes, des rendez-vous, des prestations et des obligations administratives et légales.</p>
    <p>Les modalités de traitement des données personnelles sont détaillées dans la <a href="politique-de-confidentialite.php">Politique de confidentialité</a> disponible sur le site.</p>

    <h2>10. Litige — Médiation à la consommation</h2>
    <p>En cas de litige entre le Client et l’entreprise, ceux-ci s’efforceront de le résoudre à l’amiable (le Client adressera une réclamation écrite auprès du professionnel ou, le cas échéant, auprès du Service Relations Clientèle du professionnel).</p>
    <p>À défaut d’accord amiable ou en l’absence de réponse du professionnel dans un délai raisonnable d’un (1) mois, le Client consommateur au sens de l’article L.612-2 du code de la consommation a la possibilité de saisir gratuitement, si un désaccord subsiste, le médiateur compétent inscrit sur la liste des médiateurs établie par la Commission d’évaluation et de contrôle de la médiation de la consommation en application de l’article L.615-1 du code de la consommation, à savoir :</p>
    <p>La Société Médiation Professionnelle<br>
      <a href="https://www.mediateur-consommation-smp.fr" rel="noopener">www.mediateur-consommation-smp.fr</a><br>
      Alteritae, 5 rue Salvaing, 12000 Rodez</p>

    <h2>11. Acceptation des CGV</h2>
    <p>La réservation d’une prestation implique la prise de connaissance et l’acceptation des présentes Conditions Générales de Vente.</p>

    <h2 id="retractation">Annexe — Formulaire type de rétractation</h2>
    <p>À l’attention d’Harmonie Elvina — Harmonie Elvina Féval</p>
    <p>Je vous notifie par la présente ma rétractation du contrat portant sur la prestation suivante :</p>
    <p>Prestation :<br>Date de réservation :<br>Date prévue de la prestation :<br>Nom :<br>Adresse :<br>E-mail :</p>
    <p>Date :</p>
    <p>Signature :<br>(uniquement en cas de notification sur papier)</p>
  </div></div>
</section>
<?php require __DIR__ . '/includes/pied.php'; ?>
