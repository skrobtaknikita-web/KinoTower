<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\{Country,Category,Film,User,Review,Rating,CategoryFilm};
class FilmController extends Controller {
 public function index(Request $request) { return view('admin.catalog', ['items'=>Film::query()->with(['country','categories'])->when($request->filled('country_id'),fn($q)=>$q->where('country_id',$request->country_id))->when($request->filled('category_id'),fn($q)=>$q->whereHas('categories',fn($c)=>$c->where('categories.id',$request->category_id)))->orderBy('id','desc')->paginate(15)->withQueryString(),'type'=>'films','heading'=>'Фильмы']+['countries'=>Country::orderBy('name')->get(),'categories'=>Category::orderBy('name')->get()]); }
 public function create() { return view('admin.catalog-form',['item'=>new Film,'type'=>'films']+['countries'=>Country::orderBy('name')->get(),'categories'=>Category::orderBy('name')->get()]); }
 public function store(Request $request) { Film::create($request->validate(['name'=>'required|string|max:150', 'country_id'=>'required|exists:countries,id','duration'=>'required|integer|min:1|max:65535','year_of_issue'=>'required|integer|min:1901|max:2155','age'=>'required|integer|min:0|max:255','link_img'=>'nullable|url|max:255','link_kinopoisk'=>'nullable|url|max:255','link_video'=>'required|url|max:255'])); return redirect()->route('admin.films.index')->with('status','Запись добавлена'); }
 public function edit(Film $film) { return view('admin.catalog-form',['item'=>$film,'type'=>'films']+['countries'=>Country::orderBy('name')->get(),'categories'=>Category::orderBy('name')->get()]); }
 public function update(Request $request,Film $film) { $data=$request->validate(['name'=>'required|string|max:150', 'country_id'=>'required|exists:countries,id','duration'=>'required|integer|min:1|max:65535','year_of_issue'=>'required|integer|min:1901|max:2155','age'=>'required|integer|min:0|max:255','link_img'=>'nullable|url|max:255','link_kinopoisk'=>'nullable|url|max:255','link_video'=>'required|url|max:255']);  $film->update($data); return redirect()->route('admin.films.index')->with('status','Запись изменена'); }
 public function destroy(Film $film) {  $film->delete(); return back()->with('status','Запись удалена'); }
 public function show(Film $film) { return view('admin.film-show',compact('film')); }
}