@extends('layouts.app')

@section('title','Редактировать фильм')

@section('content')
    <h1>Редактировать фильм</h1>

    <form action="{{ route('movies.update',$movie) }}" method="POST" enctype="multipart/form-data" class="mt-3">
        @csrf @method('PUT')

        <div class="mb-3">
            <label class="form-label">Название фильма</label>
            <input type="text" name="title" value="{{ old('title',$movie->title) }}" class="form-control">
            @error('title') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Жанры</label><br>
            @foreach($genres as $g)
                <label class="me-3">
                    <input type="checkbox" name="genres[]" value="{{ $g->id }}"
                        @checked(in_array($g->id, old('genres',$movie->genres->pluck('id')->toArray())))>
                    {{ $g->name }}
                </label>
            @endforeach
            @error('genres') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Постер (опционально)</label><br>
            <img src="{{ $movie->poster_url }}" width="120" class="mb-2"><br>
            <input type="file" name="poster" class="form-control">
            @error('poster') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary">Обновить</button>
    </form>
@endsection
