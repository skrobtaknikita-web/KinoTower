<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
class User extends Authenticatable {
    use HasFactory, SoftDeletes, \Laravel\Sanctum\HasApiTokens;
    protected $fillable = ['fio', 'birthday', 'gender_id', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['password' => 'hashed', 'birthday' => 'date']; }
    public function gender() { return $this->belongsTo(Gender::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function ratings() { return $this->hasMany(Rating::class); }
}
