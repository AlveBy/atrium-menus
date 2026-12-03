<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the menus' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/ru/docs/menus',

    'pages' => [
        'menus' => [
            'summary' => 'Меню сайта, например верхнее и нижнее, с пунктами в виде дерева.',
            'about' => 'Тема находит меню по символьному коду: header — для шапки сайта, footer — для подвала. Меню делается для одного языка или для всех. Пункт ведёт на адрес или на запись модуля и может сам разворачивать под собой записи этого модуля.',
            'steps' => [
                'Добавьте меню с кодом header и оставьте в поле «Язык» значение «Все языки».',
                'Нажмите «Добавить пункт», впишите название и выберите ссылку.',
                'Расставьте пункты перетаскиванием, вложите один в другой, если нужно, и сохраните.',
            ],
            'empty' => 'Здесь будут меню сайта. Пока нет меню header, тема показывает своё.',
            'related' => ['pages'],
        ],
    ],
];
