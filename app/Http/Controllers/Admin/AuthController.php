<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller {
 public function index() { return Auth::guard('admin')->check() ? redirect()->route('admin.users.index') : view('admin.login'); }
 public function login(Request $request) {
 $credentials = $request->validate(['password' => ['required','string']]);
 if (!Auth::guard('admin')->attempt(['email' => config('auth.admin_email'), 'password' => $credentials['password']])) { return back()->withErrors(['password' => 'Неверный пароль.']); }
 $request->session()->regenerate();
 return redirect()->route('admin.users.index');
 }
 public function logout(Request $request) {
 Auth::guard('admin')->logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
 return redirect()->route('admin.dashboard');
 }
}
