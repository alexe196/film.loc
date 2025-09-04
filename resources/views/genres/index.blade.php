@extends('layouts.app')

@section('title','Жанры')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>Жанры</h1>
        <a href="{{ route('genres.create') }}" class="btn btn-primary">+ Добавить жанр</a>
    </div>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th><th>Название</th><th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @foreach($genres as $genre)
            <tr>
                <td>{{ $genre->id }}</td>
                <td>{{ $genre->name }}</td>
                <td>
                    <a href="{{ route('genres.edit',$genre) }}" class="btn btn-sm btn-warning">Редактировать</a>
                    <form action="{{ route('genres.destroy',$genre) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Удалить жанр?')">Удалить</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $genres->links() }}
@endsection
