<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends ApiController
{
    public function signup(Request $request)
    {
        return $this->token(User::create($request->validate($this->rules() + ['password' => 'required|string|min:6|max:65536'])), 201);
    }

    public function signin(Request $request)
    {
        $validated = $request->validate(['email' => 'required|email|min:4|max:50', 'password' => 'required|string|min:6|max:65536']);
        $user = User::where('email', $validated['email'])->first();
        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json(['status' => 'invalid', 'message' => 'Wrong email or password'], 401);
        }

        return $this->token($user, 200);
    }

    public function signout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['status' => 'success']);
    }
}
