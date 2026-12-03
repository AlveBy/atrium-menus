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
            'summary' => '网站的菜单，例如页头和页脚菜单，其菜单项以树形排列。',
            'about' => '主题通过代码调用菜单：header 用于网站顶部，footer 用于底部。菜单可以只用于一种语言，也可以用于所有语言。菜单项可以链接到某个地址或某个模块的记录，还可以在其下展开该模块的记录。',
            'steps' => [
                '添加代码为 header 的菜单，“语言”保持为“所有语言”。',
                '点击“添加菜单项”，填写标题并选择链接。',
                '拖动菜单项排好顺序，或拖到另一个菜单项上使其嵌套，然后保存。',
            ],
            'empty' => '您添加的菜单会显示在这里。在有 header 菜单之前，主题会显示它自带的菜单。',
            'related' => ['pages'],
        ],
    ],
];
