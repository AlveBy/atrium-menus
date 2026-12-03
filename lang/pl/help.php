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
            'summary' => 'Menu witryny, takie jak nagłówek i stopka, z pozycjami ułożonymi w drzewo.',
            'about' => 'Motyw pobiera menu po jego kodzie: header dla górnej części witryny, footer dla dolnej. Menu jest dla jednego języka albo dla wszystkich. Pozycja prowadzi do adresu lub do rekordu modułu i może rozwijać pod sobą rekordy tego modułu.',
            'steps' => [
                'Dodaj menu z kodem header i zostaw „Język” ustawiony na „Wszystkie języki”.',
                'Naciśnij „Dodaj pozycję”, wpisz tytuł i wybierz link.',
                'Przeciągnij pozycje w odpowiedniej kolejności lub na inną pozycję, aby je zagnieździć, i zapisz.',
            ],
            'empty' => 'Tutaj pojawią się dodane menu. Dopóki nie ma menu header, motyw pokazuje własne.',
            'related' => ['pages'],
        ],
    ],
];
