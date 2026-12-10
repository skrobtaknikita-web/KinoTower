<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Gender;

class GenderController extends ApiController
{
    public function genders()
    {
        return response()->json(['genders' => Gender::orderBy('id')->get(['id', 'name'])]);
    }
}
