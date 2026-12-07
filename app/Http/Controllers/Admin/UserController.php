<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\{Country,Category,Film,User,Review,Rating,CategoryFilm};
class UserController extends Controller {
 public function index(Request $request) { $users=User::with('gender')->when($request->boolean('deleted'),fn($q)=>$q->onlyTrashed())->latest()->paginate(15)->withQueryString(); return view('admin.users',compact('users')); }
 public function edit(User $user) { return view('admin.user-edit', ['user'=>$user, 'genders'=>\App\Models\Gender::orderBy('name')->get()]); }
 public function update(Request $request, User $user) {
  $data = $request->validate(['fio'=>'required|string|max:150','birthday'=>'nullable|date|before_or_equal:today','gender_id'=>'required|exists:genders,id','email'=>['required','email','max:50',Rule::unique('users','email')->ignore($user->id)],'password'=>'nullable|string|min:8|max:255|confirmed']);
  if (empty($data['password'])) unset($data['password']);
  $user->update($data);
  return redirect()->route('admin.users.index')->with('status','Пользователь изменён');
 }
 public function destroy(User $user) { $user->delete(); return back()->with('status','Пользователь удалён'); }
 public function restore(int $user) { User::onlyTrashed()->findOrFail($user)->restore(); return back()->with('status','Пользователь восстановлен'); }
}