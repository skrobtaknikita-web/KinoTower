<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
class Rating extends Model {
    use HasFactory;
    protected $fillable = ['film_id', 'user_id', 'ball'];
    public function film() { return $this->belongsTo(Film::class); }
    public function user() { return $this->belongsTo(User::class); }
}
