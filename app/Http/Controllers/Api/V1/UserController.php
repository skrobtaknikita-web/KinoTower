<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends ApiController
{
    public function profile($id)
    {
        $user = $this->findUser($id);

        return response()->json(array_merge($user->only(['id', 'fio', 'email']), ['birthday' => $user->birthday?->format('Y-m-d'), 'gender' => $this->named($user->gender), 'reviewCount' => $user->reviews()->count(), 'ratingCount' => $user->ratings()->count()]));
    }

    public function update(Request $request)
    {
        $request->user()->update($request->validate($this->rules($request->user()->id)));

        return response()->json(['status' => 'success']);
    }

    public function destroy(Request $request)
    {
        DB::transaction(function () use ($request) {
            $request->user()->tokens()->delete();
            $request->user()->delete();
        });

        return response()->noContent();
    }
}
