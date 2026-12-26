<?php
/** Données communes aux pages légales. Les champs « à compléter » sont signalés visuellement. */
const HEBERGEUR = 'o2switch, Chemin des Pardiaux, 63000 Clermont-Ferrand, France — 04 44 44 60 40 — www.o2switch.fr';
const LEGAL_MAJ = '26 décembre 2026';
const CGV_MAJ   = '26 octobre 2026';   // date figurant sur les CGV fournies par la cliente

/* Identité légale (CGV 2026 de la cliente ; SIRET vérifié actif sur recherche-entreprises.api.gouv.fr) */
const LEGAL_NOM    = 'Harmonie Elvina Féval';
const LEGAL_STATUT = 'Entrepreneur individuel (micro-entreprise)';
const LEGAL_SIRET  = '919 663 146 00018';
const LEGAL_TVA    = 'TVA non applicable, article 293 B du Code général des impôts';
const CGV_EMAIL    = 'harmonie.feval@gmail.com';   // adresse indiquée dans les CGV

/** Champ à compléter par la cliente (visible sur la maquette). */
function a_remplir(string $quoi): string
{
    return '<mark class="a-remplir">[à compléter : ' . e($quoi) . ']</mark>';
}
