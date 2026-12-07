@extends('admin.layout')
@section('title','Вход')
@section('content')
<section class="login"><small>ПАНЕЛЬ УПРАВЛЕНИЯ</small><h1>Доступ к пользователям</h1><p>Введите пароль администратора для доступа к списку пользователей.</p><form method="POST" action="{{ route('admin.authenticate') }}">@csrf<label>Пароль<input id="password" type="password" name="password" required autocomplete="current-password"></label><button type="button" id="toggle" class="secondary">Показать пароль</button>@error('password')<p class="error">{{ $message }}</p>@enderror<button class="primary">Войти</button></form></section>
@endsection