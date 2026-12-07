<?php
/**
 * Contenus partagés entre les pages : séances, autres accompagnements, témoignages.
 * Les textes sont ceux du site actuel (quelques fautes de frappe évidentes corrigées, voir LISEZMOI).
 */
declare(strict_types=1);

$FRAIS_KM = 'Pour tout déplacement à domicile, les frais kilométriques sont à ajouter au montant de la séance.';

$SEANCES = [
    'guidance' => [
        'titre'    => 'Guidance',
        'icone'    => 'couronne',
        'accroche' => "Une question ? Besoin d'un éclairage concernant une situation ?",
        'texte'    => [
            "Une séance de guidance où je reçois des informations sous différentes formes qui nous permettent d'explorer ensemble les multiples potentiels qui se présentent à vous.",
        ],
        'resume'   => ['Durée' => '30 minutes', 'Lieu' => 'À distance', 'Tarif' => '45 €'],
        'pratique' => [
            'Déroulement' => ['Uniquement à distance, via une visio WhatsApp.'],
            'Durée'       => ['30 minutes.'],
            'Tarif'       => ['45 €, réglés par virement bancaire lors de la prise de rendez-vous.'],
        ],
        'notes'    => [],
    ],
    'soin' => [
        'titre'    => 'Soin énergétique',
        'icone'    => 'soin',
        'accroche' => "Nous allons à la racine de ces maux car pour moi, il est essentiel d'aller à leur rencontre pour écouter ce qu'ils ont à nous dire.",
        'texte'    => [
            "Que ce soit un nettoyage énergétique, un accompagnement à laisser s'exprimer les émotions qui ont besoin de l'être ou encore des douleurs physiques, je fonctionne de la même manière : nous allons à la racine de ces maux car pour moi, il est essentiel d'aller à leur rencontre pour écouter ce qu'ils ont à nous dire.",
        ],
        'resume'   => ['Durée' => '45 minutes', 'Lieu' => 'Cabinet, domicile ou à distance', 'Tarif' => '70 €'],
        'pratique' => [
            'Déroulement' => ['À mon cabinet, à domicile ou à distance sur photo.'],
            'Durée'       => ['45 minutes.'],
            'Tarif'       => ['70 €, réglés en espèces, en chèque ou par virement bancaire. Si le rendez-vous a lieu à distance : règlement par virement bancaire lors de la prise de rendez-vous.'],
        ],
        'notes'    => [$FRAIS_KM],
    ],
    'meditation' => [
        'titre'    => 'Méditation guidée',
        'icone'    => 'meditation',
        'accroche' => "Un temps de pause, de retour à toi, une méditation guidée que je canalise pour t'offrir ce que tu as besoin de recevoir.",
        'texte'    => [
            "Un temps de pause, de retour à toi, une méditation guidée que je canalise pour t'offrir ce que tu as besoin de recevoir.",
        ],
        'resume'   => ['Durée' => '20 à 45 minutes', 'Lieu' => 'Cabinet, domicile ou à distance', 'Tarif' => '60 € ou 70 € (enregistrée)'],
        'pratique' => [
            'Déroulement' => [
                'À mon cabinet, à domicile ou à distance (visio WhatsApp ou enregistrement).',
                "Pour une méditation guidée enregistrée et transmise via WhatsApp, merci de m'envoyer une photo récente de vous en amont.",
            ],
            'Durée'       => ['Variable, entre 20 et 45 minutes.'],
            'Tarif'       => [
                '60 € pour une méditation guidée en cabinet ou à domicile, réglés en espèces, en chèque ou par virement bancaire.',
                '70 € pour une méditation guidée enregistrée, réglés par virement bancaire lors de la prise de rendez-vous.',
            ],
        ],
        'notes'    => [$FRAIS_KM],
    ],
];

$AUTRES = [
    'animaux' => [
        'titre' => 'Communication & soins aux animaux',
        'icone' => 'animaux',
        'texte' => "Je te propose d'entrer en communication avec ton animal si tu souhaites discuter avec lui ou si tu as des questions à lui poser.",
        'url'   => 'animaux.php',
        'lien'  => 'Les séances pour les animaux',
    ],
    'nettoyage' => [
        'titre' => 'Nettoyage énergétique de lieux',
        'icone' => 'lieux',
        'texte' => 'Pour cette prestation, nous intervenons à deux au sein de votre lieu de vie ou de votre lieu de travail afin de les nettoyer énergétiquement.',
        'url'   => 'nettoyage-energetique-lieux.php',
        'lien'  => 'Le nettoyage de lieux',
    ],
];

/* Témoignages (page « Vos témoignages » du site actuel, textes non modifiés). « vedette » : affichés sur l'accueil. */
$TEMOIGNAGES = [
    /* Avis Google (ajoutés les 6 et 7/12/2026) : Google n'affiche que des dates relatives, dates estimées. */
    ['date' => '2026-11-08', 'auteur' => 'Aurore Bachelet', 'source' => 'Google', 'texte' => "Très professionnelle, à l’écoute et forces de propositions!\nAttentive et bienveillante.\nJ’ai eu la chance de faire deux séances avec Harmonie, qui m’ont profondément apaisée.\nLors de la seconde séance, elle a utilisé sa voix, en plus du soin et cela m’a fait plus apaisée.\nJe recommande.\nBelle personne a rencontrer sans modération!"],
    ['date' => '2026-09-06', 'auteur' => 'Emilie Allain', 'source' => 'Google', 'texte' => "Une thérapeute très sympathique, douce et profondément à l'écoute.\nElle met rapidement en confiance et propose des clés concrètes pour avancer et évoluer à son rythme.\nSes soins sont particulièrement apaisants, on en ressort plus serein et aligné."],
    ['date' => '2025-12-01', 'auteur' => 'Cricri T', 'source' => 'Google', 'annee_seule' => true, 'texte' => "Bonjour les amis,\n\nCe n'ai pas trop dans mes habitudes de publier des messages perso mais je ressens aujourd'hui le besoin de vous partager quelque chose de très important à mes yeux et dans mon âme. . . Alors je me lance 😊.\n\nDe véritables dons dans une âme étincelante!!!\n\nC'est comme cela que je souhaite vous présenter Harmonie Elvina.\nJe remercie le destin, le ciel, ma petite sœur Adeline Chalon-tarnaud. . .\n\nM'avoir donné la chance et l'opportunité de croiser le chemin d' Harmonie Elvina à été et est encore une bénédiction pour moi.\nElle en a déjà tant fait pour m'aider (ce en peu de temps) 😊 et pour apaiser aussi d'autres âmes (humaines ou animales). . .\n\nJe ne peux que vous souhaiter de croiser un jour son chemin, pour que vous puissiez comprendre de quoi je parle et ce que je ressens comme bien-être en sa compagnie et encore après l'avoir quitté ☺️.\n\nMille mercis d'être toi Harmonie Elvina!!!\n\nC'est ma façon de te remercier et ce n'est rien en comparaison de se que tu m'as amené à voir, à comprendre, à ressentir pour m'aider à vivre plus sereinement.\n\n💫🌟🌝🌞🌹💖"],
    ['date' => '2026-04-01', 'auteur' => 'Florence Bouchoux', 'source' => 'Google', 'texte' => "J’ai eu la chance de faire 2 séances avec cette professionnelle et je ne peux que recommander son accompagnement. Dès le début, je me suis sentie en confiance grâce à sa douceur, son écoute et sa grande bienveillance.\n\nC’est une personne authentique, investie et profondément humaine, qui prend vraiment le temps d’accompagner avec respect et sans jugement.\nUne très belle expérience que je referai sans hésiter ✨"],
    ['date' => '2026-03-02', 'auteur' => 'Camille Deschamps', 'source' => 'Google', 'texte' => "J’ai consulté Harmonie pour aider mon fils qui avait trop de colère en lui. Elle a réussi à lui enlever. J’ai redécouvert mon petit garçon agréable, vif, gentil. Je ne la remercierai jamais assez."],
    ['date' => '2026-03-01', 'auteur' => 'Camille Deschamps', 'source' => 'Google', 'texte' => "Harmonie a réussi à m’aider à retrouver ma liberté! Encore merci!"],
    ['date' => '2026-03-01', 'auteur' => 'Perrine MICHEL', 'source' => 'Google', 'texte' => "Harmonie est très douce très à l’écoute vous pouvez y allez les yeux fermés pour n’importe quel soin ! Merci à toi !"],
    ['date' => '2026-03-01', 'auteur' => 'Anaïs PAULIN', 'source' => 'Google', 'texte' => "J'ai consulté Harmonie pour un soin énergétique et c'est une vraie professionnelle avec toutes les explications et réponses à mes questions. J'y retournerai sans hésiter."],
    ['date' => '2025-05-15', 'auteur' => 'Ornella DHEURLE', 'source' => 'Google', 'annee_seule' => true, 'texte' => "Séance très enrichissante.\nHarmonie Elvina est à l’écoute et propose un accompagnement clair et respectueux. Une belle découverte que je recommande."],
    ['date' => '2025-05-14', 'auteur' => 'Monique CHABIN', 'source' => 'Google', 'annee_seule' => true, 'texte' => "Je recommande vivement Harmonie, j'ai eu l'occasion de faire un soin.\nCe soin énergétique m'a fait réellement du bien.\nN'hésitez pas à la contacter."],
    ['date' => '2026-03-03', 'auteur' => "Alexandra Danzi", 'source' => 'Google', 'texte' => "Bonjour ,\nJ’ai pris rendez-vous avec harmonie pour mon fils car il avait des petits soucis angoisse , de la tristesse , de L’énervement , de la peur…. il n’arrivait pas à dormir dans son lit\nune semaine après le résultat est magnifique je sais pas si c’est le mot qui faut employés , mais le résultat est là : il est moins triste , moins angoissée, il arrive à Redormir dans son lit moins Énervé .\nje vous la recommande car c’est une professionnelle avec une douceur et une gentillesse et elle est à l’écoute .\nC’est la première fois que je vais la voir pour mon fils.\nJe tiens à la remercier infiniment ."],
    ['date' => '2025-10-20', 'auteur' => "Evelyne Feval", 'source' => 'Google', 'annee_seule' => true, 'texte' => "J' ai été amenée à faire appel à Harmonie et Floriane pour une purification de mon appartement. De part leur sérieux et leur professionnalisme, elles ont su y apporter une certaine sérénité en balayant toutes les mauvaises énergies qui circulaient chez moi. Depuis j'ai un appartement sain et lumineux où je m'y sens encore mieux. Un grand merci à elles, je recommande vivement."],
    ['date' => '2025-09-20', 'auteur' => "Thomas Herbelin", 'source' => 'Google', 'annee_seule' => true, 'texte' => "Une expérience profonde et apaisante ! Harmonie a su rééquilibrer les énergies de ma maison avec douceur et justesse. On ressent immédiatement la différence après son intervention. Je recommande à tous ceux qui souhaitent retrouver paix et sérénité chez eux."],
    ['date' => '2025-09-19', 'auteur' => "Anne", 'source' => 'Google', 'annee_seule' => true, 'texte' => "J'ai déjà fait deux rendez-vous avec Harmonie. Un premier pour un contact défunt. Cette séance m'a beaucoup apporté, réconforté et apaisé. J'ai été bluffée par la rapidité des messages, et tout était juste.\nJ'ai ensuite fait un soin énergétique qui m'a permis de mettre en place des actions et d'être plus alignée avec les choix qui se présentent à moi. Je me sens mieux dans mon corps. Merci, Harmonie, pour ton accompagnement."],
    ['date' => '2025-05-13', 'auteur' => "Floriane Vicente", 'source' => 'Google', 'annee_seule' => true, 'texte' => "Une très belle rencontre, très enrichissante.\nHarmonie est une personne bienveillante, à l'écoute et dans l'accompagnement.\nElle a une vision très juste des problématiques que l'on peut avoir.\nJe recommande cette belle personne."],
    ['date' => '2025-04-20', 'auteur' => "FRITZ Amélie", 'source' => 'Google', 'annee_seule' => true, 'texte' => "J'ai eu l'occasion de faire plusieurs séances régulières avec Harmonie elle possède un don incroyable pour capter les énergies. Grâce à ses soins et aux exercices qu'elle propose, j'ai pu me libérer, lâcher prise et j'ai surtout appris beaucoup de choses sur moi-même. Harmonie est une professionnelle à l'écoute, avec beaucoup de bienveillance et de douceur. Je vous la recommande vivement !"],
    ['date' => '2025-03-21', 'auteur' => "Adeline CHALON", 'source' => 'Google', 'annee_seule' => true, 'texte' => "Un vrai bonheur, j'ai eu droit à un soin énergétique d'une heure en cadeau et c'était magique. Selon ce qu'elle a vu en moi elle a alternée entre tambour, musique et chant.\nHarmonie a calmé beaucoup de mes douleurs pendant ce soin.\nElle ressent des choses sur nous, notre passé et demande notre permission pour nous transmettre d'éventuelles messages qu'elle reçoit.\nJe suis ressorti, j'étais comme sur un nuage.\nMais ce n'est pas que ça, c'est aussi un suivi.\n\nJ'ai eu l'occasion de pouvoir faire deux parties du jeu de la transformation en compagnie de Harmonie. Ses deux parties sur plusieurs mois d'intervalles m'ont donné des réponses et ont commencé à changer ma vie.\n\nMerci beaucoup pour tout ça Harmonie Elvina ❤️"],
    ['date' => '2025-03-20', 'auteur' => "Sébastien Chalon-Dorison", 'source' => 'Google', 'annee_seule' => true, 'texte' => "Je recommande vivement les séances que propose Harmonie Elvina à quiconque cherche à se libérer de blocage, à retrouver son équilibre énergétique ou simplement à mieux se comprendre. Son accompagnement est un véritable cadeau pour ceux qui désirent améliorer leur sommeil, diminuer une anxiété, un regain d'énergie et de vitalité au quotidien ou ceux qui sont prêts à s'ouvrir à une transformation profondes et positive."],
    ['date' => '2024-12-21', 'auteur' => 'Sandra', 'texte' => "Mille mercis pour la méditation! Aucun soucis pour le son, c'est très peu et le peut qu'on entend n'est pas gênant du tout pour l'expérience car cela m'a parlé au niveau corporel aussi ! J'ai senti des résistances à lâcher de mon côté et en même temps, je sens qu'un travail a commencé et je vais pouvoir le poursuivre en faisant régulièrement cette méditation. C'est pour moi un bel outil de guérison dont j'ai besoin en ce moment, et c'est ce qu'il me fallait. Merci et BRAVO à toi !"],
    ['date' => '2024-12-10', 'auteur' => 'Aurore Della-Siega', 'vedette' => true, 'texte' => "Merci beaucoup Harmonie pour toute la douceur, la bienveillance et le bien-être que tu m’apportes pendant ma grossesse. J’étais très fatiguée et tu as su me redonner de l’énergie et un mieux-être. Tu es toujours très à l’écoute et cela fait un bien fou. Encore merci."],
    ['date' => '2024-10-23', 'auteur' => 'Anne Blobel', 'vedette' => true, 'texte' => "J'ai pu faire une guidance avec Harmonie Elvina et ce fut un moment magnifique et très émouvant. Elle a pu me donner des informations très précises et utiles en lien avec mon développement professionnel. C'était concret et très juste. Merci infiniment pour cet échange Je vous recommande vivement de la contacter"],
    ['date' => '2024-05-12', 'auteur' => 'Sébastien Chalon Dorison', 'texte' => "Harmonie a réussi à faire en sorte de me sentir apaisé et détendu comme jamais. Des douleurs au genou gauche et au talon droit avaient disparues à la fin de la séance. En milieu de séance, je me suis senti deux fois \"rempli\" d'une vague d'énergie et de bien être de la tête aux pieds puis des pieds à la tête, et tout au long de la séance, grâce aux mains chaudes et apaisantes d'Harmonie, la musique personnalisée, les vibrations des instruments choisis, j'étais dans une bulle de bien être que je n'avais pas ressenti depuis longtemps. Merci mille et une fois pour ce moment à moi."],
    ['date' => '2024-05-11', 'auteur' => 'Adeline Chalon-Tarnaud', 'texte' => "J'ai de gros problèmes de santé avec des traitements médicaux depuis presque 10 ans. Harmonie à réussi à m'apaiser avec musique, encens, pierres, tambour et surtout \"elle\" avec ses mains chaudes qui parcouraient mes douleurs. Même Kaïna (la chatte) est venue travailler sur moi. Je suis reparti après 1h de bonheur. Merci encore"],
    ['date' => '2024-04-20', 'auteur' => 'FanyFany Stéphanie', 'texte' => "J'ai eu la chance de bénéficier d'un soin énergétique avec harmonie c'était une séance au top avec douceur harmonie et très professionnelle est à l'écoute de la personne si vous souhaitez profiter de ses services alors allez y sans hésité merci beaucoup a toi vraiment."],
    ['date' => '2023-10-06', 'auteur' => 'Axe Petitcollot', 'texte' => "Très bonne expérience dans la purification des lieux et communication défunt, même si ce n’est pas simple, Harmonie sait guider et expliquer simplement."],
    ['date' => '2023-01-02', 'auteur' => 'Anne Sophie Renouard', 'texte' => "J'ai bénéficié d'une guidance de la part d'Harmonie. Celle ci a pris tout son sens les jours qui ont suivi."],
    ['date' => '2022-11-20', 'auteur' => 'Sarah Guilloteaux', 'texte' => "Après un soin énergétique, je recommande les yeux fermés, Harmonie est une personne douce, disponible à qui on peut faire confiance."],
    ['date' => '2022-11-08', 'auteur' => 'Guinguette Armance', 'texte' => "Très bon soin énergétique, je recommande vivement."],
    ['date' => '2022-11-03', 'auteur' => 'Laeticia Peix', 'texte' => "J'ai pu bénéficier de nombreuses prestations (guidances, méditations etc) qui ont toujours répondu à mes besoins... Harmonie s'adapte à votre demande et vous propose un accompagnement personnalisé. Un accueil chaleureux qui permet de se sentir en confiance... Je recommande les yeux fermés."],
    ['date' => '2022-10-30', 'auteur' => 'Michael Maîtrehenri', 'texte' => "Sorti de ma séance très détendu ! Très efficace ! Me sent bien je le recommande vivement. Merci Harmonie."],
    ['date' => '2022-10-28', 'auteur' => "Fa'N'y", 'texte' => "Très agréable, j'y suis allez aujourd'hui pour un soin je reviendrai je recommande. Très professionnelle et à l'écoute. Merci à toi."],
    ['date' => '2022-10-25', 'auteur' => 'Lou Lou', 'texte' => "Très bien, je recommande les yeux fermés."],
    ['date' => '2022-10-23', 'auteur' => 'Laurianne Mths', 'vedette' => true, 'texte' => "J’ai consulté Harmonie dans le courant de l’été. J’avais des insomnies et du mal à arrêter mes pensées. Après un soin et des conseils je dors mieux et j’arrive à mieux discipliner mes pensées pour me reconcentrer sur l’instant présent. Merci."],
    ['date' => '2022-10-22', 'auteur' => 'Alexandra Derosin', 'texte' => "Je suis allée voir Harmonie pour différents soins (guidances, méditations...) et je peux vous affirmer que je me sentais bien mieux après, moins stressée, plus détendue et sereine. Vous pouvez y aller les yeux fermés. Harmonie est une professionnelle digne de confiance, très agréable et à l'écoute de vos besoins."],
    ['date' => '2022-10-21', 'auteur' => 'Shereen Devulder', 'texte' => "J'ai pour ma part testé les soins énergétiques par apposition des mains et les méditations guidées. C'était vraiment super et j'ai ressenti un vrai bien-être me traverser le corps. Les méditations guidées sont aussi vraiment exceptionnelles, au point qu'émane d'Harmonie un son de voix venu d'ailleurs qui vous transporte ailleurs. Un grand merci pour ce séances Harmonie !!!!"],
];
