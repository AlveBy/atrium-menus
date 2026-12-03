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
            'summary' => 'Os menus do site, como o do cabeçalho e o do rodapé, com seus itens em árvore.',
            'about' => 'O tema pede um menu pelo código: header para o topo do site, footer para o rodapé. Um menu vale para um idioma ou para todos. Um item aponta para um endereço ou para um registro de um módulo, e pode mostrar abaixo de si os registros desse módulo.',
            'steps' => [
                'Adicione um menu com o código header e deixe “Idioma” em “Todos os idiomas”.',
                'Clique em “Adicionar item”, escreva o título e escolha o link.',
                'Arraste os itens para colocá-los em ordem, ou sobre outro item para aninhá-los, e salve.',
            ],
            'empty' => 'Os menus que você adicionar aparecem aqui. Enquanto não houver um menu header, o tema mostra o seu próprio.',
            'related' => ['pages'],
        ],
    ],
];
