<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Country;

class CountryController extends ApiController
{
    public function countries()
    {
        return response()->json(['countries' => Country::withCount('films')->orderBy('id')->get()->map(fn ($category) => array_merge($this->named($category), ['filmCount' => $category->films_count]))]);
    }
}
