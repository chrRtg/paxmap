<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use BezhanSalleh\FilamentShield\Traits\HasPanelShield;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PanelAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_new_user_has_no_roles_and_no_backend_access(): void
    {
        $user = User::factory()->create();

        $this->assertSame([], $user->getRoleNames()->all());
        $this->assertFalse($user->canAccessPanel(Filament::getPanel('admin')));
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    #[DataProvider('panelRoles')]
    public function test_the_panel_roles_open_the_backend(string $role): void
    {
        $this->assertTrue($this->userWithRole($role)->canAccessPanel(Filament::getPanel('admin')));
    }

    public static function panelRoles(): array
    {
        return [['super_admin'], ['panel_user']];
    }

    /**
     * The trait assigns the panel role to users created outside the console, which
     * the tests cannot observe because they run in the console.
     */
    public function test_the_trait_that_grants_the_panel_role_automatically_is_not_used(): void
    {
        $this->assertNotContains(HasPanelShield::class, class_uses_recursive(User::class));
    }
}
