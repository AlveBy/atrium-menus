<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'module' => 'Мәзірлер',
    'create' => 'Мәзір қосу',
    'code_taken' => 'Бұл тілге осы кодпен мәзір бұрыннан бар.',
    'fields' => [
        'code_hint' => 'Тақырып мәзірді осы код арқылы сұрайды: header, footer.',
        'language' => 'Тіл',
        'all_languages' => 'Барлық тілдер',
        'items' => 'Тармақтар',
        'add_item' => 'Тармақ қосу',
        'title' => 'Атауы',
        'link' => 'Сілтеме',
        'target' => 'Ашылатын жері',
        'same_window' => 'Сол терезеде',
        'new_window' => 'Жаңа терезеде',
        'icon' => 'Белгіше',
        'icon_hint' => 'Белгішенің CSS кластары, мысалы «icon icon-phone».',
        'source' => 'Төменде ашу',
        'source_hint' => 'Модуль жазбалары тармақтың астында шығады және өздігінен жаңарады.',
        'source_none' => 'Ештеңе',
        'source_depth' => 'Ашылатын деңгейлер саны',
    ],
    'actions' => [
        'add_to_header' => 'Жоғарғы мәзірге қосу',
        'no_header' => 'Сайтта барлық тілдерге арналған жоғарғы мәзір жоқ. «header» коды бар мәзір жасаңыз.',
        'already' => '«:title» жоғарғы мәзірде бар.',
        'added' => '«:title» жоғарғы мәзірдің соңына қосылды.',
    ],
    'builder' => [
        'label' => 'Мәзір',
    ],
    'places' => [
        'errors' => [
            'menu' => 'Мәзірді таңдаңыз.',
            'title' => '255 таңбадан аспайтын атау жазыңыз.',
            'place' => 'Мәзірдегі орын қате көрсетілген.',
        ],
    ],
];
