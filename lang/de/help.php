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
            'summary' => 'Die Menüs der Website, etwa Kopf- und Fußzeile, mit ihren Einträgen als Baum.',
            'about' => 'Das Theme fordert ein Menü über seinen Code an: header für den oberen Rand der Website, footer für den unteren. Ein Menü gilt für eine Sprache oder für alle. Ein Eintrag verlinkt auf eine Adresse oder einen Datensatz eines Moduls und kann die Einträge dieses Moduls unter sich aufklappen.',
            'steps' => [
                'Fügen Sie ein Menü mit dem Code header hinzu und lassen Sie „Sprache“ auf „Alle Sprachen“.',
                'Klicken Sie auf „Eintrag hinzufügen“, schreiben Sie den Titel und wählen Sie den Link.',
                'Ziehen Sie die Einträge in die gewünschte Reihenfolge oder auf einen anderen Eintrag, um sie zu verschachteln, und speichern Sie.',
            ],
            'empty' => 'Hier erscheinen die Menüs, die Sie hinzufügen. Solange es kein header-Menü gibt, zeigt das Theme sein eigenes.',
            'related' => ['pages'],
        ],
    ],
];
