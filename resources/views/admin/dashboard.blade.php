@extends('admin.layout')
@section('content')
<section class="hero"><small> KINOTOWER STUDIO / 01</small><h1>Кино начинается здесь.</h1><p>Управляйте каталогом, зрителями и впечатлениями в одном пространстве.</p><a class="btn" href="{{ route('admin.films.index') }}">Открыть каталог →</a></section>
<div class="stats">
@foreach($counts as $label=>$count)
<article><small>{{ $label }}</small><strong>{{ $count }}</strong></article>
@endforeach
</div><div class="section-head"><h2>Последние фильмы</h2><a href="{{ route('admin.films.index') }}">Весь каталог →</a></div><div class="poster-grid">
@foreach(\App\Models\Film::latest()->take(6)->get() as $film)
<a class="movie" href="{{ route('admin.films.show',$film) }}"><img src="{{ $film->poster_url }}" alt="{{ $film->name }}" onerror="this.onerror=null;this.src='{{ $film->poster_fallback_url }}'"><strong>{{ $film->name }}</strong><small>{{ $film->year_of_issue }} · {{ $film->age }}+</small></a>
@endforeach
</div>
@endsection