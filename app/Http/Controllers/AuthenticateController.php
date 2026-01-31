<?php

namespace App\Http\Controllers;

use App\Http\Responses\ResponseSuccess;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Http\Controllers\Controller;

class AuthenticateController extends Controller
{
    /**
     * Login
     *
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        $request->authenticate();

        // success
        $user = User::where($request->loginType, $request->input('login'))
            ->select([
                'users.*',
            ])
            ->first();
        $local = (bool) stripos($request->url(), '://localhost:8000');
        $name = $request->ip() . "~" . $request->userAgent();
        $abilities = ["*"];
        $expires_at = $local ? null : now()->addDays(30);
        $createToken = $user->createToken($name, $abilities, $expires_at);
        $token = $createToken->plainTextToken;
        $roles = $user->getRoleNames();
        unset($user->roles); // remove roles from user object to avoid circular reference in JSON response
        return ResponseSuccess::successCreated(['user' => $user, 'token' => $token, 'roles' => $roles], "Selamat datang kembali $user->name");
    }

    /**
     * Logout
     *
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        /**
         * delete current token
         */
        $request->user()->currentAccessToken()->delete();
        return ResponseSuccess::success('Sampai jumpa kembali ' . $request->user()->name);
    }
}
