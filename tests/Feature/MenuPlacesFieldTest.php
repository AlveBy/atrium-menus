<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Menus\Tests\Feature;

use Atrium\Admin\History\Revisions;
use Atrium\Admin\Models\AdminRole;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Support\Sites;
use Atrium\Menus\Fields\MenuPlacesField;
use Atrium\Menus\Models\Menu;
use Atrium\Menus\Models\MenuItem;
use Atrium\Menus\Tests\Fixtures\Article;
use Atrium\Menus\Tests\Fixtures\Landing;
use Atrium\Menus\Tests\TestCase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Inertia\Testing\AssertableInertia;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionClass;

/**
 * A record's places in the menus, edited on the record's own form: added,
 * renamed, moved and removed there, as far as the menus' permissions allow.
 */
final class MenuPlacesFieldTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.resources', [Landing::class, Article::class]);
        $app['config']->set('atrium.public_urls', [Landing::class => ['prefix' => 'landings'], Article::class => ['prefix' => 'articles']]);
    }

    protected function defineDatabaseMigrations(): void
    {
        parent::defineDatabaseMigrations();

        $this->loadMigrationsFrom(dirname((string) (new ReflectionClass(Sanctum::class))->getFileName(), 2).'/database/migrations');
    }

    private function field(): MenuPlacesField
    {
        return MenuPlacesField::make('menu_places');
    }

    private function landing(string $name = 'Sale'): Landing
    {
        return Landing::query()->create(['name' => $name, 'code' => strtolower($name)]);
    }

    /**
     * @param  array<int,string>  $permissions
     */
    private function editor(array $permissions): AdminUser
    {
        $user = AdminUser::query()->create(['name' => 'Editor', 'email' => 'editor@example.com', 'password' => 'secret-password', 'is_active' => true]);
        $user->roles()->attach(AdminRole::query()->create(['name' => 'Editors', 'permissions' => $permissions]));

        return $user->fresh();
    }

    /**
     * An item of the menu; one that leads to $record, else a plain one.
     */
    private function entry(Menu $menu, string $title, int $sort, ?MenuItem $parent = null, ?Landing $record = null): MenuItem
    {
        return MenuItem::query()->create([
            'menu_id' => $menu->id, 'parent_id' => $parent?->id, 'title' => $title, 'sort' => $sort, 'active' => true,
            'url' => $record === null ? '/'.strtolower($title) : null,
            'linkable_type' => $record === null ? null : Landing::class,
            'linkable_id' => $record?->id,
        ]);
    }

    /**
     * The menu as a nested list of titles, in its order.
     *
     * @return array<int|string,mixed>
     */
    private function tree(Menu $menu, ?int $parent = null): array
    {
        $tree = [];

        foreach (MenuItem::query()->where('menu_id', $menu->id)->where('parent_id', $parent)->orderBy('sort')->orderBy('id')->get() as $item) {
            $tree[$item->title] = $this->tree($menu, $item->id);
        }

        return $tree;
    }

    /**
     * @return array<int,int>
     */
    private function sorts(Menu $menu, ?int $parent = null): array
    {
        return MenuItem::query()->where('menu_id', $menu->id)->where('parent_id', $parent)->orderBy('sort')->pluck('sort')->all();
    }

    /**
     * @return array<string,mixed>
     */
    private static function place(Menu $menu, string $title, ?MenuItem $item = null, ?int $parent = null, ?int $position = null): array
    {
        return ['id' => $item?->id, 'menu' => $menu->id, 'parent' => $parent, 'title' => $title, 'position' => $position];
    }

    /**
     * @param  array<int,mixed>  $places
     */
    private function write(Landing $record, array $places): void
    {
        $this->field()->writeValue($record, $places);
    }

    public function test_the_value_lists_the_items_that_lead_to_the_record_in_a_stable_order(): void
    {
        $header = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $footer = Menu::query()->create(['code' => 'footer', 'name' => 'Footer', 'active' => true]);
        $sale = $this->landing();
        $other = $this->landing('Other');

        $home = $this->entry($header, 'Home', 10);
        $low = $this->entry($footer, 'Deals', 10, null, $sale);
        $second = $this->entry($header, 'Second', 30, null, $sale);
        $this->entry($header, 'Theirs', 5, null, $other);
        $nested = $this->entry($header, 'Nested', 20, $home, $sale);
        $this->entry($header, 'Before nested', 10, $home);
        MenuItem::query()->create(['menu_id' => $header->id, 'title' => 'Same id, another type', 'linkable_type' => Article::class, 'linkable_id' => $sale->id, 'sort' => 40]);

        $this->assertSame([
            ['id' => $second->id, 'menu' => $header->id, 'parent' => null, 'title' => 'Second', 'position' => 3],
            ['id' => $nested->id, 'menu' => $header->id, 'parent' => $home->id, 'title' => 'Nested', 'position' => 2],
            ['id' => $low->id, 'menu' => $footer->id, 'parent' => null, 'title' => 'Deals', 'position' => 1],
        ], $this->field()->readValue($sale));
    }

    public function test_a_record_not_saved_yet_has_no_places(): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        MenuItem::query()->create(['menu_id' => $menu->id, 'title' => 'Orphan', 'linkable_type' => Landing::class, 'linkable_id' => null]);

        $this->assertSame([], $this->field()->readValue(new Landing));
    }

    public function test_a_new_record_takes_its_places_with_its_first_save(): void
    {
        $menu = $this->menu('header', [$this->item('Home', '/'), $this->item('Contacts', '/contacts')]);
        $this->assertSame(['Home' => [], 'Contacts' => []], $this->titles($this->resolve('header')['items']));

        $this->actingAs($this->admin(), 'admin')->post('/admin/landings', [
            'name' => 'Sale', 'code' => 'sale',
            'menu_places' => [['menu' => (string) $menu->id, 'title' => '  Big sale  ', 'position' => '2']],
        ])->assertSessionHasNoErrors();

        $record = Landing::query()->sole();
        $item = MenuItem::query()->where('title', 'Big sale')->sole();
        $this->assertSame([Landing::class, $record->id, true, null], [$item->linkable_type, $item->linkable_id, $item->active, $item->parent_id]);
        $this->assertSame(['Home' => [], 'Big sale' => [], 'Contacts' => []], $this->tree($menu));
        $this->assertSame([10, 20, 30], $this->sorts($menu));
        // The theme's cached menu is forgotten with the save.
        $this->assertSame(['Home' => [], 'Big sale' => [], 'Contacts' => []], $this->titles($this->resolve('header')['items']));
    }

    /**
     * @return array<string,array{0:int|null,1:array<int,string>}>
     */
    public static function positions(): array
    {
        return [
            'none: at the end' => [null, ['One', 'Two', 'New']],
            'first' => [1, ['New', 'One', 'Two']],
            'between' => [2, ['One', 'New', 'Two']],
            'beyond the end' => [9, ['One', 'Two', 'New']],
        ];
    }

    /**
     * @param  array<int,string>  $order
     */
    #[DataProvider('positions')]
    public function test_a_new_place_stands_where_it_is_asked_to(?int $position, array $order): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $this->entry($menu, 'One', 5);
        $this->entry($menu, 'Two', 7);
        $this->actingAs($this->admin(), 'admin');

        $this->write($this->landing(), [self::place($menu, 'New', position: $position)]);

        $this->assertSame($order, array_keys($this->tree($menu)));
        $this->assertSame([10, 20, 30], $this->sorts($menu));
    }

    public function test_a_place_sent_as_it_is_stays_untouched(): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();
        $this->entry($menu, 'One', 5);
        $item = $this->entry($menu, 'Sale', 7, null, $sale);
        $this->actingAs($this->admin(), 'admin');

        Carbon::setTestNow(now()->addDay());
        $this->write($sale, $this->field()->readValue($sale));
        // Nor does a place sent without its position move.
        $this->write($sale, [self::place($menu, 'Sale', $item)]);
        Carbon::setTestNow();

        $this->assertSame([5, 7], $this->sorts($menu));
        $this->assertEquals($item->updated_at->startOfSecond(), $item->refresh()->updated_at);
    }

    public function test_a_new_title_leaves_the_item_where_it_is(): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();
        $this->entry($menu, 'One', 10);
        $item = $this->entry($menu, 'Sale', 20, null, $sale);
        $this->entry($menu, 'Three', 30);
        $this->actingAs($this->admin(), 'admin');

        $this->write($sale, [self::place($menu, 'Offers', $item)]);

        $this->assertSame(['One', 'Offers', 'Three'], array_keys($this->tree($menu)));
        $this->assertSame($item->id, MenuItem::query()->where('title', 'Offers')->sole()->id);
    }

    public function test_a_new_position_alone_moves_the_item_among_its_neighbours(): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();
        $this->entry($menu, 'One', 10);
        $item = $this->entry($menu, 'Sale', 20, null, $sale);
        $this->entry($menu, 'Three', 30);
        $this->actingAs($this->admin(), 'admin');

        $this->write($sale, [self::place($menu, 'Sale', $item, position: 3)]);

        $this->assertSame(['One', 'Three', 'Sale'], array_keys($this->tree($menu)));
        $this->assertSame([10, 20, 30], $this->sorts($menu));
    }

    public function test_a_new_parent_takes_the_item_and_what_is_below_it_to_the_end_there(): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();
        $shop = $this->entry($menu, 'Shop', 20);
        $this->entry($menu, 'Phones', 10, $shop);
        $item = $this->entry($menu, 'Sale', 10, null, $sale);
        $this->entry($menu, 'Today', 10, $item);
        $this->actingAs($this->admin(), 'admin');

        // The position of before means nothing under another parent.
        $this->write($sale, [self::place($menu, 'Sale', $item, $shop->id)]);

        $this->assertSame(['Shop' => ['Phones' => [], 'Sale' => ['Today' => []]]], $this->tree($menu));
        $this->assertSame([10, 20], $this->sorts($menu, $shop->id));
    }

    public function test_an_item_moved_to_another_menu_takes_everything_below_it(): void
    {
        $header = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $footer = Menu::query()->create(['code' => 'footer', 'name' => 'Footer', 'active' => true]);
        $sale = $this->landing();
        $this->entry($header, 'Home', 10);
        $this->entry($footer, 'About', 10);
        $item = $this->entry($header, 'Sale', 20, null, $sale);
        $today = $this->entry($header, 'Today', 10, $item);
        $this->entry($header, 'Hour', 10, $today);
        $this->actingAs($this->admin(), 'admin');

        $this->write($sale, [self::place($footer, 'Sale', $item)]);

        $this->assertSame(['Home' => []], $this->tree($header));
        $this->assertSame(['About' => [], 'Sale' => ['Today' => ['Hour' => []]]], $this->tree($footer));
        $this->assertSame(0, MenuItem::query()->where('menu_id', $header->id)->where('title', '!=', 'Home')->count());
    }

    /**
     * @return array<string,array{0:string,1:string|null}>
     */
    public static function parents(): array
    {
        return [
            'an item of the menu' => ['Shop', 'Shop'],
            'at the deepest level a menu has room for' => ['Third', 'Third'],
            'one level deeper than that' => ['Fourth', null],
            'an item of another menu' => ['Elsewhere', null],
            'an item that is gone' => ['Gone', null],
        ];
    }

    #[DataProvider('parents')]
    public function test_a_new_place_hangs_under_a_parent_that_can_hold_it_else_at_the_top(string $asked, ?string $expected): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $other = Menu::query()->create(['code' => 'footer', 'name' => 'Footer', 'active' => true]);
        $shop = $this->entry($menu, 'Shop', 10);
        $second = $this->entry($menu, 'Second', 10, $shop);
        $third = $this->entry($menu, 'Third', 10, $second);
        $fourth = $this->entry($menu, 'Fourth', 10, $third);
        $items = ['Shop' => $shop->id, 'Third' => $third->id, 'Fourth' => $fourth->id, 'Elsewhere' => $this->entry($other, 'Elsewhere', 10)->id, 'Gone' => 999];
        $this->actingAs($this->admin(), 'admin');

        $this->write($this->landing(), [self::place($menu, 'New', parent: $items[$asked])]);

        $this->assertSame(
            $expected === null ? null : $items[$expected],
            MenuItem::query()->where('title', 'New')->sole()->parent_id,
        );
    }

    /**
     * @return array<string,array{0:string,1:bool}>
     */
    public static function deepMoves(): array
    {
        return [
            // Sale has two levels below it, a menu has four.
            'under a top item there is room' => ['Top', true],
            'one level down there is none' => ['Second', false],
            'under itself' => ['Sale', false],
            'under an item below it' => ['Hour', false],
        ];
    }

    #[DataProvider('deepMoves')]
    public function test_an_item_moves_with_its_levels_only_where_they_fit(string $asked, bool $moves): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();
        $top = $this->entry($menu, 'Top', 10);
        $second = $this->entry($menu, 'Second', 10, $top);
        $item = $this->entry($menu, 'Sale', 20, null, $sale);
        $today = $this->entry($menu, 'Today', 10, $item);
        $hour = $this->entry($menu, 'Hour', 10, $today);
        $items = ['Top' => $top->id, 'Second' => $second->id, 'Sale' => $item->id, 'Hour' => $hour->id];
        $this->actingAs($this->admin(), 'admin');

        $this->write($sale, [self::place($menu, 'Sale', $item, $items[$asked])]);

        $this->assertSame($moves ? $items[$asked] : null, $item->refresh()->parent_id);
        $this->assertSame($item->id, $today->refresh()->parent_id);
    }

    public function test_a_loop_in_the_items_does_not_hold_up_a_save(): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();
        $first = $this->entry($menu, 'First', 10);
        $second = $this->entry($menu, 'Second', 10, $first);
        $first->update(['parent_id' => $second->id]);
        $item = $this->entry($menu, 'Sale', 10, null, $sale);
        $below = $this->entry($menu, 'Below', 10, $item);
        $item->update(['parent_id' => $below->id]);
        $this->actingAs($this->admin(), 'admin');

        $this->write($sale, [self::place($menu, 'Sale', $item, $first->id)]);

        // Neither loop leads anywhere: the item comes out to the top.
        $this->assertNull($item->refresh()->parent_id);
        $this->assertSame($item->id, $below->refresh()->parent_id);
    }

    public function test_everything_below_an_item_goes_with_it_however_deep(): void
    {
        $header = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $footer = Menu::query()->create(['code' => 'footer', 'name' => 'Footer', 'active' => true]);
        $sale = $this->landing();
        $item = $above = $this->entry($header, 'Sale', 10, null, $sale);

        foreach (range(2, 52) as $level) {
            $above = $this->entry($header, 'Level '.$level, 10, $above);
        }

        $this->actingAs($this->admin(), 'admin');
        $this->write($sale, [self::place($footer, 'Sale', $item)]);

        $this->assertSame(52, MenuItem::query()->where('menu_id', $footer->id)->count());
    }

    public function test_an_item_in_a_loop_counts_each_of_its_levels_once(): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();
        $shop = $this->entry($menu, 'Shop', 10);
        $phones = $this->entry($menu, 'Phones', 10, $shop);
        $item = $this->entry($menu, 'Sale', 20, null, $sale);
        $below = $this->entry($menu, 'Below', 10, $item);
        $item->update(['parent_id' => $below->id]);
        $this->actingAs($this->admin(), 'admin');

        // Two levels of its own fit under the second level of the four.
        $this->write($sale, [self::place($menu, 'Sale', $item, $phones->id)]);

        $this->assertSame($phones->id, $item->refresh()->parent_id);
        $this->assertSame($item->id, $below->refresh()->parent_id);
    }

    public function test_an_item_moved_to_another_menu_without_a_position_goes_to_the_end(): void
    {
        $header = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $footer = Menu::query()->create(['code' => 'footer', 'name' => 'Footer', 'active' => true]);
        $sale = $this->landing();
        $item = $this->entry($header, 'Sale', 10, null, $sale);
        $this->entry($footer, 'About', 10);
        $this->entry($footer, 'Contacts', 20);
        $this->actingAs($this->admin(), 'admin');

        $this->write($sale, [self::place($footer, 'Sale', $item)]);

        $this->assertSame(['About', 'Contacts', 'Sale'], array_keys($this->tree($footer)));
    }

    public function test_a_place_sent_back_as_text_stays_untouched(): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();
        $shop = $this->entry($menu, 'Shop', 10);
        $this->entry($menu, 'Phones', 3, $shop);
        $item = $this->entry($menu, 'Sale', 7, $shop, $sale);
        $this->actingAs($this->admin(), 'admin');

        // As a browser form with a file sends it: every number a string.
        $this->write($sale, [['id' => (string) $item->id, 'menu' => (string) $menu->id, 'parent' => (string) $shop->id, 'title' => ' Sale ', 'position' => '2']]);

        $this->assertSame([3, 7], $this->sorts($menu, $shop->id));
        $this->assertSame([$item->id, 'Sale'], [MenuItem::query()->where('linkable_id', $sale->id)->sole()->id, $item->refresh()->title]);
    }

    public function test_a_title_is_kept_without_the_spaces_around_it(): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();
        $this->actingAs($this->admin(), 'admin');

        $this->write($sale, [self::place($menu, "  Summer sale \t")]);

        $this->assertSame('Summer sale', MenuItem::query()->sole()->title);
    }

    public function test_the_rules_of_the_field_come_before_its_own(): void
    {
        $rules = $this->field()->required()->rules(['filled'])->getValidationRules();

        $this->assertSame(['required', 'filled', 'array', 'list', 'max:20'], array_slice($rules, 0, 5));
    }

    /**
     * Past the web's own trimming of what a form sends.
     *
     * @return array<string,array{0:string,1:bool}>
     */
    public static function measuredTitles(): array
    {
        return [
            'only spaces' => ["  \t ", false],
            'the longest, with spaces around it' => [' '.str_repeat('я', 255).' ', true],
            'one letter too many' => [str_repeat('я', 256), false],
        ];
    }

    #[DataProvider('measuredTitles')]
    public function test_a_title_is_measured_without_the_spaces_around_it(string $title, bool $taken): void
    {
        $validator = Validator::make(['menu_places' => [['menu' => 1, 'title' => $title]]], ['menu_places' => $this->field()->getValidationRules()]);

        $this->assertSame($taken ? [] : [__('atrium-menus::menus.places.errors.title')], $validator->errors()->all());
    }

    public function test_a_place_left_out_is_removed_and_the_items_below_it_take_its_place(): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();
        $shop = $this->entry($menu, 'Shop', 10);
        $this->entry($menu, 'A', 10, $shop);
        $item = $this->entry($menu, 'Sale', 20, $shop, $sale);
        $this->entry($menu, 'C', 30, $shop);
        $second = $this->entry($menu, 'B2', 20, $item);
        $this->entry($menu, 'B1', 10, $item);
        $this->entry($menu, 'Deeper', 10, $second);
        $this->actingAs($this->admin(), 'admin');

        $this->write($sale, []);

        $this->assertSame(['Shop' => ['A' => [], 'B1' => [], 'B2' => ['Deeper' => []], 'C' => []]], $this->tree($menu));
        $this->assertSame([10, 20, 30, 40], $this->sorts($menu, $shop->id));
        $this->assertSame([], $this->field()->readValue($sale));
    }

    public function test_two_places_of_one_save_see_what_the_first_has_done(): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $footer = Menu::query()->create(['code' => 'footer', 'name' => 'Footer', 'active' => true]);
        $sale = $this->landing();
        $outer = $this->entry($menu, 'Outer', 10, null, $sale);
        $inner = $this->entry($menu, 'Inner', 10, $outer, $sale);
        $this->actingAs($this->admin(), 'admin');

        // The outer one moves to the footer with the inner one below it, which
        // then asks for the top of the header again.
        $this->write($sale, [self::place($footer, 'Outer', $outer), self::place($menu, 'Inner again', $inner)]);

        $this->assertSame(['Outer' => []], $this->tree($footer));
        $this->assertSame(['Inner again' => []], $this->tree($menu));
    }

    public function test_the_same_item_sent_twice_is_one_item_and_a_new_one(): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();
        $item = $this->entry($menu, 'Sale', 10, null, $sale);
        $this->actingAs($this->admin(), 'admin');

        $this->write($sale, [self::place($menu, 'Sale', $item), self::place($menu, 'Sale too', $item)]);

        $this->assertSame(['Sale', 'Sale too'], array_keys($this->tree($menu)));
        $this->assertSame(2, count($this->field()->readValue($sale)));
    }

    public function test_the_id_of_another_records_item_makes_a_new_one_and_leaves_that_item(): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $other = $this->landing('Other');
        $theirs = $this->entry($menu, 'Theirs', 10, null, $other);
        $sale = $this->landing();
        $this->actingAs($this->admin(), 'admin');

        $this->write($sale, [self::place($menu, 'Mine', $theirs)]);

        $this->assertSame(['Theirs', 'Mine'], array_keys($this->tree($menu)));
        $this->assertSame([$other->id, 'Theirs'], [$theirs->refresh()->linkable_id, $theirs->title]);
        $this->assertCount(1, $this->field()->readValue($sale));
    }

    public function test_a_place_in_a_menu_that_cannot_be_reached_is_passed_over_and_its_item_kept(): void
    {
        $sites = app(Sites::class);
        $second = Site::query()->create(['code' => 'de', 'name' => 'Deutschland', 'domains' => ['example.de'], 'languages' => ['de']]);
        $sites->flush();
        $theirs = Menu::query()->create(['site_id' => $second->id, 'code' => 'header', 'name' => 'Theirs', 'active' => true]);
        $menu = Menu::query()->create(['site_id' => $sites->default()->id, 'code' => 'header', 'name' => 'Ours', 'active' => true]);
        $sale = $this->landing();
        $item = $this->entry($menu, 'Sale', 10, null, $sale);
        $abroad = $this->entry($theirs, 'Abroad', 10, null, $sale);
        $this->actingAs($this->admin(), 'admin');
        $sites->setCurrent($sites->default());

        $this->assertSame(['Sale'], array_column($this->field()->readValue($sale), 'title'));

        $this->write($sale, [
            self::place($theirs, 'Moved abroad', $item),
            ['menu' => 999, 'title' => 'Nowhere'],
            'not a place',
            self::place($menu, 'Added'),
        ]);

        $this->assertSame(['Sale' => [], 'Added' => []], $this->tree($menu));
        $this->assertSame(['Abroad'], MenuItem::query()->where('menu_id', $theirs->id)->pluck('title')->all());
        $this->assertSame($abroad->id, MenuItem::query()->where('title', 'Abroad')->sole()->id);
    }

    /**
     * @return array<string,array{0:array<int,string>|null,1:mixed}>
     */
    public static function ignoredWrites(): array
    {
        return [
            'nobody signed in' => [null, []],
            'no right to change menus' => [['menus.view', 'menus.create', 'menus.delete'], []],
            'something that is no list' => [['menus.view', 'menus.update'], 'nothing'],
        ];
    }

    /**
     * @param  array<int,string>|null  $permissions
     */
    #[DataProvider('ignoredWrites')]
    public function test_a_write_that_is_not_allowed_or_not_a_list_changes_nothing(?array $permissions, mixed $value): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();
        $this->entry($menu, 'Sale', 10, null, $sale);

        if ($permissions !== null) {
            $this->actingAs($this->editor($permissions), 'admin');
        }

        $this->field()->writeValue($sale, $value);

        $this->assertSame(['Sale' => []], $this->tree($menu));
    }

    /**
     * @return array<string,array{0:array<int,string>,1:bool,2:bool}>
     */
    public static function viewers(): array
    {
        return [
            'nothing about menus' => [[], false, false],
            'may change but not see' => [['menus.update'], false, false],
            'may see' => [['menus.view'], true, false],
            'may see and change' => [['menus.view', 'menus.update'], true, true],
        ];
    }

    /**
     * @param  array<int,string>  $menus
     */
    #[DataProvider('viewers')]
    public function test_the_forms_show_the_places_as_far_as_the_menus_allow(array $menus, bool $shown, bool $changes): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();
        $item = $this->entry($menu, 'Sale', 10, null, $sale);
        $this->actingAs($this->editor(['landings.view', 'landings.create', 'landings.update', ...$menus]), 'admin');

        foreach (['/admin/landings/create', "/admin/landings/{$sale->id}/edit"] as $form) {
            $this->get($form)->assertInertia(fn (AssertableInertia $page) => $shown
                ? $page->where('fields.2.type', 'menuPlaces')->where('fields.2.canEdit', $changes)
                : $page->where('fields', fn ($fields): bool => ! collect($fields)->contains('name', 'menu_places'))->missing('item.menu_places'));
        }

        $this->put("/admin/landings/{$sale->id}", ['name' => 'Sale', 'code' => 'sale', 'menu_places' => []])->assertSessionHasNoErrors();

        $this->assertSame($changes ? 0 : 1, MenuItem::query()->whereKey($item->id)->count());
    }

    public function test_a_field_hidden_by_the_module_stays_hidden_for_everyone(): void
    {
        $this->actingAs($this->admin(), 'admin');

        $this->assertFalse($this->field()->hideOnCreate()->shouldShowOnCreate());
        $this->assertTrue($this->field()->hideOnCreate()->shouldShowOnEdit());
        $this->assertFalse($this->field()->hideOnEdit()->shouldShowOnEdit());
        $this->assertTrue($this->field()->hideOnEdit()->shouldShowOnCreate());
    }

    public function test_the_form_is_told_the_menus_and_their_items(): void
    {
        $footer = Menu::query()->create(['code' => 'footer', 'name' => 'Bottom', 'language' => 'en', 'active' => true]);
        $header = Menu::query()->create(['code' => 'header', 'name' => 'Top', 'active' => false]);
        $twin = Menu::query()->create(['code' => 'twin', 'name' => 'Bottom', 'active' => true]);
        $later = $this->entry($header, 'Later', 20);
        $first = $this->entry($header, 'First', 10);
        $child = $this->entry($header, 'Child', 10, $first);

        // Without anyone signed in the field is there, read only.
        $field = $this->field()->toArray();

        $this->assertSame('menuPlaces', $field['type']);
        $this->assertSame([4, 20, false], [$field['maxDepth'], $field['maxPlaces'], $field['canEdit']]);
        $this->assertSame([$footer->id, $twin->id, $header->id], array_column($field['menus'], 'id'));
        $this->assertSame(['id' => $footer->id, 'name' => 'Bottom', 'language' => 'en', 'items' => []], $field['menus'][0]);
        $this->assertEqualsCanonicalizing([
            ['id' => $first->id, 'parent' => null, 'title' => 'First'],
            ['id' => $child->id, 'parent' => $first->id, 'title' => 'Child'],
            ['id' => $later->id, 'parent' => null, 'title' => 'Later'],
        ], $field['menus'][2]['items']);
        $this->assertTrue($this->field()->shouldShowOnEdit());
    }

    /**
     * @return array<string,array{0:mixed,1:string}>
     */
    public static function brokenValues(): array
    {
        $place = ['menu' => 1, 'title' => 'Sale'];

        return [
            'a place that is no list' => [['Sale'], 'menu'],
            'no menu' => [[['title' => 'Sale']], 'menu'],
            'menu zero' => [[[...$place, 'menu' => 0]], 'menu'],
            'a menu by name' => [[[...$place, 'menu' => 'header']], 'menu'],
            'no title' => [[['menu' => 1]], 'title'],
            'a title of spaces' => [[[...$place, 'title' => "  \t "]], 'title'],
            'a title that is a number' => [[[...$place, 'title' => 7]], 'title'],
            'a title too long' => [[[...$place, 'title' => str_repeat('я', 256)]], 'title'],
            'an item that is no id' => [[[...$place, 'id' => 'new']], 'place'],
            'a parent that is no id' => [[[...$place, 'parent' => 0]], 'place'],
            'a position before the first' => [[[...$place, 'position' => 0]], 'place'],
            'two broken places say it once' => [[['title' => 'A'], ['title' => 'B']], 'menu'],
            'two broken titles say it once' => [[['menu' => 1], ['menu' => 1]], 'title'],
            'two broken numbers say it once' => [[[...$place, 'id' => 0, 'parent' => 0], [...$place, 'position' => 0]], 'place'],
            'nothing is said after a broken title' => [[[...$place, 'title' => '', 'id' => 0]], 'title'],
            'nothing is said after a broken number' => [[[...$place, 'id' => 0], ['title' => 'A']], 'place'],
        ];
    }

    #[DataProvider('brokenValues')]
    public function test_a_place_that_cannot_be_read_is_refused_with_one_message(mixed $value, string $message): void
    {
        Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();

        $response = $this->actingAs($this->admin(), 'admin')
            ->putJson("/admin/landings/{$sale->id}", ['name' => 'Sale', 'code' => 'sale', 'menu_places' => $value])
            ->assertUnprocessable();

        $this->assertSame([__('atrium-menus::menus.places.errors.'.$message)], $response->json('errors.menu_places'));
        $this->assertSame(0, MenuItem::query()->count());
    }

    public function test_the_longest_title_and_the_most_places_are_taken(): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();
        $title = str_repeat('я', 255);
        $places = array_fill(0, 20, ['menu' => $menu->id, 'title' => " {$title} ", 'id' => null, 'parent' => null, 'position' => null]);

        $this->actingAs($this->admin(), 'admin')
            ->put("/admin/landings/{$sale->id}", ['name' => 'Sale', 'code' => 'sale', 'menu_places' => $places])
            ->assertSessionHasNoErrors();

        $this->assertSame(20, MenuItem::query()->where('title', $title)->count());
    }

    /**
     * @return array<string,array{0:mixed}>
     */
    public static function brokenLists(): array
    {
        return [
            'a word' => ['header'],
            'keys instead of a list' => [['first' => ['menu' => 1, 'title' => 'Sale']]],
            'one place too many' => [array_fill(0, 21, ['menu' => 1, 'title' => 'Sale'])],
        ];
    }

    #[DataProvider('brokenLists')]
    public function test_a_value_that_is_no_list_of_places_is_refused(mixed $value): void
    {
        Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();

        $this->actingAs($this->admin(), 'admin')
            ->put("/admin/landings/{$sale->id}", ['name' => 'Sale', 'code' => 'sale', 'menu_places' => $value])
            ->assertSessionHasErrors('menu_places');

        $this->assertSame(0, MenuItem::query()->count());
    }

    public function test_putting_back_a_version_puts_the_places_back_and_passes_over_a_menu_that_is_gone(): void
    {
        $header = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $footer = Menu::query()->create(['code' => 'footer', 'name' => 'Footer', 'active' => true]);
        $sale = $this->landing();
        $this->entry($header, 'Sale', 10, null, $sale);
        $gone = $this->entry($footer, 'Footer sale', 10, null, $sale);
        $this->actingAs($this->admin(), 'admin')
            ->put("/admin/landings/{$sale->id}", ['name' => 'Sale', 'code' => 'sale', 'menu_places' => []])
            ->assertSessionHasNoErrors();
        $this->assertSame(0, MenuItem::query()->count());
        $footer->delete();
        $before = app(Revisions::class)->of($sale)->get()->last();

        $this->post(route('admin.landings.revert', ['id' => $sale->id, 'revision' => $before->id]))->assertSessionHasNoErrors();

        $this->assertSame(['Sale' => []], $this->tree($header));
        $this->assertSame(1, MenuItem::query()->count());
        $this->assertNotSame($gone->id, MenuItem::query()->sole()->id);
    }

    /**
     * @return array<string,array{0:array<int,string>,1:bool,2:bool}>
     */
    public static function tokens(): array
    {
        return [
            'nothing about menus' => [[], false, false],
            'reading menus' => [['menus:read'], true, false],
            'writing menus it may not read' => [['menus:write'], false, false],
            'reading and writing menus' => [['menus:read', 'menus:write'], true, true],
        ];
    }

    /**
     * @param  array<int,string>  $menus
     */
    #[DataProvider('tokens')]
    public function test_a_token_reaches_the_places_as_far_as_it_reaches_the_menus(array $menus, bool $shown, bool $changes): void
    {
        $menu = Menu::query()->create(['code' => 'header', 'name' => 'Header', 'active' => true]);
        $sale = $this->landing();
        $token = $this->admin()->createToken('agent', ['landings:read', 'landings:write', ...$menus])->plainTextToken;

        $response = $this->withToken($token)
            ->patchJson("/api/v1/landings/{$sale->id}", ['menu_places' => [['menu' => $menu->id, 'title' => 'Sale']]])
            ->assertOk();

        $this->assertSame($changes ? 1 : 0, MenuItem::query()->count());
        $this->assertSame($shown, array_key_exists('menu_places', $response->json('data')));
    }

    public function test_the_api_documentation_says_what_to_send(): void
    {
        $this->assertSame([
            'type' => 'array',
            'maxItems' => 20,
            'items' => [
                'type' => 'object',
                'properties' => [
                    'id' => ['type' => 'integer', 'minimum' => 1],
                    'menu' => ['type' => 'integer', 'minimum' => 1],
                    'parent' => ['type' => ['integer', 'null']],
                    'title' => ['type' => 'string', 'maxLength' => 255],
                    'position' => ['type' => 'integer', 'minimum' => 1],
                ],
                'required' => ['menu', 'title'],
            ],
        ], $this->field()->valueSchema()['schema']);
        $this->assertStringContainsString('menus.update', $this->field()->valueSchema()['note']);
    }
}
