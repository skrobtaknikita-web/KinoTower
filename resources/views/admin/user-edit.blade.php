@extends('admin.layout')
@section('title','Изменение пользователя')
@section('content')
<h1>Изменение пользователя</h1>
<form method="POST" action="{{ route('admin.users.update',$user) }}">
@csrf @method('PUT')
<label>ФИО<input name="fio" required maxlength="150" value="{{ old('fio',$user->fio) }}"></label>
<label>Email<input type="email" name="email" required maxlength="50" value="{{ old('email',$user->email) }}"></label>
<label>Дата рождения<input type="date" name="birthday" value="{{ old('birthday',$user->birthday?->format('Y-m-d')) }}"></label>
<label>Пол<select name="gender_id" required>@foreach($genders as $gender)<option value="{{ $gender->id }}" @selected(old('gender_id',$user->gender_id)==$gender->id)>{{ $gender->name }}</option>@endforeach</select></label>
<label>Новый пароль (оставьте пустым, чтобы не менять)<input type="password" name="password" minlength="8" autocomplete="new-password"></label>
<label>Подтверждение пароля<input type="password" name="password_confirmation" autocomplete="new-password"></label>
<button type="submit">Сохранить</button> <a href="{{ route('admin.users.index') }}">Отмена</a>
</form>
@endsection
