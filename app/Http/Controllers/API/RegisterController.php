<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Validator;

class RegisterController extends BaseController
{
    /**
     * Register api
     *
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request): JsonResponse
    {
        // send error if username or email adress is already existing
        if (User::where('name', "=", $request->name)
            ->orWhere('email', "=", $request->email)
            ->first()) {
            return $this->sendError('Failure', 'User registration failed. You may get in touch with the administrator. ( utens esse )');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'c_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $user = User::create($input);
        $success['token'] = $user->createToken('MyApp')->plainTextToken;
        $success['name'] = $user->name;

        return $this->sendResponse($success, 'User register successfully.');
    }

    /**
     * Login api
     *
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request): JsonResponse
    {
        if (Auth::attempt(['name' => $request->name, 'password' => $request->password])) {
            $user = Auth::user();
            $success['token'] = $user->createToken('pdtok')->plainTextToken;
            $success['name'] = $user->name;

// $role = $user->assignRole('guest');
// $role->givePermissionTo('pdlocation create');

            return $this->sendResponse($success, 'User login successfully.');
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised']);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        // Revoke the token that was used to authenticate the current request...
        $request->user()->currentAccessToken()->delete();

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
