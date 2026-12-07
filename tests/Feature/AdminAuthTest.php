<?php
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
uses(RefreshDatabase::class);
test('guest can access dashboard but not users', function () {
 $this->get('/admin')->assertOk();
 $this->get('/admin/users')->assertRedirect(route('admin.login'));
 $this->delete('/admin/users/1')->assertRedirect(route('admin.login'));
 $this->patch('/admin/users/1/restore')->assertRedirect(route('admin.login'));
});
test('password unlocks users and logout locks them', function () {
 $admin = Admin::factory()->create(['email'=>config('auth.admin_email')]);
 $this->post('/admin/login', ['password'=>'password'])->assertRedirect(route('admin.users.index'));
 $this->assertAuthenticatedAs($admin, 'admin');
 $this->get('/admin/users')->assertOk();
 $this->post('/admin/logout')->assertRedirect(route('admin.dashboard'));
 $this->assertGuest('admin');
});
test('wrong password is rejected', function () {
 Admin::factory()->create(['email'=>config('auth.admin_email')]);
 $this->post('/admin/login',['password'=>'wrong'])->assertSessionHasErrors('password');
 $this->assertGuest('admin');
});
