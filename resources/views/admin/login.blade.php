@extends('admin.layout')
@section('title','Вход')
@section('content')
<section class="login"><small>ПАНЕЛЬ УПРАВЛЕНИЯ</small><h1>Вход в KinoTower</h1><p>Введите данные администратора.</p><form method="POST" action="{{ route('admin.authenticate') }}">@csrf<label>Email<input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"></label>@error('email')<p class="error">{{ $message }}</p>@enderror<label>Пароль<input id="password" type="password" name="password" required autocomplete="current-password"></label><button type="button" id="toggle" class="secondary">Показать пароль</button>@error('password')<p class="error">{{ $message }}</p>@enderror<button class="primary">Войти</button></form></section>
@endsection