<?php

namespace Tests\Feature\Auth;

use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Livewire\Livewire;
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

    private function discordCallback(string $name, string $id = '42', ?string $avatar = 'avatar.png')
    {
        $discordUser = (new SocialiteUser)->map(['id' => $id, 'name' => $name, 'avatar' => $avatar]);
        $discordUser->token = 'discord-token';
        Socialite::shouldReceive('driver->user')->andReturn($discordUser);

        return $this->get('/api/auth/discord/callback');
    }

    /**
     * An account as the former Discord login left it: no Discord ID stored.
     */
    private function legacyDiscordUser(string $name, array $attributes = []): User
    {
        $user = User::factory()->create(['name' => $name]);
        $user->forceFill(['social_name' => $name] + $attributes)->save();
        $user->syncRoles(['guest']);

        return $user;
    }

    public function test_callback_creates_a_guest_without_backend_access(): void
    {
        $this->discordCallback('newplayer')->assertRedirect(config('app.frontend_url') . '/dclogin');

        $user = User::where('name', 'newplayer')->sole();
        $this->assertSame('42', $user->discord_id);
        $this->assertSame(['guest'], $user->getRoleNames()->all());
        $this->assertFalse($user->canAccessPanel(Filament::getPanel('admin')));
        $this->assertSame([['id' => '1', 'name' => 'Guild']], json_decode($user->getRawOriginal('guild_list') ?? 'null', true));
    }

    public function test_a_known_discord_id_logs_into_the_same_account_after_a_rename(): void
    {
        $user = $this->legacyDiscordUser('oldname', ['discord_id' => '42']);

        $this->discordCallback('newname')->assertRedirect();

        $this->assertSame(1, User::count());
        $this->assertAuthenticatedAs($user, 'spa');
        $this->assertGuest('web');
        $this->assertSame('oldname', $user->fresh()->name);
        $this->assertSame('newname', $user->fresh()->social_name);
    }

    public function test_discord_login_does_not_take_over_a_local_account_with_the_same_name(): void
    {
        $admin = $this->userWithRole('super_admin');

        $this->discordCallback($admin->name)->assertRedirect();

        $this->assertNotSame($admin->id, auth('spa')->id());
        $this->assertNull($admin->fresh()->discord_id);
        $created = User::where('discord_id', '42')->sole();
        $this->assertSame($admin->name . '-2', $created->name);
        $this->assertSame(['guest'], $created->getRoleNames()->all());
    }

    public function test_a_reused_username_does_not_open_an_account_linked_to_another_discord_id(): void
    {
        $owner = $this->legacyDiscordUser('player', ['discord_id' => '1000']);

        $this->discordCallback('player', '2000')->assertRedirect();

        $this->assertNotSame($owner->id, auth('spa')->id());
        $this->assertSame('player-2', User::where('discord_id', '2000')->sole()->name);
    }

    public function test_a_guest_from_before_without_avatar_is_linked_on_the_next_login(): void
    {
        $user = $this->legacyDiscordUser('player');

        $this->discordCallback('player')->assertRedirect();

        $this->assertSame(1, User::count());
        $this->assertSame('42', $user->fresh()->discord_id);
    }

    public function test_a_privileged_account_without_discord_id_is_never_linked_by_name(): void
    {
        $editor = $this->legacyDiscordUser('editor');
        $editor->assignRole(Role::findOrCreate('PDlocation Edit', 'web'));

        $this->discordCallback('editor')->assertRedirect();

        $this->assertNotSame($editor->id, auth('spa')->id());
        $this->assertNull($editor->fresh()->discord_id);
    }

    public function test_an_email_address_taken_by_someone_else_does_not_block_the_login(): void
    {
        User::factory()->create(['email' => 'discord-42@example.com']);

        $this->discordCallback('newplayer')->assertRedirect();

        $this->assertSame('newplayer', User::where('discord_id', '42')->sole()->name);
    }

    public function test_discord_login_keeps_an_explicitly_granted_backend_access(): void
    {
        $user = $this->legacyDiscordUser('moderator', ['discord_id' => '42']);
        $user->assignRole('panel_user');

        $this->discordCallback('moderator')->assertRedirect();

        $this->assertTrue($user->fresh()->hasRole('panel_user'));
    }

    public function test_an_administrator_can_link_a_discord_id_in_the_backend(): void
    {
        $user = $this->legacyDiscordUser('player', ['discord_id' => '123456789012345678']);
        $this->actingAs($this->userWithRole('super_admin'));

        // saving without touching the field keeps the link
        Livewire::test(EditUser::class, ['record' => $user->getKey()])
            ->assertSchemaStateSet(['discord_id' => '123456789012345678'])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertSame('123456789012345678', $user->fresh()->discord_id);

        Livewire::test(EditUser::class, ['record' => $user->getKey()])
            ->fillForm(['discord_id' => '876543210987654321'])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertSame('876543210987654321', $user->fresh()->discord_id);
    }

    public function test_the_migration_takes_the_discord_id_from_the_avatar_url(): void
    {
        $withAvatar = $this->legacyDiscordUser('a', ['social_avatar' => 'https://cdn.discordapp.com/avatars/123456789012345678/abc.png']);
        $without = $this->legacyDiscordUser('b');
        $duplicates = [
            $this->legacyDiscordUser('c', ['social_avatar' => 'https://cdn.discordapp.com/avatars/555555555555555555/abc.png']),
            $this->legacyDiscordUser('d', ['social_avatar' => 'https://cdn.discordapp.com/avatars/555555555555555555/def.png']),
        ];

        (require database_path('migrations/2026_12_05_100000_add_discord_id_to_users.php'))->backfill();

        $this->assertSame('123456789012345678', $withAvatar->fresh()->discord_id);
        $this->assertNull($without->fresh()->discord_id);
        // ambiguous: leave both unlinked, they must not be assigned by guesswork
        $this->assertNull($duplicates[0]->fresh()->discord_id);
        $this->assertNull($duplicates[1]->fresh()->discord_id);
    }
}
