<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{Gender,Country,Category,User,Film,Review,Rating};
class DemoSeeder extends Seeder {
 public function run(): void {
  $genders=Gender::pluck('id')->all();
  $countries=Country::pluck('id')->all();
  $categories=Category::pluck('id')->all();
  for($i=1;$i<=20;$i++) {
   $user=User::withTrashed()->firstOrCreate(['email'=>"demo$i@example.test"],['fio'=>"Тестовый пользователь $i",'gender_id'=>$genders[($i-1)%count($genders)],'birthday'=>'2000-01-01','password'=>\Illuminate\Support\Str::random(32)]);
   if($i<=18){
    $film=Film::withTrashed()->firstOrCreate(['name'=>"Учебный фильм $i"],['country_id'=>$countries[($i-1)%count($countries)],'duration'=>90+$i,'year_of_issue'=>2020+$i%6,'age'=>12,'link_video'=>'https://example.com/demo']);
    $film->categories()->syncWithoutDetaching([$categories[($i-1)%count($categories)]]);
    Review::withTrashed()->firstOrCreate(['film_id'=>$film->id,'user_id'=>$user->id],['message'=>"Демонстрационный отзыв $i",'is_approved'=>$i%2]);
    Rating::firstOrCreate(['film_id'=>$film->id,'user_id'=>$user->id],['ball'=>5+$i%6]);
   }
  }
 }
}
