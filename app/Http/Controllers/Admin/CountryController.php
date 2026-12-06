<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\{Country,Category,Film,User,Review,Rating,CategoryFilm};
class CountryController extends Controller {
 public function index(Request $request) { return view('admin.catalog', ['items'=>Country::query()->orderBy('id','desc')->paginate(15)->withQueryString(),'type'=>'countries','heading'=>'Страны']+[]); }
 public function create() { return view('admin.catalog-form',['item'=>new Country,'type'=>'countries']+[]); }
 public function store(Request $request) { Country::create($request->validate(['name'=>'required|string|max:50'])); return redirect()->route('admin.countries.index')->with('status','Запись добавлена'); }
 public function edit(Country $country) { return view('admin.catalog-form',['item'=>$country,'type'=>'countries']+[]); }
 public function update(Request $request,Country $country) { $data=$request->validate(['name'=>'required|string|max:50']);  $country->update($data); return redirect()->route('admin.countries.index')->with('status','Запись изменена'); }
 public function destroy(Country $country) { if ($country->films()->withTrashed()->exists()) return back()->withErrors(['delete'=>'Страна используется фильмами.']); $country->delete(); return back()->with('status','Запись удалена'); }
 
}