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
use Illuminate\Support\Str;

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
            abort(401, 'Unauthorised.');
        }

        // >>> later check if user is still in the guild - has 'guild_id' the id is still in the list of guilds
        $dcGuilds = $this->getGuildsByToken($dcUser->token);

        $user = $this->findOrCreateUser((string) $dcUser->id, $dcUser->name);
        $token = $user->createToken('MyApp')->plainTextToken;


        $user->lastlogin = Carbon::now();
        $user->guild_list = $this->reduceGuildsToIdName($dcGuilds);
        $user->social_name = $dcUser->name;
        $user->social_avatar = $dcUser->avatar;
        $user->save();

        $user->assignRole('guest');
        $user->removeRole('panel_user'); // don't know why the role is given, but let's revoke it, guest should not have access to backend

        // add the token as a rot13 encoded url param to avoid storing it in a cookie cause a cookie must be insecure in order to allow a VUE3 App to read it
        return redirect(config('app.frontend_url') . '/dclogin?dcid=' . urlencode(str_rot13($token)));
;
    }

    /**
     * Accounts belong to a Discord ID. A username alone proves nothing: local
     * accounts may carry the same name, and Discord usernames can change owners.
     */
    protected function findOrCreateUser(string $discordId, string $discordName): User
    {
        $user = User::where('discord_id', $discordId)->first()
            ?? $this->findUnlinkedGuest($discordName)
            ?? new User([
                'name' => $this->unusedName($discordName),
                'email' => $this->unusedEmail($discordId),
                'password' => Str::random(40),
            ]);

        $user->discord_id = $discordId;
        $user->save();

        return $user;
    }

    /**
     * Discord accounts without an avatar have no stored ID from before. They are
     * linked by their username once, but only as long as they are plain guests.
     */
    protected function findUnlinkedGuest(string $discordName): ?User
    {
        $candidates = User::whereNull('discord_id')
            ->whereNull('social_avatar')
            ->where('social_name', $discordName)
            ->get();

        if ($candidates->count() !== 1) {
            return null;
        }

        $user = $candidates->first();
        $isPlainGuest = $user->getRoleNames()->diff(['guest'])->isEmpty()
            && $user->getDirectPermissions()->isEmpty();

        return $isPlainGuest ? $user : null;
    }

    protected function unusedName(string $name): string
    {
        $candidate = $name;

        for ($suffix = 2; User::where('name', $candidate)->exists(); $suffix++) {
            $candidate = $name . '-' . $suffix;
        }

        return $candidate;
    }

    /**
     * Discord does not hand out an address with our scopes, so use a placeholder.
     */
    protected function unusedEmail(string $discordId): string
    {
        $email = 'discord-' . $discordId . '@example.com';

        return User::where('email', $email)->exists()
            ? 'discord-' . $discordId . '-' . Str::lower(Str::random(8)) . '@example.com'
            : $email;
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



