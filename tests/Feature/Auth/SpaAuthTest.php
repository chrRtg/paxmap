<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * The way the map frontend authenticates: Discord login, then API requests which
 * carry nothing but cookies. The backend has its own login within the same session.
 * CSRF checks are skipped by Laravel while testing.
 */
class SpaAuthTest extends TestCase
{
    use RefreshDatabase;

    private const FRONTEND = 'http://localhost:5002';

    /** @var array<string, string> the cookies of the simulated browser */
    private array $jar = [];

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
        $this->withoutVite();

        // what the backend's login form does, which is a Livewire component
        Route::middleware('web')->get('_test/backend-login/{id}', function (int $id) {
            Auth::guard('web')->login(User::findOrFail($id));
            session()->regenerate();
        });
    }

    /**
     * Send the next request the way a new browser request arrives: nothing is left
     * in memory, only the cookies identify the user.
     */
    private function browser(): static
    {
        $this->app['auth']->forgetGuards();
        $this->app['auth']->shouldUse('web');
        $this->app['session']->forgetDrivers();
        $this->app->forgetInstance('session.store');
        $this->defaultCookies = $this->jar;

        return $this->withCredentials();
    }

    private function keepCookies(TestResponse $response): TestResponse
    {
        foreach ($response->headers->getCookies() as $cookie) {
            if ($cookie->getExpiresTime() !== 0 && $cookie->getExpiresTime() < time()) {
                unset($this->jar[$cookie->getName()]);
            } else {
                $this->jar[$cookie->getName()] = $response->getCookie($cookie->getName())->getValue();
            }
        }

        return $response;
    }

    private function discordLogin(): TestResponse
    {
        $discordUser = (new SocialiteUser)->map(['id' => '42', 'name' => 'player', 'avatar' => null]);
        $discordUser->token = 'discord-token';
        Socialite::shouldReceive('driver->user')->andReturn($discordUser);

        return $this->keepCookies($this->browser()->get('/api/auth/discord/callback'));
    }

    private function backendLogin(string $name = 'boss'): User
    {
        $user = $this->userWithRole('super_admin');
        $user->update(['name' => $name]);
        $this->keepCookies($this->browser()->get("/_test/backend-login/{$user->id}"))->assertOk();

        return $user;
    }

    private function profile(string $origin = self::FRONTEND): TestResponse
    {
        return $this->keepCookies($this->browser()->getJson('/api/profile', ['Origin' => $origin]));
    }

    private function backend(): TestResponse
    {
        return $this->keepCookies($this->browser()->get('/admin'));
    }

    private function mapLogout(): TestResponse
    {
        return $this->keepCookies($this->browser()->postJson('/api/logout', [], ['Origin' => self::FRONTEND]));
    }

    public function test_the_discord_login_starts_a_session_and_hands_out_no_token(): void
    {
        $response = $this->discordLogin()->assertRedirect(self::FRONTEND . '/dclogin');

        $this->assertDatabaseCount('personal_access_tokens', 0);
        $session = $response->getCookie(config('session.cookie'), false);
        $this->assertTrue($session->isHttpOnly());
        $this->assertSame('lax', $session->getSameSite());
        $remember = $response->getCookie(Auth::guard('spa')->getRecallerName(), false);
        $this->assertTrue($remember->isHttpOnly());
        $this->assertEqualsWithDelta(now()->addDays(30)->timestamp, $remember->getExpiresTime(), 60);
    }

    public function test_the_session_cookie_identifies_requests_of_the_frontend(): void
    {
        $this->discordLogin();

        $this->profile()->assertOk()->assertJsonPath('user.name', 'player');
    }

    public function test_the_session_cookie_is_ignored_for_other_origins(): void
    {
        $this->discordLogin();

        $this->profile('https://elsewhere.example')->assertUnauthorized();
    }

    public function test_the_remember_cookie_restores_an_expired_session(): void
    {
        $this->discordLogin();
        DB::table('sessions')->delete();

        $this->profile()->assertOk()->assertJsonPath('user.name', 'player');
    }

    public function test_a_backend_login_does_not_sign_in_to_the_map(): void
    {
        $this->backendLogin();

        $this->backend()->assertOk();
        $this->profile()->assertUnauthorized();
    }

    public function test_a_discord_login_does_not_open_the_backend(): void
    {
        $this->discordLogin();
        User::where('discord_id', '42')->sole()->assignRole(Role::findOrCreate('panel_user', 'web'));

        $this->profile()->assertOk();
        $this->backend()->assertRedirect('/admin/login');
    }

    public function test_both_logins_live_side_by_side(): void
    {
        $this->backendLogin();
        $this->discordLogin();

        $this->profile()->assertOk()->assertJsonPath('user.name', 'player');
        $this->backend()->assertOk()->assertSee('boss');
    }

    public function test_logout_on_the_map_keeps_the_backend_login(): void
    {
        $this->backendLogin();
        $this->discordLogin();

        $this->mapLogout()->assertOk();

        $this->profile()->assertUnauthorized();
        $this->backend()->assertOk();
    }

    public function test_logout_in_the_backend_keeps_the_map_login(): void
    {
        $this->discordLogin();
        $this->backendLogin();

        $this->keepCookies($this->browser()->post('/admin/logout'))->assertRedirect();

        $this->backend()->assertRedirect('/admin/login');
        $this->profile()->assertOk()->assertJsonPath('user.name', 'player');
    }

    public function test_logout_ends_the_session_and_the_remember_cookie(): void
    {
        $this->discordLogin();
        $before = $this->jar;

        $this->mapLogout()->assertOk();
        $this->profile()->assertUnauthorized();

        // not even the cookies as they were before work again
        $this->jar = $before;
        $this->profile()->assertUnauthorized();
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
