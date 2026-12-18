@extends('layouts.app')

@section('title', 'Catálogo de Cursos')

@section('content')
    <div class="top-bar">
        <h1>Catálogo de cursos</h1>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Nuevo curso</a>
    </div>

    @error('student_name')
        <div class="alert-error">Error al matricular: {{ $message }}</div>
    @enderror

    <table>
        <thead>
            <tr>
                <th>Curso</th>
                <th>Precio</th>
                <th>Temas</th>
                <th>Estado</th>
                <th>Matricular</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($courses as $course)
                <tr>
                    <td><strong>{{ $course->title }}</strong></td>
                    <td>{{ number_format($course->price, 2, ',', '.') }} €</td>
                    <td>
                        @forelse ($course->topics as $topic)
                            <span class="badge badge-topic">{{ $topic->name }}</span>
                        @empty
                            <span class="muted">Sin temas</span>
                        @endforelse
                    </td>
                    <td>
                        @if ($course->isHighDemand())
                            <span class="badge badge-high">Alta demanda</span>
                        @else
                            <span class="badge badge-normal">Normal</span>
                        @endif
                    </td>
                    <td>
                        <form class="inline-form" action="{{ route('courses.enroll', $course) }}" method="POST">
                            @csrf
                            <input type="text" name="student_name" placeholder="Nombre del alumno" value="{{ old('student_name') }}">
                            <button type="submit" class="btn btn-success">Matricular</button>
                        </form>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">Ver</a>
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning">Editar</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este curso y sus matrículas?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Borrar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="muted">No hay cursos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection