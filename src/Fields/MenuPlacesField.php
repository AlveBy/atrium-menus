<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Menus\Fields;

use Atrium\Admin\Auth\Permissions;
use Atrium\Admin\Contracts\KeepsOwnValue;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\FieldContext;
use Atrium\Menus\Models\Menu;
use Atrium\Menus\Models\MenuItem;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * A record's places in the menus of the site, on the record's own form: which
 * menu, under which item, the title there and the order. A record may stand in
 * several menus, or in one more than once.
 *
 *     ...Soft::when(Menu::class, fn (): array => [MenuPlacesField::make('menu_places')->tab('menus')])
 *
 * The places are the menus' own items that link to the record: nothing is
 * kept twice, and the menu's form shows them too. The field follows the
 * menus' permissions: hidden without "menus.view", read only without
 * "menus.update". An item taken away here leaves the items below it in its
 * place.
 */
final class MenuPlacesField extends Field implements KeepsOwnValue
{
    /** More places than a record can sensibly have. */
    public const MAX_PLACES = 20;

    private const MODULE = 'menus';

    public function getType(): string
    {
        return 'menuPlaces';
    }

    public function shouldShowOnCreate(): bool
    {
        return parent::shouldShowOnCreate() && $this->mayBeSeen();
    }

    public function shouldShowOnEdit(): bool
    {
        return parent::shouldShowOnEdit() && $this->mayBeSeen();
    }

    /**
     * @return array<int,mixed>
     */
    public function getValidationRules(?FieldContext $context = null): array
    {
        return [...$this->baseValidationRules($context), 'array', 'list', 'max:'.self::MAX_PLACES, static function (string $attribute, mixed $value, Closure $fail): void {
            foreach (is_array($value) ? $value : [] as $place) {
                if (! is_array($place) || ! self::isId($place['menu'] ?? null)) {
                    $fail(__('atrium-menus::menus.places.errors.menu'));

                    return;
                }

                $title = $place['title'] ?? null;

                if (! is_string($title) || trim($title) === '' || mb_strlen(trim($title)) > 255) {
                    $fail(__('atrium-menus::menus.places.errors.title'));

                    return;
                }

                foreach (['id', 'parent', 'position'] as $key) {
                    if (($place[$key] ?? null) !== null && ! self::isId($place[$key])) {
                        $fail(__('atrium-menus::menus.places.errors.place'));

                        return;
                    }
                }
            }
        }];
    }

    public function readValue(Model $record): array
    {
        return $this->itemsOf($record)->map(fn (MenuItem $item): array => [
            'id' => $item->id,
            'menu' => $item->menu_id,
            'parent' => $item->parent_id,
            'title' => $item->title,
            'position' => $this->positionOf($item),
        ])->values()->all();
    }

    public function writeValue(Model $record, mixed $value): void
    {
        if (! is_array($value) || app(Permissions::class)->currentMay(self::MODULE, Permissions::UPDATE) !== true) {
            return;
        }

        // How the places are now, before anything moves: a place sent as it
        // is stays untouched.
        $now = array_column($this->readValue($record), null, 'id');
        $items = $this->itemsOf($record)->keyBy('id');
        $menus = Menu::query()->pluck('id')->all();
        $kept = [];
        $changed = [];

        foreach ($value as $place) {
            if (! is_array($place)) {
                continue;
            }

            // The record's item this place stands for; null for a new place,
            // and for an item an earlier place of the list has taken.
            $id = $items->get($place['id'] ?? '')?->id;
            $id = in_array($id, $kept, true) ? null : $id;

            if ($id !== null) {
                $kept[] = $id;
            }

            // A menu that is gone, or belongs to another site: an old version
            // being restored. Whatever the item is now, it stays.
            if (! in_array((int) $place['menu'], $menus, true)) {
                continue;
            }

            $wanted = [
                'menu' => (int) $place['menu'],
                'parent' => isset($place['parent']) ? (int) $place['parent'] : null,
                'title' => trim((string) $place['title']),
                'position' => isset($place['position']) ? (int) $place['position'] : null,
            ];

            if ($id === null || $this->differs($wanted, $now[$id])) {
                $changed[] = [$id, $wanted];
            }
        }

        foreach ($items->except($kept) as $item) {
            $this->remove($item->id);
        }

        foreach ($changed as [$id, $wanted]) {
            $this->put($record, $id, $wanted);
        }
    }

    public function valueSchema(): array
    {
        $id = ['type' => 'integer', 'minimum' => 1];

        return [
            'schema' => ['type' => 'array', 'maxItems' => self::MAX_PLACES, 'items' => [
                'type' => 'object',
                'properties' => [
                    'id' => $id,
                    'menu' => $id,
                    'parent' => ['type' => ['integer', 'null']],
                    'title' => ['type' => 'string', 'maxLength' => 255],
                    'position' => $id,
                ],
                'required' => ['menu', 'title'],
            ]],
            'note' => 'The record\'s places in the site\'s menus: send the whole list. A place left out is removed from its menu, and the items below it move up. "id" is the menu item (leave it out for a new place), "menu" an id of the "menus" module, "parent" an item of that menu (null: the top level), "position" the place among its neighbours, from 1. Changing it needs menus.update.',
        ];
    }

    protected function getFieldProps(): array
    {
        return [
            'menus' => Menu::query()->with('items')->orderBy('name')->orderBy('id')->get()->map(static fn (Menu $menu): array => [
                'id' => $menu->id,
                'name' => $menu->name,
                'language' => $menu->language,
                'items' => $menu->items->map(static fn (MenuItem $item): array => [
                    'id' => $item->id,
                    'parent' => $item->parent_id,
                    'title' => $item->title,
                ])->values()->all(),
            ])->all(),
            'maxDepth' => Menu::MAX_DEPTH,
            'maxPlaces' => self::MAX_PLACES,
            'canEdit' => app(Permissions::class)->currentMay(self::MODULE, Permissions::UPDATE) === true,
        ];
    }

    private function mayBeSeen(): bool
    {
        return app(Permissions::class)->currentMay(self::MODULE, Permissions::VIEW) !== false;
    }

    private static function isId(mixed $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false;
    }

    /**
     * The items of the current site's menus that lead to the record.
     *
     * @return Collection<int,MenuItem>
     */
    private function itemsOf(Model $record): Collection
    {
        if (! $record->exists) {
            return new Collection;
        }

        return MenuItem::query()
            ->whereIn('menu_id', Menu::query()->select('id'))
            ->where('linkable_type', $record::class)
            ->where('linkable_id', $record->getKey())
            ->orderBy('menu_id')
            ->orderBy('id')
            ->get()
            ->toBase();
    }

    /**
     * @param  array{menu:int,parent:int|null,title:string,position:int|null}  $wanted
     * @param  array<string,mixed>  $now
     */
    private function differs(array $wanted, array $now): bool
    {
        return $wanted['menu'] !== $now['menu']
            || $wanted['parent'] !== $now['parent']
            || $wanted['title'] !== $now['title']
            || ($wanted['position'] !== null && $wanted['position'] !== $now['position']);
    }

    /**
     * The items beside this one, itself included, in the menu's order.
     *
     * @return array<int,MenuItem>
     */
    private function row(int $menu, ?int $parent): array
    {
        return MenuItem::query()
            ->where('menu_id', $menu)
            ->where('parent_id', $parent)
            ->orderBy('sort')
            ->orderBy('id')
            ->get()
            ->all();
    }

    private function positionOf(MenuItem $item): int
    {
        $ids = array_map(static fn (MenuItem $beside): int => $beside->id, $this->row($item->menu_id, $item->parent_id));

        return array_flip($ids)[$item->id] + 1;
    }

    /**
     * Takes an item away; the items below it take its place.
     */
    private function remove(int $id): void
    {
        $item = MenuItem::query()->findOrFail($id);
        $row = $this->row($item->menu_id, $item->parent_id);
        $below = $this->row($item->menu_id, $item->id);

        foreach ($below as $child) {
            $child->parent_id = $item->parent_id;
        }

        array_splice($row, $this->positionOf($item) - 1, 1, $below);

        $item->delete();
        $this->renumber($row);
    }

    /**
     * Writes one place: a new item, or an item of the record moved or
     * renamed, with everything below it.
     *
     * @param  array{menu:int,parent:int|null,title:string,position:int|null}  $wanted
     */
    private function put(Model $record, ?int $id, array $wanted): void
    {
        // Read again: an earlier place of this save may have moved it.
        $item = $id === null
            ? new MenuItem(['linkable_type' => $record::class, 'linkable_id' => $record->getKey(), 'active' => true])
            : MenuItem::query()->findOrFail($id);

        $levels = $id === null ? [[]] : $this->levels($id);
        $parent = $this->parentFor($wanted['menu'], $wanted['parent'], $levels);
        $moved = ! $item->exists || $item->menu_id !== $wanted['menu'] || $item->parent_id !== $parent;
        $position = $wanted['position'] ?? ($moved ? null : $this->positionOf($item));

        // What is below an item goes with it to another menu.
        foreach (MenuItem::query()->whereKey(array_merge(...$levels))->get() as $moving) {
            $moving->update(['menu_id' => $wanted['menu']]);
        }

        $item->fill(['menu_id' => $wanted['menu'], 'parent_id' => $parent, 'title' => $wanted['title']]);

        $row = array_filter(
            $this->row($wanted['menu'], $parent),
            static fn (MenuItem $beside): bool => $beside->id !== $id,
        );
        array_splice($row, $position === null ? count($row) : $position - 1, 0, [$item]);

        $this->renumber($row);
    }

    /**
     * The ids of an item and of everything below it, level by level.
     *
     * @return array<int,array<int,int>>
     */
    private function levels(int $id): array
    {
        $levels = [];

        // An item has one parent, so in broken data only the item itself can
        // come round again: left out, it ends the walk.
        for ($next = [$id]; $next !== []; $next = MenuItem::query()->whereIn('parent_id', $next)->whereKeyNot($id)->pluck('id')->all()) {
            $levels[] = $next;
        }

        return $levels;
    }

    /**
     * The parent asked for, or null (the top level) when the item cannot
     * stand there: it is not in that menu, it is the item itself or one below
     * it, or the tree would get deeper than the menu's form allows.
     *
     * @param  array<int,array<int,int>>  $levels  of the item being placed
     */
    private function parentFor(int $menu, ?int $parent, array $levels): ?int
    {
        if ($parent === null || in_array($parent, array_merge(...$levels), true)) {
            return null;
        }

        $depth = count($levels);

        // Up from the parent, no further than a menu goes: broken data may loop.
        for ($above = $parent; $above !== null; $above = $item->parent_id) {
            $item = MenuItem::query()->where('menu_id', $menu)->find($above);

            if ($item === null || ++$depth > Menu::MAX_DEPTH) {
                return null;
            }
        }

        return $parent;
    }

    /**
     * Saves the items of a row in this order. Saved one by one through the
     * model, so that the menus the theme has cached are forgotten.
     *
     * @param  array<int,MenuItem>  $row
     */
    private function renumber(array $row): void
    {
        foreach ($row as $index => $item) {
            $item->sort = ($index + 1) * 10;
            $item->save();
        }
    }
}
