@extends('admin.layout')
@section('title','Главная')
@section('content')
<small>АДМИНИСТРИРОВАНИЕ / ОБЗОР</small><h1>Панель управления</h1><p>Добро пожаловать, {{ auth('admin')->user()->name }}.</p><div class="stats">@foreach($counts as $label => $count)<article><small>{{ $label }}</small><strong>{{ $count }}</strong></article>@endforeach</div><article><h2>KinoTower</h2><p>Обзор данных онлайн-кинотеатра. Вы вошли как администратор.</p></article>
@endsection