<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\{Country,Category,Film,User,Review,Rating,CategoryFilm};
class FilmController extends Controller {
 public function index(Request $request) { return view('admin.films', ['items'=>Film::query()->with(['country','categories'])->when($request->filled('q'),fn($q)=>$q->where('name','like','%'.$request->input('q').'%'))->when($request->filled('country_id'),fn($q)=>$q->where('country_id',$request->country_id))->when($request->filled('category_id'),fn($q)=>$q->whereHas('categories',fn($c)=>$c->where('categories.id',$request->category_id)))->orderBy('id','desc')->paginate(12)->withQueryString(),'type'=>'films','heading'=>'Фильмы']+['countries'=>Country::orderBy('name')->get(),'categories'=>Category::orderBy('name')->get()]); }
 public function create() { return view('admin.catalog-form',['item'=>new Film,'type'=>'films']+['countries'=>Country::orderBy('name')->get(),'categories'=>Category::orderBy('name')->get()]); }
 private function saveFilm(Request $request, Film $film) {
  $data=$request->validate([
   'name'=>'required|string|max:150','country_id'=>'required|exists:countries,id',
   'duration'=>'required|integer|min:1|max:65535','year_of_issue'=>'required|integer|min:1901|max:2155',
   'age'=>'required|integer|min:0|max:255','link_img'=>['nullable','string','max:255',function($attribute,$value,$fail){ if (!preg_match('~^/posters/[a-zA-Z0-9_.-]+$~D',$value) && !(filter_var($value,FILTER_VALIDATE_URL) && preg_match('~^https?://~i',$value))) $fail('Укажите URL или локальный путь /posters/имя.svg.'); }],
   'link_kinopoisk'=>'nullable|url|max:255','link_video'=>'required|url|max:255',
   'category_ids'=>'nullable|array','category_ids.*'=>['integer','distinct',Rule::exists('categories','id')->whereNull('deleted_at')],
   'poster'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
  ]);
  $ids=$data['category_ids']??[]; unset($data['category_ids'],$data['poster']);
  if($request->hasFile('poster')) { $file=$request->file('poster'); $name=\Illuminate\Support\Str::uuid().'.'.$file->extension(); $file->move(public_path('posters'),$name); $data['link_img']='/posters/'.$name; }
  \Illuminate\Support\Facades\DB::transaction(function() use($film,$data,$ids){$film->fill($data)->save(); $film->categories()->sync($ids);});
 }
 public function store(Request $request) { $this->saveFilm($request,new Film); return redirect()->route('admin.films.index')->with('status','Фильм добавлен'); }
 public function edit(Film $film) { return view('admin.catalog-form',['item'=>$film,'type'=>'films','countries'=>Country::orderBy('name')->get(),'categories'=>Category::orderBy('name')->get()]); }
 public function update(Request $request,Film $film) { $this->saveFilm($request,$film); return redirect()->route('admin.films.show',$film)->with('status','Фильм изменён'); }
 public function destroy(Film $film) {  $film->delete(); return back()->with('status','Запись удалена'); }
 public function show(Film $film) { return view('admin.film-show',compact('film')); }
}