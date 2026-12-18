@extends('layouts.app')

@section('title', 'Nuevo Curso')

@section('content')
    <h1>Nuevo curso</h1>

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="title">Título</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Ej. Laravel Avanzado">
            @error('title')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="price">Precio (€)</label>
            <input type="number" id="price" name="price" step="0.01" value="{{ old('price') }}" placeholder="Ej. 99.90">
            @error('price')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Temas</label>
            <div class="checkbox-group">
                @foreach ($topics as $topic)
                    <label>
                        <input
                            type="checkbox"
                            name="topics[]"
                            value="{{ $topic->id }}"
                            @checked(in_array($topic->id, old('topics', [])))
                        >
                        {{ $topic->name }}
                    </label>
                @endforeach
            </div>
            @error('topics')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Guardar curso</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
@endsection