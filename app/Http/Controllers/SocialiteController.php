<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Carbon\Carbon;

class SocialiteController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function redirectToDiscord()
    {
        return Socialite::driver('discord')->redirect();
    }

    public function handleProviderCallback(Request $request)
    {
        $dcUser = Socialite::driver('discord')->user();
        if (!$dcUser->id || !$dcUser->name) {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised']);
        }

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
        $user->save();

        $user->assignRole('guest');
        $user->removeRole('panel_user'); // don't know why the role is given, but let's revoke it, guest should not have access to backend

        return redirect('/')->with('loginmessage', json_encode($success));
    }

    protected function validateProvider($provider)
    {
        if (!in_array($provider, ['discord'])) {
            return response()->json(["message" => 'You can only login via discord account'], 400);
        }
    }
}



