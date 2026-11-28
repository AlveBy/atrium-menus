<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'module' => 'Меню',
    'create' => 'Додати меню',
    'code_taken' => 'Меню з таким кодом для цієї мови вже є.',
    'fields' => [
        'code_hint' => 'За ним тема запитує меню: header, footer.',
        'language' => 'Мова',
        'all_languages' => 'Усі мови',
        'items' => 'Пункти',
        'add_item' => 'Додати пункт',
        'title' => 'Назва',
        'link' => 'Посилання',
        'target' => 'Відкривати',
        'same_window' => 'У тому ж вікні',
        'new_window' => 'У новому вікні',
        'icon' => 'Іконка',
        'icon_hint' => 'CSS-класи іконки, наприклад «icon icon-phone».',
        'source' => 'Розгорнути нижче',
        'source_hint' => 'Записи модуля виводяться під пунктом і оновлюються самі.',
        'source_none' => 'Нічого',
        'source_depth' => 'Скільки рівнів розгортати',
    ],
    'actions' => [
        'add_to_header' => 'Додати у верхнє меню',
        'no_header' => 'На сайті немає верхнього меню для всіх мов. Створіть меню з кодом «header».',
        'already' => '«:title» уже є у верхньому меню.',
        'added' => '«:title» додано в кінець верхнього меню.',
    ],
    'builder' => [
        'label' => 'Меню',
    ],
    'places' => [
        'errors' => [
            'menu' => 'Виберіть меню.',
            'title' => 'Впишіть назву — не довшу за 255 символів.',
            'place' => 'Місце в меню вказано неправильно.',
        ],
    ],
];
