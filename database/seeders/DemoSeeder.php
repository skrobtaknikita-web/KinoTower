<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{Gender,Country,Category,User,Film,Review,Rating};
class DemoSeeder extends Seeder {
 public function run(): void {
  $genders=Gender::pluck('id')->all();
  $names=['Александр Иванов','Мария Смирнова','Даниил Ким','Анна Петрова','Артём Волков','Алина Соколова','Никита Орлов','София Попова','Максим Лебедев','Диана Кузнецова'];
  $messages=['Отличная атмосфера и интересный сюжет.','Хорошая актёрская игра, рекомендую.','Запоминающийся фильм, хочется пересмотреть.','Интересная история и прекрасная музыка.'];
  $films=json_decode(file_get_contents(__DIR__.'/films.json'),true,512,JSON_THROW_ON_ERROR);
  foreach($films as $i=>[$name,$country,$genre,$year,$duration,$age]) {
   $c=Country::firstOrCreate(['name'=>$country]); $g=Category::firstOrCreate(['name'=>$genre]);
   $film=Film::withTrashed()->firstOrCreate(['name'=>$name],['country_id'=>$c->id,'duration'=>$duration,'year_of_issue'=>$year,'age'=>$age,'link_img'=>'/posters/'.($i+1).'.svg','link_video'=>'https://www.youtube.com/results?search_query='.rawurlencode($name.' trailer')]);
   $film->categories()->syncWithoutDetaching([$g->id]);
   $user=User::withTrashed()->firstOrCreate(['email'=>'demo'.($i+1).'@example.test'],['fio'=>$names[$i%10],'gender_id'=>$genders[$i%count($genders)],'birthday'=>'2000-01-01','password'=>\Illuminate\Support\Str::random(32)]);
   Review::withTrashed()->firstOrCreate(['film_id'=>$film->id,'user_id'=>$user->id],['message'=>$messages[$i%4],'is_approved'=>$i%2]);
   Rating::firstOrCreate(['film_id'=>$film->id,'user_id'=>$user->id],['ball'=>7+$i%4]);
  }
 }
}
