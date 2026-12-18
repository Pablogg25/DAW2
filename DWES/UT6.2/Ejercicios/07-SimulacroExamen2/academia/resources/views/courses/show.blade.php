@extends('layouts.app')

@section('title', $course->title)

@section('content')
    <div class="top-bar">
        <h1>{{ $course->title }}</h1>
        <div class="actions">
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning">Editar</a>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Volver al listado</a>
        </div>
    </div>

    <div class="meta-grid">
        <div>
            <div class="meta-label">Referencia</div>
            <div class="meta-value">#{{ $course->referencia }}</div>
        </div>
        <div>
            <div class="meta-label">Precio</div>
            <div class="meta-value">{{ number_format($course->price, 2, ',', '.') }} €</div>
        </div>
        <div>
            <div class="meta-label">Estado</div>
            <div class="meta-value">
                @if ($course->isHighDemand())
                    <span class="badge badge-high">Alta demanda</span>
                @else
                    <span class="badge badge-normal">Normal</span>
                @endif
            </div>
        </div>
    </div>

    <h2>Temas</h2>
    <p>
        @forelse ($course->topics as $topic)
            <span class="badge badge-topic">{{ $topic->name }}</span>
        @empty
            <span class="muted">Este curso todavía no tiene temas asignados.</span>
        @endforelse
    </p>

    <h2>Matrículas ({{ $course->enrollments->count() }})</h2>
    <table>
        <thead>
            <tr>
                <th>Alumno</th>
                <th>Fecha de matrícula</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($course->enrollments as $enrollment)
                <tr>
                    <td>{{ $enrollment->student_name }}</td>
                    <td>{{ $enrollment->enrolled_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="muted">Todavía no hay matrículas en este curso.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection