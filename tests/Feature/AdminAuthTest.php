<?php
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
uses(RefreshDatabase::class);
test('guest cannot access dashboard', function () { $this->get('/admin')->assertRedirect(route('admin.login')); });
test('admin can login and logout', function () {
 $admin = Admin::factory()->create();
 $this->post('/admin/login', ['email'=>$admin->email,'password'=>'password'])->assertRedirect(route('admin.dashboard'));
 $this->assertAuthenticatedAs($admin, 'admin');
 $this->get('/admin')->assertOk();
 $this->post('/admin/logout')->assertRedirect(route('admin.login'));
 $this->assertGuest('admin');
});
test('wrong password is rejected', function () { $admin=Admin::factory()->create(); $this->post('/admin/login',['email'=>$admin->email,'password'=>'wrong'])->assertSessionHasErrors('email'); $this->assertGuest('admin'); });
