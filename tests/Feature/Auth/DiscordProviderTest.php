<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Runs the real Discord provider; only the answers of Discord are simulated.
 */
class DiscordProviderTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_redirect_leads_to_discord_with_the_requested_scopes(): void
    {
        $location = $this->get('/api/auth/discord')->assertRedirect()->headers->get('Location');

        $this->assertStringStartsWith('https://discord.com/api/oauth2/authorize?', $location);
        $this->assertStringContainsString('scope=identify+guilds', $location);
        $this->assertStringContainsString('state=', $location);
    }

    public function test_the_callback_exchanges_the_code_and_logs_the_user_in(): void
    {
        Role::findOrCreate('guest', 'web');
        Role::findOrCreate('panel_user', 'web');
        Http::preventStrayRequests();
        Http::fake(['discord.com/*' => Http::response([])]);

        $requests = [];
        $stack = HandlerStack::create(new MockHandler([
            new Response(200, [], json_encode(['access_token' => 'discord-token', 'expires_in' => 600])),
            new Response(200, [], json_encode(['id' => '42', 'username' => 'newplayer', 'discriminator' => '0', 'avatar' => 'abc'])),
        ]));
        $stack->push(Middleware::history($requests));
        config(['services.discord.guzzle' => ['handler' => $stack]]);

        $this->withSession(['state' => 'expected-state'])
            ->get('/api/auth/discord/callback?code=the-code&state=expected-state')
            ->assertRedirect(config('app.frontend_url') . '/dclogin');

        $this->assertStringContainsString('code=the-code', (string) $requests[0]['request']->getBody());
        $this->assertSame('Bearer discord-token', $requests[1]['request']->getHeaderLine('Authorization'));
        $this->assertSame(
            'https://cdn.discordapp.com/avatars/42/abc.png',
            User::where('name', 'newplayer')->sole()->social_avatar
        );
    }
}
