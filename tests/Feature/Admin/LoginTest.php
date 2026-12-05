<?php

namespace Tests\Feature\Admin;

use App\Filament\Auth\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public static function loginFields(): array
    {
        return [['name'], ['email']];
    }

    #[DataProvider('loginFields')]
    public function test_login_works_with_name_or_email(string $field): void
    {
        $user = $this->userWithRole('super_admin');

        Livewire::test(Login::class)
            ->fillForm(['login' => $user->{$field}, 'password' => 'password'])
            ->call('authenticate')
            ->assertHasNoFormErrors()
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->lastlogin);
    }

    public function test_login_with_a_wrong_password_fails(): void
    {
        $user = $this->userWithRole('super_admin');

        Livewire::test(Login::class)
            ->fillForm(['login' => $user->name, 'password' => 'wrong'])
            ->call('authenticate')
            ->assertHasErrors('data.login')
            ->assertSee('These credentials do not match our records.');

        $this->assertGuest();
    }
}
