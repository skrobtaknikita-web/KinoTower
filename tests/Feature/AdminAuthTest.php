<?php
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
uses(RefreshDatabase::class);
test('guest can access dashboard and users without login', function () {
 $this->get('/admin')->assertOk();
 $this->get('/admin/users')->assertOk();
 $this->get('/admin/login')->assertRedirect(route('admin.dashboard'));
});
test('guest can edit delete and restore users locally', function () {
 $user = User::factory()->create();
 $this->get(route('admin.users.edit',$user))->assertOk();
 $this->put(route('admin.users.update',$user),['fio'=>'Test User','email'=>$user->email,'gender_id'=>$user->gender_id])->assertRedirect(route('admin.users.index'));
 $this->assertDatabaseHas('users',['id'=>$user->id,'fio'=>'Test User']);
 $this->delete(route('admin.users.destroy',$user))->assertRedirect();
 $this->assertSoftDeleted($user);
 $this->patch(route('admin.users.restore',$user))->assertRedirect();
 $this->assertNotSoftDeleted($user);
});
