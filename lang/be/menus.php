<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'module' => 'Меню',
    'create' => 'Дадаць меню',
    'code_taken' => 'Меню з такім кодам для гэтай мовы ўжо ёсць.',
    'fields' => [
        'code_hint' => 'Па ім тэма запытвае меню: header, footer.',
        'language' => 'Мова',
        'all_languages' => 'Усе мовы',
        'items' => 'Пункты',
        'add_item' => 'Дадаць пункт',
        'title' => 'Назва',
        'link' => 'Спасылка',
        'target' => 'Адкрываць',
        'same_window' => 'У тым жа акне',
        'new_window' => 'У новым акне',
        'icon' => 'Іконка',
        'icon_hint' => 'CSS-класы іконкі, напрыклад «icon icon-phone».',
        'source' => 'Разгарнуць ніжэй',
        'source_hint' => 'Запісы модуля выводзяцца пад пунктам і абнаўляюцца самі.',
        'source_none' => 'Нічога',
        'source_depth' => 'Колькі ўзроўняў разгортваць',
    ],
    'actions' => [
        'add_to_header' => 'Дадаць у верхняе меню',
        'no_header' => 'На сайце няма верхняга меню для ўсіх моў. Стварыце меню з кодам «header».',
        'already' => '«:title» ужо ёсць у верхнім меню.',
        'added' => '«:title» дададзена ў канец верхняга меню.',
    ],
    'builder' => [
        'label' => 'Меню',
    ],
    'places' => [
        'errors' => [
            'menu' => 'Выберыце меню.',
            'title' => 'Упішыце назву — не даўжэй за 255 знакаў.',
            'place' => 'Месца ў меню паказана няправільна.',
        ],
    ],
];
