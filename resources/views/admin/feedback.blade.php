@extends('admin.layout')
@section('content')
@if(request('film_id') && $films->contains('id',request('film_id')))
<a class="btn secondary-btn" href="{{ route('admin.films.show',request('film_id')) }}">← Назад к фильму</a>
@endif
<a href="{{ route('admin.'.$type.'.index') }}">Все записи</a>
<h1>{{ $type==='reviews'?'Отзывы':'Оценки' }}</h1><form method="GET"><select name="film_id"><option value="">Все фильмы</option>@foreach($films as $f)<option value="{{ $f->id }}" @selected(request('film_id')==$f->id)>{{ $f->name }}</option>@endforeach</select><button>Фильтровать</button></form><table><tr><th>Фильм</th><th>Пользователь</th><th>Содержание</th><th>Действия</th></tr>@forelse($items as $item)<tr><td>{{ $item->film?->name }}</td><td>{{ $item->user?->fio ?? 'Удалённый пользователь' }}</td><td>@if($type==='reviews'){{ $item->message }} ({{ $item->is_approved?'Одобрен':'Ожидает' }})
@else{{ $item->ball }}@endif</td><td>@if($type==='reviews' && !$item->is_approved)<form method="POST" action="{{ route('admin.reviews.approved',$item) }}">@csrf @method('PATCH')<button>Одобрить</button></form>@endif<form method="POST" action="{{ route('admin.'.$type.'.destroy',$item) }}">@csrf @method('DELETE')<button>Удалить</button></form></td></tr>@empty<tr><td colspan="4">Нет записей</td></tr>@endforelse</table>{{ $items->links('pagination::simple-bootstrap-4') }}
@endsection
