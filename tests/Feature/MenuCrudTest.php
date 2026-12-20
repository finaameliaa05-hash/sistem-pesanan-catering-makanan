<?php

namespace Tests\Feature;

use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_to_menu_catalog(): void
    {
        $this->get('/')->assertRedirect('/menus');
    }

    public function test_menu_can_be_created_listed_and_updated(): void
    {
        $create = $this->post(route('menus.store'), [
            'name' => 'Nasi Kotak Rendang',
            'category' => 'Paket',
            'description' => 'Nasi kotak lengkap dengan rendang.',
            'price' => 35000,
            'available' => 1,
        ]);

        $menu = Menu::where('slug', 'nasi-kotak-rendang')->firstOrFail();
        $create->assertRedirect(route('menus.show', $menu));

        $this->get(route('menus.index'))
            ->assertOk()
            ->assertSee('Nasi Kotak Rendang');

        $this->put(route('menus.update', $menu), [
            'name' => 'Nasi Kotak Ayam',
            'category' => 'Paket',
            'description' => 'Nasi kotak lengkap dengan ayam.',
            'price' => 32000,
            'available' => 0,
        ])->assertRedirect();

        $menu->refresh();
        $this->assertSame('Nasi Kotak Ayam', $menu->name);
        $this->assertSame('nasi-kotak-ayam', $menu->slug);
        $this->assertFalse($menu->available);
    }

    public function test_menu_can_be_deleted(): void
    {
        $menu = Menu::factory()->create();

        $this->delete(route('menus.destroy', $menu))
            ->assertRedirect(route('menus.index'));

        $this->assertDatabaseMissing('menus', ['id' => $menu->id]);
    }

    public function test_menu_requires_name_category_and_price(): void
    {
        $this->post(route('menus.store'), [])
            ->assertSessionHasErrors(['name', 'category', 'price']);
    }
}
