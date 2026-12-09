<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>KinoTower Studio</title><link rel="stylesheet" href="{{ asset('css/admin.css') }}"></head>
<body><aside class="sidebar"><a class="brand" href="{{ route('admin.dashboard') }}"><span class="logo">▶</span> KINO<span>TOWER</span></a><small class="side-label">СТУДИЯ / УПРАВЛЕНИЕ</small><nav>
@foreach(['dashboard'=>['◈','Обзор'],'films.index'=>['▣','Фильмы'],'categories.index'=>['◫','Жанры'],'countries.index'=>['◎','Страны'],'users.index'=>['♙','Пользователи'],'reviews.index'=>['▤','Отзывы'],'ratings.index'=>['☆','Оценки']] as $r=>$entry)
<a class="{{ request()->routeIs('admin.'.explode('.',$r)[0].'*') ? 'active' : '' }}" href="{{ route('admin.'.$r) }}"><span>{{ $entry[0] }}</span>{{ $entry[1] }}</a>
@endforeach
</nav><div class="side-footer">● Локальная студия<br><small>Учебный проект · Laravel 12</small></div></aside><main><div class="topbar"><span>КИНОТЕАТР / АДМИНИСТРИРОВАНИЕ</span><a href="{{ route('admin.dashboard') }}">⌂ Главная</a></div>
@if(!request()->routeIs('admin.dashboard'))
@php($section = explode('.', request()->route()->getName())[1] ?? 'dashboard')
<div class="breadcrumbs"><a href="{{ route('admin.dashboard') }}">Главная</a><span> / </span><a href="{{ route('admin.'. $section .'.index') }}">К списку раздела</a></div>
@endif
@if(session('status'))
<div class="notice">{{ session('status') }}</div>
@endif
@if($errors->any())
<div class="errors">
@foreach($errors->all() as $error)
<p>{{ $error }}</p>
@endforeach
</div>
@endif
@yield('content')</main></body></html>