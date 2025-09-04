@extends('layouts.app')

@section('title','Создать жанр')

@section('content')
    <h1>Создать жанр</h1>

    <form action="{{ route('genres.store') }}" method="POST" class="mt-3">
        @csrf
        <div class="mb-3">
            <label class="form-label">Название жанра</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control">
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <button class="btn btn-success">Сохранить</button>
    </form>
@endsection
