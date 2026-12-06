<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller {
 public function index() { return Auth::guard('admin')->check() ? redirect()->route('admin.dashboard') : view('admin.login'); }
 public function login(Request $request) {
 $credentials = $request->validate(['email' => ['required','email'], 'password' => ['required','string']]);
 if (!Auth::guard('admin')->attempt($credentials)) { return back()->withErrors(['email' => 'Неверный email или пароль.'])->onlyInput('email'); }
 $request->session()->regenerate();
 return redirect()->route('admin.dashboard');
 }
 public function logout(Request $request) {
 Auth::guard('admin')->logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
 return redirect()->route('admin.login');
 }
}
