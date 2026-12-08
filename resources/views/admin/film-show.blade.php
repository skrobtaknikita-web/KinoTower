@extends('admin.layout')
@section('content')
<a class="btn secondary-btn" href="{{ route('admin.films.index') }}">← К списку фильмов</a>
<h1>{{ $film->name }}</h1>
<article class="film-detail">
<img class="detail-poster" src="{{ $film->poster_url }}" alt="Постер" onerror="this.onerror=null;this.src='{{ asset('posters/fallback.svg') }}'">
<div>
<p>Страна: {{ $film->country?->name }}</p>
<p>Длительность: {{ $film->duration }} мин.</p>
<p>Год: {{ $film->year_of_issue }}</p>
<p>Возраст: {{ $film->age }}+</p>
<p>Жанры: {{ $film->categories->pluck('name')->join(', ') ?: 'Не указаны' }}</p>
@if($film->link_kinopoisk)
<p><a href="{{ $film->link_kinopoisk }}" target="_blank" rel="noopener">Кинопоиск</a></p>
@endif
<p><a href="{{ $film->link_video }}" target="_blank" rel="noopener">Видео / трейлер</a></p>
<a class="btn" href="{{ route('admin.films.edit',$film) }}">Изменить фильм и жанры</a>
<a class="btn secondary-btn" href="{{ route('admin.films.categories.index',$film) }}">Управление жанрами</a>
<a class="btn secondary-btn" href="{{ route('admin.reviews.index',['film_id'=>$film->id]) }}">Отзывы</a>
<a class="btn secondary-btn" href="{{ route('admin.ratings.index',['film_id'=>$film->id]) }}">Оценки</a>
</div></article>
@endsection
