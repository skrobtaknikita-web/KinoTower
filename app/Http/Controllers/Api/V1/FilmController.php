<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;

class FilmController extends ApiController
{
    public function films(Request $request)
    {

        $validated = $request->validate(['page' => 'sometimes|integer|min:1', 'size' => 'sometimes|integer|min:1', 'sortBy' => 'sometimes|in:name,year,rating', 'sortDir' => 'sometimes|in:asc,desc', 'category' => 'sometimes|integer|min:0', 'country' => 'sometimes|integer|min:0', 'search' => 'nullable|string']);

        $query = $this->filmQuery();

        if ($validated['category'] ?? 0) {
            $query->whereHas('categories', fn ($query) => $query->where('categories.id', $validated['category']));
        }

        if ($validated['country'] ?? 0) {
            $query->where('country_id', $validated['country']);
        }

        if (isset($validated['search'])) {
            $query->where('name', 'like', '%'.$validated['search'].'%');
        }

        $query->orderBy(['name' => 'name', 'year' => 'year_of_issue', 'rating' => 'ratings_avg_ball'][$validated['sortBy'] ?? 'name'], $validated['sortDir'] ?? 'asc')->orderBy('id');

        $page = $query->paginate($validated['size'] ?? 10, ['*'], 'page', $validated['page'] ?? 1);

        return response()->json(['page' => $page->currentPage(), 'size' => $page->count(), 'total' => $page->total(), 'films' => $page->getCollection()->map(fn ($film) => $this->filmData($film))]);
    }

    public function film($id)
    {
        return response()->json($this->filmData($this->filmQuery()->find($id) ?? $this->missing('Film')));
    }
}
