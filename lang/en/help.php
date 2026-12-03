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
    'guide' => 'https://atrium.alve-soft.com/docs/menus',

    'pages' => [
        'menus' => [
            'summary' => 'The site\'s menus, such as the header and the footer, with their items in a tree.',
            'about' => 'The theme asks for a menu by its code: header for the top of the site, footer for the bottom. A menu is for one language or for all of them. An item links to an address or to a record of a module, and can unfold that module\'s records below itself.',
            'steps' => [
                'Add a menu with the code header and leave Language at All languages.',
                'Press Add item, write the title and choose the link.',
                'Drag the items into order, or onto another item to nest them, and save.',
            ],
            'empty' => 'Menus you add appear here. Until there is a header menu, the theme shows its own.',
            'related' => ['pages'],
        ],
    ],
];
