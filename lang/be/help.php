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
            'summary' => 'Меню сайта, напрыклад верхняе і ніжняе, з пунктамі ў выглядзе дрэва.',
            'about' => 'Тэма запытвае меню па кодзе: header — для верху сайта, footer — для нізу. Меню робіцца для адной мовы або для ўсіх. Пункт вядзе на адрас або на запіс модуля і можа сам разгортваць пад сабой запісы гэтага модуля.',
            'steps' => [
                'Дадайце меню з кодам header і пакіньце ў полі «Мова» значэнне «Усе мовы».',
                'Націсніце «Дадаць пункт», напішыце загаловак і выберыце спасылку.',
                'Расстаўце пункты перацягваннем або перацягніце на іншы пункт, каб уключыць у яго, і захавайце.',
            ],
            'empty' => 'Тут будуць меню, якія вы дадасце. Пакуль няма меню header, тэма паказвае сваё.',
            'related' => ['pages'],
        ],
    ],
];
