@extends('admin.layout')
@section('content')
<h1>{{ $item->exists ? 'Редактирование' : 'Добавление' }}</h1><form enctype="multipart/form-data" method="POST" action="{{ $item->exists ? route('admin.'.$type.'.update',$item) : route('admin.'.$type.'.store') }}">@csrf @if($item->exists) @method('PUT') @endif
<label>Название<input name="name" required value="{{ old('name',$item->name) }}"></label>
@if($type==='categories')<label>Родительский жанр<select name="parent_id"><option value="">Нет</option>@foreach($parents as $c) @if($c->id!==$item->id)<option value="{{ $c->id }}" @selected(old('parent_id',$item->parent_id)==$c->id)>{{ $c->name }}</option>@endif @endforeach</select></label>@endif
@if($type==='films')<label>Страна<select name="country_id" required>@foreach($countries as $c)<option value="{{ $c->id }}" @selected(old('country_id',$item->country_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></label>@foreach(['duration'=>'Длительность (мин)','year_of_issue'=>'Год выпуска','age'=>'Возрастное ограничение','link_img'=>'Ссылка на постер','link_kinopoisk'=>'Ссылка на Кинопоиск','link_video'=>'Ссылка на видео'] as $key=>$label)<label>{{ $label }}<input name="{{ $key }}" value="{{ old($key,$item->$key) }}" @if(in_array($key,['duration','year_of_issue','age','link_video'])) required @endif></label>@endforeach @endif
@if($type==='films')
<label>Загрузить новый постер (JPG, PNG, WebP)<input type="file" name="poster" accept="image/jpeg,image/png,image/webp"></label>
<fieldset class="genre-picker"><legend>Жанры фильма</legend>
@php($chosen = old('category_ids', session()->hasOldInput() ? [] : ($item->exists ? $item->categories->modelKeys() : [])))
@foreach($categories as $category)
<label><input type="checkbox" name="category_ids[]" value="{{ $category->id }}" @checked(in_array($category->id,$chosen))> {{ $category->name }}</label>
@endforeach
</fieldset>
@endif
<button>Сохранить</button> <a href="{{ route('admin.'.$type.'.index') }}">Назад</a></form>
@endsection
