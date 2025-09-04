@extends('layouts.app')

@section('title','Редактировать жанр')

@section('content')
    <h1>Редактировать жанр</h1>

    <form action="{{ route('genres.update',$genre) }}" method="POST" class="mt-3">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Название жанра</label>
            <input type="text" name="name" value="{{ old('name',$genre->name) }}" class="form-control">
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <button class="btn btn-primary">Обновить</button>
    </form>
@endsection
