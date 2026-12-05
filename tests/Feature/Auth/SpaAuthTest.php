<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * The way the map frontend authenticates: Discord login, then API requests which
 * carry nothing but cookies. CSRF checks are skipped by Laravel while testing.
 */
class SpaAuthTest extends TestCase
{
    use RefreshDatabase;

    private const FRONTEND = 'http://localhost:5002';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.frontend_url' => self::FRONTEND,
            'sanctum.stateful' => ['localhost:5002'],
            'session.driver' => 'database',
        ]);
        Role::findOrCreate('guest', 'web');
        Http::preventStrayRequests();
        Http::fake(['discord.com/*' => Http::response([])]);
    }

    private function login(): TestResponse
    {
        $discordUser = (new SocialiteUser)->map(['id' => '42', 'name' => 'player', 'avatar' => null]);
        $discordUser->token = 'discord-token';
        Socialite::shouldReceive('driver->user')->andReturn($discordUser);

        return $this->get('/api/auth/discord/callback');
    }

    /**
     * Send the next request as a new browser request would arrive: nothing is left
     * in memory, only the given cookies identify the user.
     */
    private function withOnlyCookies(TestResponse $from, string ...$names): static
    {
        $cookies = [];
        foreach ($names as $name) {
            $cookies[$name] = $from->getCookie($name)->getValue();
        }

        $this->app['auth']->forgetGuards();
        $this->app['session']->forgetDrivers();
        $this->app->forgetInstance('session.store');
        $this->defaultCookies = $cookies;

        return $this->withCredentials();
    }

    public function test_the_discord_login_starts_a_session_and_hands_out_no_token(): void
    {
        $response = $this->login()->assertRedirect(self::FRONTEND . '/dclogin');

        $this->assertAuthenticatedAs(User::where('discord_id', '42')->sole(), 'web');
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $session = $response->getCookie(config('session.cookie'), false);
        $this->assertTrue($session->isHttpOnly());
        $this->assertSame('lax', $session->getSameSite());
        $remember = $response->getCookie(Auth::guard('web')->getRecallerName(), false);
        $this->assertTrue($remember->isHttpOnly());
        $this->assertEqualsWithDelta(now()->addDays(30)->timestamp, $remember->getExpiresTime(), 60);
    }

    public function test_the_session_cookie_identifies_requests_of_the_frontend(): void
    {
        $login = $this->login();

        $this->withOnlyCookies($login, config('session.cookie'))
            ->getJson('/api/profile', ['Origin' => self::FRONTEND])
            ->assertOk()->assertJsonPath('user.name', 'player');
    }

    public function test_the_session_cookie_is_ignored_for_other_origins(): void
    {
        $login = $this->login();

        $this->withOnlyCookies($login, config('session.cookie'))
            ->getJson('/api/profile', ['Origin' => 'https://elsewhere.example'])
            ->assertUnauthorized();
    }

    public function test_the_remember_cookie_restores_an_expired_session(): void
    {
        $login = $this->login();
        DB::table('sessions')->delete();

        $this->withOnlyCookies($login, Auth::guard('web')->getRecallerName())
            ->getJson('/api/profile', ['Origin' => self::FRONTEND])
            ->assertOk()->assertJsonPath('user.name', 'player');
    }

    public function test_logout_ends_the_session_and_the_remember_cookie(): void
    {
        $login = $this->login();
        $names = [config('session.cookie'), Auth::guard('web')->getRecallerName()];

        $this->withOnlyCookies($login, ...$names)
            ->postJson('/api/logout', [], ['Origin' => self::FRONTEND])->assertOk();

        $this->withOnlyCookies($login, ...$names)
            ->getJson('/api/profile', ['Origin' => self::FRONTEND])->assertUnauthorized();
    }

    /**
     * The backend and the map share the session, so one account can follow another
     * one in the same browser, e.g. a Discord login after an administrator's.
     */
    public function test_a_login_replaces_another_account_in_the_same_session(): void
    {
        $admin = User::factory()->create(['name' => 'boss']);
        $before = $this->actingAs($admin, 'web')
            ->getJson('/api/profile', ['Origin' => self::FRONTEND])
            ->assertOk();

        $this->withOnlyCookies($before, config('session.cookie'));
        $login = $this->login();

        $this->withOnlyCookies($login, config('session.cookie'))
            ->getJson('/api/profile', ['Origin' => self::FRONTEND])
            ->assertOk()->assertJsonPath('user.name', 'player');
    }

    public function test_logout_is_not_a_get_request(): void
    {
        $this->asApiUser(User::factory()->create())->getJson('/api/logout')->assertMethodNotAllowed();
    }

    public function test_the_frontend_may_fetch_a_csrf_cookie(): void
    {
        $response = $this->get('/sanctum/csrf-cookie', ['Origin' => self::FRONTEND])->assertNoContent();

        $this->assertFalse($response->getCookie('XSRF-TOKEN', false)->isHttpOnly());
    }

    public function test_cross_origin_requests_may_send_the_csrf_header(): void
    {
        $origin = config('cors.allowed_origins')[0];

        $response = $this->call('OPTIONS', '/api/pdlocations', server: [
            'HTTP_ORIGIN' => $origin,
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'POST',
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'content-type,x-xsrf-token',
        ]);

        $response->assertHeader('Access-Control-Allow-Origin', $origin)
            ->assertHeader('Access-Control-Allow-Credentials', 'true');
        $this->assertStringContainsString('x-xsrf-token', strtolower($response->headers->get('Access-Control-Allow-Headers')));
    }

    public function test_the_migration_removes_the_old_tokens(): void
    {
        User::factory()->create()->createToken('MyApp');

        (require database_path('migrations/2026_12_05_120000_delete_api_tokens.php'))->up();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
