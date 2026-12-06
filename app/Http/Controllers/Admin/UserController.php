<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\{Country,Category,Film,User,Review,Rating,CategoryFilm};
class UserController extends Controller {
 public function index(Request $request) { $users=User::with('gender')->when($request->boolean('deleted'),fn($q)=>$q->onlyTrashed())->latest()->paginate(15)->withQueryString(); return view('admin.users',compact('users')); }
 public function destroy(User $user) { $user->delete(); return back()->with('status','Пользователь удалён'); }
 public function restore(int $user) { User::onlyTrashed()->findOrFail($user)->restore(); return back()->with('status','Пользователь восстановлен'); }
}