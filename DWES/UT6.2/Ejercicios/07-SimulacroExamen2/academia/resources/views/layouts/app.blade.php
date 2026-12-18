<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Academia de Cursos')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }
        header {
            background: #1e293b;
            color: #fff;
            padding: 1rem 1.5rem;
        }
        header .nav-container {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }
        header .brand {
            font-size: 1.2rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
        }
        nav a {
            color: #cbd5e1;
            text-decoration: none;
            margin-left: 1rem;
            font-weight: 500;
        }
        nav a:hover { color: #fff; }
        main {
            max-width: 1100px;
            margin: 2rem auto;
            padding: 0 1.25rem;
        }
        .card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        h1 { margin-top: 0; font-size: 1.6rem; color: #0f172a; }
        h2 { font-size: 1.2rem; color: #334155; margin-top: 1.5rem; }
        .alert-success {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 0.75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1.25rem;
        }
        .alert-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 0.75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1.25rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        th, td {
            padding: 0.75rem;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background: #f8fafc;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #475569;
        }
        .badge {
            display: inline-block;
            padding: 0.22rem 0.55rem;
            font-size: 0.8rem;
            border-radius: 999px;
            font-weight: 600;
            margin: 0.1rem 0.15rem 0.1rem 0;
        }
        .badge-topic { background: #e0e7ff; color: #3730a3; }
        .badge-high { background: #dcfce7; color: #166534; }
        .badge-normal { background: #e2e8f0; color: #475569; }
        .btn {
            display: inline-block;
            padding: 0.45rem 0.85rem;
            border-radius: 6px;
            font-size: 0.88rem;
            font-weight: 500;
            text-decoration: none;
            border: none;
            cursor: pointer;
            line-height: 1.2;
        }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-secondary { background: #64748b; color: #fff; }
        .btn-secondary:hover { background: #475569; }
        .btn-warning { background: #d97706; color: #fff; }
        .btn-warning:hover { background: #b45309; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-success { background: #059669; color: #fff; }
        .btn-success:hover { background: #047857; }
        .actions { display: flex; gap: 0.4rem; flex-wrap: wrap; align-items: center; }
        .inline-form { display: flex; gap: 0.35rem; align-items: center; }
        .inline-form input[type="text"] {
            padding: 0.38rem 0.55rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.85rem;
            width: 140px;
        }
        .form-group { margin-bottom: 1.1rem; }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.35rem;
            color: #334155;
        }
        .form-group input[type="text"],
        .form-group input[type="number"] {
            width: 100%;
            max-width: 420px;
            padding: 0.55rem 0.7rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.95rem;
        }
        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem 1.25rem;
            margin-top: 0.35rem;
        }
        .checkbox-group label {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-weight: 400;
            margin: 0;
            cursor: pointer;
        }
        .error-text {
            color: #dc2626;
            font-size: 0.85rem;
            margin-top: 0.3rem;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .muted { color: #64748b; }
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin: 1rem 0 1.25rem;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }
        .meta-label { font-size: 0.8rem; color: #64748b; text-transform: uppercase; }
        .meta-value { font-size: 1.05rem; font-weight: 600; margin-top: 0.2rem; }
    </style>
</head>
<body>
    <header>
        <div class="nav-container">
            <a class="brand" href="{{ route('courses.index') }}">Academia de Cursos</a>
            <nav>
                <a href="{{ route('courses.index') }}">Cursos</a>
                <a href="{{ route('courses.create') }}">Nuevo curso</a>
                <a href="{{ route('enrollments.index') }}">Matrículas</a>
            </nav>
        </div>
    </header>

    <main>
        @if (session('message'))
            <div class="alert-success">{{ session('message') }}</div>
        @endif

        <div class="card">
            @yield('content')
        </div>
    </main>
</body>
</html>