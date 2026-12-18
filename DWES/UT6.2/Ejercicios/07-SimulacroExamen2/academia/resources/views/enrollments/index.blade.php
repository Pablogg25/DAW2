@extends('layouts.app')

@section('title', 'Listado de Matrículas')

@section('content')
    <div class="top-bar">
        <h1>Matrículas registradas</h1>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Volver a cursos</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Curso</th>
                <th>Alumno</th>
                <th>Fecha de matrícula</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($enrollments as $enrollment)
                <tr>
                    <td><strong>{{ $enrollment->course->title }}</strong></td>
                    <td>{{ $enrollment->student_name }}</td>
                    <td>{{ $enrollment->enrolled_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="muted">Todavía no hay matrículas registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection