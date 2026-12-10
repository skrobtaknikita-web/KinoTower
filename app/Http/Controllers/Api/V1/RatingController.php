<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RatingController extends ApiController
{
    public function listRatings($uid)
    {
        return response()->json(['ratings' => $this->findUser($uid)->ratings()->with('film')->orderBy('id')->get()->map(fn ($entry) => $this->entry($entry, true))]);
    }

    public function addRatings(Request $request, $uid)
    {
        $user = $this->own($request, $uid);
        $validated = $request->validate(['film_id' => $this->filmRule(), 'ball' => 'required|integer|min:1|max:5']);

        return DB::transaction(function () use ($user, $validated) {
            User::whereKey($user->id)->lockForUpdate()->first();
            if ($user->ratings()->where('film_id', $validated['film_id'])->exists()) {
                return response()->json(['status' => 'invalid', 'message' => 'Score exist'], 401);
            }

            return response()->json($this->entry($user->ratings()->create($validated), true), 201);
        });
    }

    public function deleteRatings(Request $request, $uid, $id)
    {
        ($this->own($request, $uid)->ratings()->find($id) ?? $this->missing('Rating'))->delete();

        return response()->noContent();
    }
}
