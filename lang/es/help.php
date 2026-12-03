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
            'summary' => 'Los menús del sitio, como el de la cabecera y el del pie, con sus elementos en árbol.',
            'about' => 'El tema pide un menú por su código: header para la parte superior del sitio, footer para la inferior. Un menú sirve para un idioma o para todos. Un elemento enlaza con una dirección o con un registro de un módulo, y puede desplegar debajo de sí los registros de ese módulo.',
            'steps' => [
                'Añada un menú con el código header y deje «Idioma» en «Todos los idiomas».',
                'Pulse «Añadir elemento», escriba el título y elija el enlace.',
                'Arrastre los elementos para ordenarlos, o sobre otro elemento para anidarlos, y guarde.',
            ],
            'empty' => 'Aquí aparecen los menús que añada. Mientras no haya un menú header, el tema muestra el suyo.',
            'related' => ['pages'],
        ],
    ],
];
