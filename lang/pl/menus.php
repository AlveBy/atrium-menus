<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'module' => 'Menu',
    'create' => 'Dodaj menu',
    'code_taken' => 'Menu o tym kodzie dla tego języka już istnieje.',
    'fields' => [
        'code_hint' => 'Po nim motyw pobiera menu: header, footer.',
        'language' => 'Język',
        'all_languages' => 'Wszystkie języki',
        'items' => 'Pozycje',
        'add_item' => 'Dodaj pozycję',
        'title' => 'Tytuł',
        'link' => 'Link',
        'target' => 'Otwiera się w',
        'same_window' => 'Tym samym oknie',
        'new_window' => 'Nowym oknie',
        'icon' => 'Ikona',
        'icon_hint' => 'Klasy CSS ikony, na przykład „icon icon-phone”.',
        'source' => 'Rozwiń poniżej',
        'source_hint' => 'Rekordy modułu pojawiają się pod pozycją i odświeżają się same.',
        'source_none' => 'Nic',
        'source_depth' => 'Poziomy do rozwinięcia',
    ],
    'actions' => [
        'add_to_header' => 'Dodaj do górnego menu',
        'no_header' => 'Strona nie ma górnego menu dla wszystkich języków. Utwórz menu z kodem „header”.',
        'already' => '„:title” jest już w górnym menu.',
        'added' => '„:title” dodano na koniec górnego menu.',
    ],
    'builder' => [
        'label' => 'Menu',
    ],
    'places' => [
        'errors' => [
            'menu' => 'Wybierz menu.',
            'title' => 'Wpisz tytuł o długości do 255 znaków.',
            'place' => 'Miejsce w menu jest nieprawidłowe.',
        ],
    ],
];
