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
            'summary' => 'Sitenin üst ve alt bilgi gibi menüleri, öğeleri bir ağaç içinde.',
            'about' => 'Tema bir menüyü koduyla çağırır: sitenin üstü için header, altı için footer. Bir menü tek bir dil ya da tüm diller içindir. Bir öğe bir adrese veya bir modülün kaydına bağlanır ve o modülün kayıtlarını kendi altında açabilir.',
            'steps' => [
                'Kodu header olan bir menü ekleyin ve “Dil” seçeneğini “Tüm diller” olarak bırakın.',
                '“Öğe ekle” düğmesine basın, başlığı yazın ve bağlantıyı seçin.',
                'Öğeleri sürükleyerek sıralayın ya da iç içe koymak için başka bir öğenin üzerine bırakın ve kaydedin.',
            ],
            'empty' => 'Eklediğiniz menüler burada görünür. Bir header menüsü olana kadar tema kendi menüsünü gösterir.',
            'related' => ['pages'],
        ],
    ],
];
