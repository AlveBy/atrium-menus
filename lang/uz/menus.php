<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'module' => 'Menyular',
    'create' => 'Menyu qo‘shish',
    'code_taken' => 'Bu til uchun shu kodli menyu allaqachon bor.',
    'fields' => [
        'code_hint' => 'Mavzu menyuni shu kod bilan so‘raydi: header, footer.',
        'language' => 'Til',
        'all_languages' => 'Barcha tillar',
        'items' => 'Bandlar',
        'add_item' => 'Band qo‘shish',
        'title' => 'Sarlavha',
        'link' => 'Havola',
        'target' => 'Qayerda ochiladi',
        'same_window' => 'Shu oynada',
        'new_window' => 'Yangi oynada',
        'icon' => 'Belgi',
        'icon_hint' => 'Belgining CSS klasslari, masalan “icon icon-phone”.',
        'source' => 'Pastda ochish',
        'source_hint' => 'Modul yozuvlari band ostida chiqadi va o‘zi yangilanadi.',
        'source_none' => 'Hech narsa',
        'source_depth' => 'Ochiladigan darajalar soni',
    ],
    'actions' => [
        'add_to_header' => 'Yuqori menyuga qo\'shish',
        'no_header' => 'Saytda barcha tillar uchun yuqori menyu yo\'q. «header» kodli menyu yarating.',
        'already' => '«:title» allaqachon yuqori menyuda bor.',
        'added' => '«:title» yuqori menyu oxiriga qo\'shildi.',
    ],
    'builder' => [
        'label' => 'Menyu',
    ],
    'places' => [
        'errors' => [
            'menu' => 'Menyuni tanlang.',
            'title' => '255 belgidan oshmaydigan nom yozing.',
            'place' => 'Menyudagi o‘rin noto‘g‘ri ko‘rsatilgan.',
        ],
    ],
];
