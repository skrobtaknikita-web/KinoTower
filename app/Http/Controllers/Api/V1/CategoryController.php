<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Category;

class CategoryController extends ApiController
{
    public function categories()
    {
        return response()->json(['categories' => Category::with('parent')->withCount('films')->orderBy('id')->get()->map(fn ($category) => array_merge($this->named($category), ['parentCategory' => $this->named($category->parent), 'filmCount' => $category->films_count]))]);
    }
}
