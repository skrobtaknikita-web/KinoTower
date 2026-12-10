<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;

class ReviewController extends ApiController
{
    public function filmReviews($id)
    {
        return response()->json(['reviews' => $this->findFilm($id)->reviews()->where('is_approved', 1)->whereHas('user')->with('user')->orderBy('id')->get()->map(fn ($entry) => ['id' => $entry->id, 'user' => $entry->user->only(['id', 'fio']), 'message' => $entry->message, 'created_at' => $this->date($entry->created_at)])]);
    }

    public function listReviews($uid)
    {
        return response()->json(['reviews' => $this->findUser($uid)->reviews()->with('film')->orderBy('id')->get()->map(fn ($entry) => $this->entry($entry))]);
    }

    public function addReviews(Request $request, $uid)
    {
        $user = $this->own($request, $uid);
        $validated = $request->validate(['film_id' => $this->filmRule(), 'message' => 'required|string|min:4|max:1024']);

        return response()->json($this->entry($user->reviews()->create($validated + ['is_approved' => 0])), 201);
    }

    public function deleteReviews(Request $request, $uid, $id)
    {
        ($this->own($request, $uid)->reviews()->find($id) ?? $this->missing('Review'))->delete();

        return response()->noContent();
    }
}
