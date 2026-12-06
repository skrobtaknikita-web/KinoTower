@extends('admin.layout')
@section('content')
<h1>{{ $film->name }}</h1>@foreach(['country'=>'Страна','duration'=>'Длительность','year_of_issue'=>'Год','age'=>'Возраст','link_img'=>'Постер','link_kinopoisk'=>'Кинопоиск','link_video'=>'Видео'] as $key=>$label)<p>{{ $label }}: {{ $key==='country' ? $film->country?->name : $film->$key }}</p>@endforeach<p>Жанры: {{ $film->categories->pluck('name')->join(', ') }}</p><a href="{{ route('admin.films.categories.index',$film) }}">Управление жанрами</a> · <a href="{{ route('admin.reviews.index',['film_id'=>$film->id]) }}">Отзывы</a> · <a href="{{ route('admin.ratings.index',['film_id'=>$film->id]) }}">Оценки</a> · <a href="{{ route('admin.films.edit',$film) }}">Изменить</a>
@endsection
