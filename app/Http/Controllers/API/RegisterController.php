<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends BaseController
{
    public function logout(Request $request): JsonResponse
    {
        // also renews the remember token, so remember cookies stop working everywhere
        Auth::guard('web')->logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return $this->sendResponse('Success', 'User logged out.');
    }


    /**
     * Get Profile, contain user, his roles and permissions
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function profile(Request $request): JsonResponse
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
            'result' => 'no-profile'
        ]);
        }

        $roles = $user->roles()->get()->pluck('name')->flatten();

        $permissions = $user->permissions()->pluck('name');
        $rolePermissions = $user->roles()->with('permissions')->get()
            ->pluck('permissions')->flatten()->pluck('name');

        $allPermissions = $permissions->merge($rolePermissions)->unique();

        return response()->json([
            'result' => 'found',
            'user' => $user,
            'roles' => $roles,
            'permissions' => $allPermissions
        ]);
    }


}
