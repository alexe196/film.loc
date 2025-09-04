@extends('layouts.app')

@section('title','Фильмы')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>Фильмы</h1>
        <a href="{{ route('movies.create') }}" class="btn btn-primary">+ Добавить фильм</a>
    </div>

    <table class="table table-bordered align-middle">
        <thead>
        <tr>
            <th>ID</th><th>Название</th><th>Статус</th><th>Жанры</th><th>Постер</th><th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @foreach($movies as $movie)
            <tr>
                <td>{{ $movie->id }}</td>
                <td>{{ $movie->title }}</td>
                <td>
                    @if($movie->status === 'published')
                        <span class="badge bg-success">Опубликован</span>
                    @else
                        <span class="badge bg-secondary">Черновик</span>
                    @endif
                </td>
                <td>
                    @foreach($movie->genres as $g)
                        <span class="badge bg-info">{{ $g->name }}</span>
                    @endforeach
                </td>
                <td>
                    <img src="{{ $movie->poster_url }}" width="60">
                </td>
                <td>
                    <a href="{{ route('movies.edit',$movie) }}" class="btn btn-sm btn-warning">Редактировать</a>
                    <form action="{{ route('movies.destroy',$movie) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Удалить фильм?')">Удалить</button>
                    </form>
                    @if($movie->status !== 'published')
                        <form action="{{ route('movies.publish',$movie) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-success">Опубликовать</button>
                        </form>
                    @else
                        <form action="{{ route('movies.onPublish',$movie) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-secondary">Добавить в черновик</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $movies->links() }}
@endsection
