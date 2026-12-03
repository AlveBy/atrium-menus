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
            'summary' => 'ヘッダーやフッターなど、サイトのメニューです。項目はツリーで並びます。',
            'about' => 'テーマはコードでメニューを呼び出します。header はサイトの上部、footer は下部です。メニューは一つの言語用にも、すべての言語用にもできます。項目はアドレスかモジュールのレコードにリンクし、そのモジュールのレコードを下に展開することもできます。',
            'steps' => [
                'コードを header にしてメニューを追加し、「言語」は「すべての言語」のままにします。',
                '「項目を追加」を押し、タイトルを書いてリンクを選びます。',
                '項目をドラッグして並べるか、別の項目の上に置いて入れ子にし、保存します。',
            ],
            'empty' => '追加したメニューがここに表示されます。header メニューができるまでは、テーマ独自のメニューが表示されます。',
            'related' => ['pages'],
        ],
    ],
];
