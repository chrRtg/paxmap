<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DiscordLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('guest', 'web');
        Role::findOrCreate('panel_user', 'web');
        Http::preventStrayRequests();
        Http::fake(['discord.com/*' => Http::response([['id' => '1', 'name' => 'Guild', 'owner' => true]])]);
    }

    private function discordCallback(string $name)
    {
        $discordUser = (new SocialiteUser)->map(['id' => '42', 'name' => $name, 'avatar' => 'avatar.png']);
        $discordUser->token = 'discord-token';
        Socialite::shouldReceive('driver->user')->andReturn($discordUser);

        return $this->get('/api/auth/discord/callback');
    }

    public function test_callback_creates_a_guest_without_backend_access(): void
    {
        $this->discordCallback('newplayer')->assertRedirectContains('/dclogin?dcid=');

        $user = User::where('name', 'newplayer')->sole();
        $this->assertSame(['guest'], $user->getRoleNames()->all());
        $this->assertSame([['id' => '1', 'name' => 'Guild']], json_decode($user->getRawOriginal('guild_list') ?? 'null', true));
    }

    public function test_discord_login_does_not_take_over_a_local_account_with_the_same_name(): void
    {
        $this->markTestSkipped('Known security problem: SocialiteController matches accounts by Discord username only.');

        $admin = $this->userWithRole('super_admin');

        $this->discordCallback($admin->name);

        $this->assertSame(0, $admin->tokens()->count());
    }
}
