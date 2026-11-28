<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Menus\Tests\Fixtures;

use Atrium\Admin\Columns\TextColumn;
use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Traits\InteractsWithAdmin;
use Atrium\Menus\Fields\MenuPlacesField;
use Illuminate\Database\Eloquent\Model;

/**
 * A record that takes its place in the menus from its own form. It shares the
 * table of the articles.
 */
final class Landing extends Model implements Administrable
{
    use InteractsWithAdmin;

    protected $table = 'menu_test_articles';

    protected $fillable = ['name', 'code'];

    public static function getAdminLabel(): string
    {
        return 'Landings';
    }

    public static function getAdministrationFields(): array
    {
        return [
            TextField::make('name')->label('Name')->required(),
            TextField::make('code')->label('Code')->required(),
            MenuPlacesField::make('menu_places')->label('Menus'),
        ];
    }

    public static function getAdministrationListColumns(): array
    {
        return [TextColumn::make('name')->label('Name')];
    }
}
