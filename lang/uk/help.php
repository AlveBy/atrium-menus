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
            'summary' => 'Меню сайту, наприклад верхнє й нижнє, з пунктами у вигляді дерева.',
            'about' => 'Тема запитує меню за кодом: header — для верху сайту, footer — для низу. Меню робиться для однієї мови або для всіх. Пункт веде на адресу або на запис модуля й може сам розгортати під собою записи цього модуля.',
            'steps' => [
                'Додайте меню з кодом header і залиште в полі «Мова» значення «Усі мови».',
                'Натисніть «Додати пункт», напишіть заголовок і виберіть посилання.',
                'Розставте пункти перетягуванням або перетягніть на інший пункт, щоб вкласти, і збережіть.',
            ],
            'empty' => 'Тут будуть меню, які ви додасте. Поки немає меню header, тема показує своє.',
            'related' => ['pages'],
        ],
    ],
];
