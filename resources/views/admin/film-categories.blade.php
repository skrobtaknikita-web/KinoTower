@extends('admin.layout')
@section('content')
<h1>Жанры: {{ $film->name }}</h1><form method="POST" action="{{ route('admin.films.categories.store',$film) }}">@csrf<select name="category_id" required>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select><button>Добавить жанр</button></form><table>@foreach($film->categories as $c)<tr><td>{{ $c->name }}</td><td><form method="POST" action="{{ route('admin.films.categories.destroy',[$film,$c]) }}">@csrf @method('DELETE')<button>Удалить связь</button></form></td></tr>@endforeach</table><a href="{{ route('admin.films.show',$film) }}">Назад к фильму</a>
@endsection
