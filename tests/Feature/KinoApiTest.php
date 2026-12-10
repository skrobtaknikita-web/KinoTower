<?php

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;

beforeEach(function () {
    $this->g = Gender::create(['name' => 'Male']);
    $this->c = Country::create(['name' => 'Kazakhstan']);
    $this->cat = Category::create(['name' => 'Drama']);
    $this->f = Film::create(['name' => 'Test Film', 'country_id' => $this->c->id, 'duration' => 100, 'year_of_issue' => 2020, 'age' => 12, 'link_video' => 'https://example.com/video']);
    $this->f->categories()->attach($this->cat->id);
    $this->data = ['fio' => 'Test User', 'email' => 'test@example.com', 'birthday' => '2000-01-01', 'gender_id' => $this->g->id, 'password' => 'secret123'];
    $this->u = User::create($this->data);
    $this->token = $this->u->createToken('test')->plainTextToken;
    $this->base = '/api/v1';
    $this->path = $this->base.'/users/'.$this->u->id;
});
it('lists films with filters and pagination', function () {
    $this->getJson($this->base.'/films?size=1&sortBy=rating&sortDir=desc&search=Test&category='.$this->cat->id.'&country='.$this->c->id)->assertOk()->assertJsonPath('total', 1)->assertJsonPath('films.0.id', $this->f->id);
});
it('gets film and missing film', function () {
    $this->getJson($this->base.'/films/'.$this->f->id)->assertOk()->assertJsonPath('name', 'Test Film');
    $this->getJson($this->base.'/films/99999')->assertNotFound()->assertJsonPath('message', 'Film not found');
});
it('lists categories', function () {
    $this->getJson($this->base.'/categories')->assertOk()->assertJsonPath('categories.0.filmCount', 1);
});
it('lists countries', function () {
    $this->getJson($this->base.'/countries')->assertOk()->assertJsonPath('countries.0.filmCount', 1);
});
it('lists genders', function () {
    $this->getJson($this->base.'/genders')->assertOk()->assertJsonPath('genders.0.name', 'Male');
});
it('lists approved film reviews only', function () {
    foreach ([0, 1] as $a) {
        Review::create(['film_id' => $this->f->id, 'user_id' => $this->u->id, 'message' => 'Good film', 'is_approved' => $a]);
    } $this->getJson($this->base.'/films/'.$this->f->id.'/reviews')->assertOk()->assertJsonCount(1, 'reviews');
});
it('registers user', function () {
    $this->postJson($this->base.'/auth/signup', array_replace($this->data, ['email' => 'new@example.com']))->assertCreated()->assertJsonStructure(['status', 'token', 'id', 'fio']);
});
it('signs in and rejects wrong password', function () {
    $this->postJson($this->base.'/auth/signin', ['email' => $this->u->email, 'password' => 'secret123'])->assertOk()->assertJsonStructure(['token']);
    $this->postJson($this->base.'/auth/signin', ['email' => $this->u->email, 'password' => 'wrong123'])->assertUnauthorized();
});
it('signs out', function () {
    $this->withToken($this->token)->postJson($this->base.'/auth/signout')->assertOk();
    expect($this->u->tokens()->count())->toBe(0);
});
it('gets profile', function () {
    $this->withToken($this->token)->getJson($this->path)->assertOk()->assertJsonPath('fio', 'Test User');
});
it('updates profile', function () {
    $this->withToken($this->token)->putJson($this->base.'/users', array_replace($this->data, ['fio' => 'Updated User']))->assertOk();
    expect($this->u->fresh()->fio)->toBe('Updated User');
});
it('deletes account', function () {
    $this->withToken($this->token)->deleteJson($this->base.'/users')->assertNoContent();
    $this->assertSoftDeleted('users', ['id' => $this->u->id]);
});
it('creates review', function () {
    $this->withToken($this->token)->postJson($this->path.'/reviews', ['film_id' => $this->f->id, 'message' => 'Good film'])->assertCreated()->assertJsonPath('is_approved', 0);
});
it('lists user reviews', function () {
    Review::create(['film_id' => $this->f->id, 'user_id' => $this->u->id, 'message' => 'Good film']);
    $this->withToken($this->token)->getJson($this->path.'/reviews')->assertOk()->assertJsonCount(1, 'reviews');
});
it('deletes review', function () {
    $x = Review::create(['film_id' => $this->f->id, 'user_id' => $this->u->id, 'message' => 'Good film']);
    $this->withToken($this->token)->deleteJson($this->path.'/reviews/'.$x->id)->assertNoContent();
    $this->assertSoftDeleted('reviews', ['id' => $x->id]);
});
it('creates rating and rejects duplicate', function () {
    $v = ['film_id' => $this->f->id, 'ball' => 5];
    $this->withToken($this->token)->postJson($this->path.'/ratings', $v)->assertCreated()->assertJsonPath('score', 5);
    $this->postJson($this->path.'/ratings', $v)->assertUnauthorized()->assertJsonPath('message', 'Score exist');
});
it('lists user ratings', function () {
    Rating::create(['film_id' => $this->f->id, 'user_id' => $this->u->id, 'ball' => 5]);
    $this->withToken($this->token)->getJson($this->path.'/ratings')->assertOk()->assertJsonCount(1, 'ratings');
});
it('deletes rating', function () {
    $x = Rating::create(['film_id' => $this->f->id, 'user_id' => $this->u->id, 'ball' => 5]);
    $this->withToken($this->token)->deleteJson($this->path.'/ratings/'.$x->id)->assertNoContent();
    $this->assertDatabaseMissing('ratings', ['id' => $x->id]);
});
it('rejects guests', function () {
    $this->getJson($this->path)->assertUnauthorized();
});
it('rejects invalid rating', function () {
    $this->withToken($this->token)->postJson($this->path.'/ratings', ['film_id' => $this->f->id, 'ball' => 6])->assertUnprocessable();
});

it('rejects changes to another user reviews', function () {
    $other = User::create(array_replace($this->data, ['email' => 'other@example.com']));
    $this->withToken($this->token)->postJson($this->base.'/users/'.$other->id.'/reviews', [
        'film_id' => $this->f->id,
        'message' => 'Good film',
    ])->assertForbidden();
});

it('returns not found for missing review and rating', function () {
    $this->withToken($this->token)->deleteJson($this->path.'/reviews/99999')
        ->assertNotFound()->assertJsonPath('message', 'Review not found');
    $this->deleteJson($this->path.'/ratings/99999')
        ->assertNotFound()->assertJsonPath('message', 'Rating not found');
});
