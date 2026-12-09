@extends('admin.layout')
@section('content')
<div class="section-head"><div><small>КАТАЛОГ / ФИЛЬМЫ</small><h1>Фильмы</h1></div><a class="btn" href="{{ route('admin.films.create') }}">+ Добавить фильм</a></div>
<form class="filters" method="GET"><input name="q" placeholder="Поиск фильма" value="{{ request('q') }}"><select name="country_id"><option value="">Все страны</option>
@foreach($countries as $c)
<option value="{{ $c->id }}" @selected(request('country_id')==$c->id)>{{ $c->name }}</option>
@endforeach
</select><select name="category_id"><option value="">Все жанры</option>
@foreach($categories as $c)
<option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>{{ $c->name }}</option>
@endforeach
</select><button>Найти</button><a href="{{ route('admin.films.index') }}">Сбросить</a></form><p>Найдено: {{ $items->total() }}</p><div class="poster-grid catalog-grid">
@forelse($items as $film)
<article class="movie"><a href="{{ route('admin.films.show',$film) }}"><img src="{{ $film->poster_url }}" alt="{{ $film->name }}" onerror="this.onerror=null;this.src='{{ $film->poster_fallback_url }}'"></a><div class="movie-body"><small>{{ $film->year_of_issue }} · {{ $film->country?->name }} · {{ $film->age }}+</small><h3><a href="{{ route('admin.films.show',$film) }}">{{ $film->name }}</a></h3><p>{{ $film->categories->pluck('name')->join(' / ') ?: 'Без жанра' }}</p><div class="actions"><a href="{{ route('admin.films.edit',$film) }}">Изменить</a><form method="POST" action="{{ route('admin.films.destroy',$film) }}" onsubmit="return confirm('Удалить фильм?')">@csrf @method('DELETE')<button class="danger">Удалить</button></form></div></div></article>
@empty
<p>Фильмы не найдены.</p>
@endforelse
</div>{{ $items->links('pagination::simple-bootstrap-4') }}
@endsection