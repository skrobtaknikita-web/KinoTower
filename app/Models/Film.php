<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
class Film extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['name', 'country_id', 'duration', 'year_of_issue', 'age', 'link_img', 'link_kinopoisk', 'link_video'];
    public function getPosterUrlAttribute(): string {
        $path = trim((string) $this->link_img);
        $local = ltrim($path, '/');
        if (preg_match('~^posters/([0-9]+)\.svg$~D', $local, $m)) {
            $jpg = public_path('posters/'.$m[1].'.jpg');
            if (is_file($jpg)) return 'data:image/jpeg;base64,'.base64_encode(file_get_contents($jpg));
        }
        if (preg_match('~^posters/[a-zA-Z0-9_.-]+$~D', $local) && is_file(public_path($local))) {
            return 'data:image/'.(str_ends_with($local, '.svg') ? 'svg+xml' : (mime_content_type(public_path($local)) === 'image/png' ? 'png' : (str_ends_with($local, '.webp') ? 'webp' : 'jpeg'))).';base64,'.base64_encode(file_get_contents(public_path($local)));
        }
        $films = json_decode(file_get_contents(database_path('seeders/films.json')), true) ?? [];
        foreach ($films as $i => $entry) {
            if ($entry[0] === $this->name) {
                $file = public_path('posters/'.($i+1).'.svg');
                if (is_file($file)) return 'data:image/svg+xml;base64,'.base64_encode(file_get_contents($file));
            }
        }
        if (preg_match('~^https?://~i', $path)) return $path;
        return $this->poster_fallback_url;

    }
    public function getPosterFallbackUrlAttribute(): string {
        return 'data:image/svg+xml;base64,'.base64_encode(file_get_contents(public_path('posters/fallback.svg')));
    }
    public function country() { return $this->belongsTo(Country::class); }
    public function categories() { return $this->belongsToMany(Category::class, 'category_films'); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function ratings() { return $this->hasMany(Rating::class); }
}
