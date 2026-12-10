<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

abstract class ApiController extends Controller
{
    protected function missing($name)
    {
        abort(404, "$name not found");
    }

    protected function findFilm($id)
    {
        return Film::find($id) ?? $this->missing('Film');
    }

    protected function findUser($id)
    {
        return User::find($id) ?? $this->missing('User');
    }

    protected function own(Request $request, $id)
    {
        $user = $this->findUser($id);
        abort_unless($user->id === $request->user()->id, 403, 'Forbidden');

        return $user;
    }

    protected function date($validated)
    {
        return $validated?->utc()->format('Y-m-d\TH:i:s.v\Z');
    }

    protected function named($model)
    {
        return $model ? ['id' => $model->id, 'name' => $model->name] : null;
    }

    protected function filmQuery()
    {
        return Film::with(['country', 'categories'])->withAvg('ratings', 'ball')->withCount('reviews');
    }

    protected function filmData($film)
    {
        return array_merge($film->only(['id', 'name', 'duration', 'age', 'link_img', 'link_kinopoisk', 'link_video']), ['year_of_issue' => (int) $film->year_of_issue, 'created_at' => $this->date($film->created_at), 'country' => $this->named($film->country), 'categories' => $film->categories->map(fn ($category) => $this->named($category))->values(), 'ratingAvg' => (float) ($film->ratings_avg_ball ?? 0), 'reviewCount' => $film->reviews_count]);
    }

    protected function rules($id = null)
    {
        return ['fio' => 'required|string|min:2|max:150', 'email' => ['required', 'email', 'min:4', 'max:50', Rule::unique('users', 'email')->ignore($id)], 'birthday' => 'required|date', 'gender_id' => 'required|exists:genders,id'];
    }

    protected function token($user, $code)
    {
        return response()->json(['status' => 'success', 'token' => $user->createToken('kino-api')->plainTextToken, 'id' => $user->id, 'fio' => $user->fio], $code);
    }

    protected function entry($entry, $rating = false)
    {
        return ['id' => $entry->id, 'film' => $this->named($entry->film), 'created_at' => $this->date($entry->created_at)] + ($rating ? ['score' => (int) $entry->ball] : ['message' => $entry->message, 'is_approved' => (int) $entry->is_approved]);
    }

    protected function filmRule()
    {
        return ['required', Rule::exists('films', 'id')->whereNull('deleted_at')];
    }
}
