<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Http;
use Exception;
use Carbon\Carbon;
use Illuminate\Cookie\Middleware\EncryptCookies;

use Illuminate\Support\Facades\Log;

class SocialiteController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function redirectToDiscord()
    {
        return Socialite::driver('discord')->setScopes(['identify', 'guilds'])->redirect();
    }

    public function handleProviderCallback(Request $request)
    {
        $dcUser = Socialite::driver('discord')->user();
        if (!$dcUser->id || !$dcUser->name) {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised']);
        }

        // >>> later check if user is still in the guild - has 'guild_id' the id is still in the list of guilds
        $dcGuilds = $this->getGuildsByToken($dcUser->token);

        $user = User::firstOrCreate(
            [
                'name' => $dcUser->name
            ],
            [
                'email' => $dcUser->name . '@example.com',
                'password' => bin2hex(random_bytes(12))
            ]
        );
        $success['token'] = $user->createToken('MyApp')->plainTextToken;
        $success['name'] = $dcUser->name;
        $success['avatar'] = $dcUser->avatar;

        $user->lastlogin = Carbon::now();
        $user->guild_list = $this->reduceGuildsToIdName($dcGuilds);
        $user->save();

        $user->assignRole('guest');
        $user->removeRole('panel_user'); // don't know why the role is given, but let's revoke it, guest should not have access to backend

        // avoid encrypting the cookie
        EncryptCookies::except('pdtok');

        return redirect(config('app.fe_url') . '/dclogin')
            ->withCookie('pdtok',
                $user->createToken('authToken')->plainTextToken,
                60 * 24 * 30,              // Minutes to expire
                '/',             // Path
                null,            // Domain (null for default)
                false,           // Secure (false means allow HTTP)
                false )         // HttpOnly - set to false to allow JS access
            ->with('loginmessage', json_encode($success));
    }

    protected function validateProvider($provider)
    {
        if (!in_array($provider, ['discord'])) {
            return response()->json(["message" => 'You can only login via discord account'], 400);
        }
    }

    /**
     * Fetch list of guilds the user who belongs to the token is member
     * @param string $accessToken
     * @return \Illuminate\Support\Collection<TKey, mixed>|\Illuminate\Support\Collection<\TKey, mixed>|null
     */
    protected function getGuildsByToken(string $accessToken)
    {
        try {
            $response = Http::withToken($accessToken)->get('https://discord.com/api/v10/users/@me/guilds');
            if ($response->successful()) {
                return collect($response->json());
            }

            Log::error('Discord API error for for fetching Users Guilds', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

        } catch (Exception $e) {
            Log::error('Exception occurred for fetching Users Guilds' , [
                'message' => $e->getMessage()
            ]);
        }

        return null;
    }

    /**
     * Reduces the huge collection while fetching users guilds from discord to a flat array with guild id as key and guild name as value.
     * @param mixed $guilds
     * @return array
     */
    protected function reduceGuildsToIdName($guilds): array
    {
        $guildList = [];
        if($guilds) {
            foreach($guilds as $guild) {
                array_push($guildList, array("id" => $guild['id'], "name" => $guild['name']));
            }
        }
        return $guildList;
    }
}



