<?php

namespace Tests\Feature\Admin;

use App\Models\Pdgalleryimage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_the_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_users_without_a_panel_role_are_rejected(): void
    {
        // Filament skips the access check in the "local" environment only.
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public static function adminPages(): array
    {
        return array_map(fn ($path) => [$path], [
            '/admin', '/admin/categorytypes', '/admin/maps', '/admin/pdlocations', '/admin/pdservers',
            '/admin/pdgallerycategories', '/admin/pdgalleryimages', '/admin/pdgalleryvotings', '/admin/users',
        ]);
    }

    #[DataProvider('adminPages')]
    public function test_super_admin_can_open_the_page(string $path): void
    {
        Pdgalleryimage::factory()->create(); // renders at least one row with relations

        $this->actingAs($this->userWithRole('super_admin'))->get($path)->assertOk();
    }
}
