<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\{Country,Category,Film,User,Review,Rating,CategoryFilm};
class CategoryController extends Controller {
 public function index(Request $request) { return view('admin.catalog', ['items'=>Category::query()->with('parent')->orderBy('id','desc')->paginate(15)->withQueryString(),'type'=>'categories','heading'=>'Жанры']+['parents'=>Category::orderBy('name')->get()]); }
 public function create() { return view('admin.catalog-form',['item'=>new Category,'type'=>'categories']+['parents'=>Category::orderBy('name')->get()]); }
 public function store(Request $request) { Category::create($request->validate(['name'=>'required|string|max:150', 'parent_id'=>['nullable',Rule::exists('categories','id')->whereNull('deleted_at')]])); return redirect()->route('admin.categories.index')->with('status','Запись добавлена'); }
 public function edit(Category $category) { return view('admin.catalog-form',['item'=>$category,'type'=>'categories']+['parents'=>Category::orderBy('name')->get()]); }
 public function update(Request $request,Category $category) { $data=$request->validate(['name'=>'required|string|max:150', 'parent_id'=>['nullable',Rule::exists('categories','id')->whereNull('deleted_at')]]); if ($request->filled('parent_id')) { $parent=Category::find($request->parent_id); $seen=[]; while ($parent) { if ($parent->id === $category->id || isset($seen[$parent->id])) return back()->withErrors(['parent_id'=>'Циклическая связь запрещена.'])->withInput(); $seen[$parent->id]=true; $parent=$parent->parent; } } $category->update($data); return redirect()->route('admin.categories.index')->with('status','Запись изменена'); }
 public function destroy(Category $category) { if ($category->children()->exists()) return back()->withErrors(['delete'=>'Сначала удалите поджанры.']); $category->delete(); return back()->with('status','Запись удалена'); }
 
}