<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the menus' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/menus',

    'pages' => [
        'menus' => [
            'summary' => 'Les menus du site, comme l’en-tête et le pied de page, avec leurs éléments en arborescence.',
            'about' => 'Le thème demande un menu par son code : header pour le haut du site, footer pour le bas. Un menu vaut pour une langue ou pour toutes. Un élément renvoie à une adresse ou à un enregistrement d’un module, et peut déployer sous lui les enregistrements de ce module.',
            'steps' => [
                'Ajoutez un menu avec le code header et laissez « Langue » sur « Toutes les langues ».',
                'Cliquez sur « Ajouter un élément », écrivez le titre et choisissez le lien.',
                'Faites glisser les éléments dans l’ordre voulu, ou sur un autre élément pour les imbriquer, puis enregistrez.',
            ],
            'empty' => 'Les menus que vous ajoutez apparaissent ici. Tant qu’il n’y a pas de menu header, le thème affiche le sien.',
            'related' => ['pages'],
        ],
    ],
];
