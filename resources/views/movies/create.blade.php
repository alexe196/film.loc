@extends('layouts.app')

@section('title','Создать фильм')

@section('content')
    <h1>Создать фильм</h1>

    <form action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data" class="mt-3">
        @csrf
        <div class="mb-3">
            <label class="form-label">Название фильма</label>
            <input type="text" name="title" value="{{ old('title') }}" class="form-control">
            @error('title') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Жанры</label><br>
            @foreach($genres as $g)
                <label class="me-3">
                    <input type="checkbox" name="genres[]" value="{{ $g->id }}" @checked(in_array($g->id, old('genres',[])))>
                    {{ $g->name }}
                </label>
            @endforeach
            @error('genres') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Постер (опционально)</label>
            <input type="file" name="poster" class="form-control">
            @error('poster') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-success">Сохранить</button>
    </form>
@endsection
