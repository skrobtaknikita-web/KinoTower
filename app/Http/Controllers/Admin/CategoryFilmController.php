<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\{Country,Category,Film,User,Review,Rating,CategoryFilm};
class CategoryFilmController extends Controller {
 public function index(Film $film) { return view('admin.film-categories',['film'=>$film,'categories'=>Category::orderBy('name')->get()]); }
 public function create(Film $film) { return $this->index($film); }
 public function store(Request $request,Film $film) { $data=$request->validate(['category_id'=>['required',Rule::exists('categories','id')->whereNull('deleted_at')]]); $film->categories()->syncWithoutDetaching([$data['category_id']]); return back()->with('status','Жанр добавлен'); }
 public function destroy(Film $film,Category $category) { $film->categories()->detach($category->id); return back()->with('status','Жанр удалён'); }
}