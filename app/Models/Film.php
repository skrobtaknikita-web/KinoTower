<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
class Film extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['name', 'country_id', 'duration', 'year_of_issue', 'age', 'link_img', 'link_kinopoisk', 'link_video'];
    public function getPosterUrlAttribute(): string {
        $path=$this->link_img;
        if ($path && preg_match('~^https?://~i',$path)) return $path;
        if ($path && str_starts_with($path,'/posters/') && is_file(public_path(ltrim($path,'/')))) return asset(ltrim($path,'/'));
        return asset('posters/fallback.svg');
    }
    public function country() { return $this->belongsTo(Country::class); }
    public function categories() { return $this->belongsToMany(Category::class, 'category_films'); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function ratings() { return $this->hasMany(Rating::class); }
}
