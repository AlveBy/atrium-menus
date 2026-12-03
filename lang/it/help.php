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
            'summary' => 'I menu del sito, come l’intestazione e il piè di pagina, con le voci ad albero.',
            'about' => 'Il tema richiama un menu tramite il suo codice: header per la parte alta del sito, footer per quella bassa. Un menu vale per una lingua o per tutte. Una voce rimanda a un indirizzo o a un record di un modulo, e può mostrare sotto di sé i record di quel modulo.',
            'steps' => [
                'Aggiungi un menu con il codice header e lascia «Lingua» su «Tutte le lingue».',
                'Premi «Aggiungi voce», scrivi il titolo e scegli il link.',
                'Trascina le voci nell’ordine giusto, o sopra un’altra voce per annidarle, e salva.',
            ],
            'empty' => 'I menu che aggiungi compaiono qui. Finché non c’è un menu header, il tema mostra il proprio.',
            'related' => ['pages'],
        ],
    ],
];
