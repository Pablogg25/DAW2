# Simulacro de examen — UT06 Laravel 13: Academia de Cursos

> **Duración orientativa:** 75–85 minutos
> **Entorno:** PHP 8.3+, Composer 2, Laravel 13, MySQL 8 / MariaDB, MySQL Workbench
> **Objetivo:** Desarrollar una aplicación web de gestión de cursos, temas y matrículas combinando tablas importadas (**Database First**) y tablas creadas con migraciones (**Code First**).

---

## ⚠️ Reglas importantes

1. **No modifiques ninguna plantilla Blade** de `resources/views/`. Funcionan como el *contrato* entre la interfaz y tu backend (marcan los nombres exactos de variables, rutas y campos `name`).
2. **Prohibido ejecutar `php artisan migrate:fresh`** (ni `db:wipe`). Esos comandos destruyen las tablas importadas desde `academia_examen.sql`. Si necesitas deshacer una migración propia, utiliza `php artisan migrate:rollback --step=N`.
3. **Usa Eloquent** para los *seeders* y las operaciones de la tabla pivote (no uses `DB::table()->insert()` para rellenar relaciones ni seeders).
4. **No uses `npm install` ni Vite**: los estilos CSS ya vienen integrados en `layouts/app.blade.php`.

---

## 0. Recursos entregados en este paquete

```text
simulacro-academia-laravel/
├── README.md
├── academia_examen.sql
└── resources/
    └── views/
        ├── layouts/
        │   └── app.blade.php
        ├── courses/
        │   ├── index.blade.php
        │   ├── create.blade.php
        │   ├── edit.blade.php
        │   └── show.blade.php
        └── enrollments/
            └── index.blade.php
```

---

## 1. Puesta en marcha y configuración (`.env`)

1. Crea un proyecto Laravel nuevo llamado **`academia`** (o clona tu repositorio de práctica).
2. Copia `README.md` a la raíz del proyecto Laravel (`academia/README.md`) para tenerlo abierto al lado mientras programas.
3. Copia el contenido de `resources/views/` dentro de `academia/resources/views/`, respetando todas las subcarpetas (`layouts`, `courses`, `enrollments`).
4. Abre **`academia_examen.sql`** en MySQL Workbench y ejecútalo **una sola vez**. Se creará la base de datos `academia_examen` con las tablas `temas` (3 filas) y `courses` (3 filas).
5. Configura el archivo **`.env`** del proyecto para conectar con MySQL (usuario, contraseña, host, puerto y base de datos `academia_examen`) y comprueba que existe `APP_KEY`.
6. Lanza `php artisan migrate:status` para confirmar que Laravel conecta correctamente con `academia_examen` antes de crear migraciones.

---

## 2. Base de datos y Migraciones

### A) Tablas ya existentes (importadas desde `academia_examen.sql`)

**No crees migraciones ni seeders para estas dos tablas.** Obsérvalas bien en Workbench para detectar qué convenciones de Eloquent rompen:

#### Tabla `temas`

| Columna        | Tipo                | Detalles                            |
| :------------- | :------------------ | :---------------------------------- |
| `id`         | `BIGINT UNSIGNED` | `PRIMARY KEY`, `AUTO_INCREMENT` |
| `name`       | `VARCHAR(60)`     | `NOT NULL`                        |
| `created_at` | `TIMESTAMP`       | `NULL`                            |
| `updated_at` | `TIMESTAMP`       | `NULL`                            |

Datos iniciales: `1` Backend · `2` Frontend · `3` Bases de datos

#### Tabla `courses`

| Columna        | Tipo                | Detalles                            |
| :------------- | :------------------ | :---------------------------------- |
| `referencia` | `BIGINT UNSIGNED` | `PRIMARY KEY`, `AUTO_INCREMENT` |
| `title`      | `VARCHAR(100)`    | `NOT NULL`                        |
| `price`      | `DECIMAL(8,2)`    | `NOT NULL`                        |
| `created_at` | `TIMESTAMP`       | `NULL`                            |
| `updated_at` | `TIMESTAMP`       | `NULL`                            |

Datos iniciales: `1` Desarrollo Web con PHP (`120.00`) · `2` Interfaces Modernas (`95.50`) · `3` Administración SQL (`80.00`)

---

### B) Tablas nuevas que debes crear con Migraciones

Crea **únicamente** estas dos migraciones y ejecútalas con `php artisan migrate`.

#### 1. Tabla `enrollments` (matrículas — relación 1:N con `courses`)

| Columna               | Tipo                | Restricciones                                                                   |
| :-------------------- | :------------------ | :------------------------------------------------------------------------------ |
| `id`                | `BIGINT UNSIGNED` | `PRIMARY KEY`, `AUTO_INCREMENT`                                             |
| `course_referencia` | `BIGINT UNSIGNED` | `NOT NULL`, `FOREIGN KEY` → `courses.referencia` (`ON DELETE CASCADE`) |
| `student_name`      | `VARCHAR(100)`    | `NOT NULL`                                                                    |
| `enrolled_at`       | `TIMESTAMP`       | `NOT NULL`                                                                    |

* **Importante:** esta tabla **NO** lleva columnas `created_at` ni `updated_at`.

#### 2. Tabla pivote `course_topic` (relación N:M entre `courses` y `temas`)

| Columna               | Tipo                | Restricciones                                                                   |
| :-------------------- | :------------------ | :------------------------------------------------------------------------------ |
| `course_referencia` | `BIGINT UNSIGNED` | `NOT NULL`, `FOREIGN KEY` → `courses.referencia` (`ON DELETE CASCADE`) |
| `topic_id`          | `BIGINT UNSIGNED` | `NOT NULL`, `FOREIGN KEY` → `temas.id` (`ON DELETE CASCADE`)           |

* **Clave primaria compuesta:** (`course_referencia`, `topic_id`).
* **Importante:** esta tabla **NO** lleva columnas `created_at` ni `updated_at`.

---

## 3. Modelos Eloquent

Crea los tres modelos en `app/Models/` (**sin generar migraciones duplicadas**) y configura en cada uno lo necesario para que respeten el esquema real:

1. **`Topic`** (tabla `temas`)
   * Asignación masiva permitida para: `name`.
   * Relación N:M con `Course` → método `courses()`.
2. **`Course`** (tabla `courses`, clave primaria `referencia`)
   * Asignación masiva permitida para: `title`, `price`.
   * Relación N:M con `Topic` → método `topics()`.
   * Relación 1:N con `Enrollment` → método `enrollments()`.
   * Método de lógica de negocio **`isHighDemand(): bool`**: devuelve `true` si el curso tiene **estrictamente más de 4 matrículas** (haz el conteo directamente en la base de datos, no trayendo todos los registros a memoria).
3. **`Enrollment`** (tabla `enrollments`, sin `timestamps`)
   * Asignación masiva permitida para: `course_referencia`, `student_name`, `enrolled_at`.
   * Relación inversa N:1 con `Course` → método `course()`.

> **Verificación recomendada antes de seguir:** abre `php artisan tinker` y comprueba que puedes contar los temas (`3`), buscar el curso `1` por su clave primaria (`"Desarrollo Web con PHP"`) y crear y borrar una matrícula de prueba sin errores.

---

## 4. Seeders

Crea dos *seeders* y regístralos en `DatabaseSeeder` para lanzarlos con **`php artisan db:seed`** una sola vez:

1. **`CourseTopicSeeder`** (asociaciones en la tabla pivote mediante Eloquent):
   * *Desarrollo Web con PHP* (`1`) → Backend (`1`) y Bases de datos (`3`).
   * *Interfaces Modernas* (`2`) → Frontend (`2`).
   * *Administración SQL* (`3`) → Backend (`1`) y Bases de datos (`3`).
2. **`EnrollmentSeeder`** (matrículas iniciales con `enrolled_at` igual a la fecha/hora actual):
   * **5 matrículas** para *Desarrollo Web con PHP* (`1`) — p. ej., `Alumno 1` a `Alumno 5`.
   * **2 matrículas** para *Interfaces Modernas* (`2`) — p. ej., `Lucía Martín` y `Mateo Ruiz`.
   * **0 matrículas** para *Administración SQL* (`3`).

Resultado esperado tras ejecutar `php artisan db:seed`: **5 filas** en `course_topic` y **7 filas** en `enrollments`. Solo *Desarrollo Web con PHP* deberá aparecer como **Alta demanda**.

---

## 5. Rutas (`routes/web.php`)

Define las rutas necesarias para cumplir el contrato de las vistas Blade y compruébalas con `php artisan route:list`:

| Verbo         | URI                          | Acción                        | Nombre de ruta        |
| :------------ | :--------------------------- | :----------------------------- | :-------------------- |
| `GET`       | `/`                        | Redirección a `/courses`    | —                    |
| `GET`       | `/courses`                 | `CourseController@index`     | `courses.index`     |
| `GET`       | `/courses/create`          | `CourseController@create`    | `courses.create`    |
| `POST`      | `/courses`                 | `CourseController@store`     | `courses.store`     |
| `GET`       | `/courses/{course}`        | `CourseController@show`      | `courses.show`      |
| `GET`       | `/courses/{course}/edit`   | `CourseController@edit`      | `courses.edit`      |
| `PUT/PATCH` | `/courses/{course}`        | `CourseController@update`    | `courses.update`    |
| `DELETE`    | `/courses/{course}`        | `CourseController@destroy`   | `courses.destroy`   |
| `POST`      | `/courses/{course}/enroll` | `EnrollmentController@store` | `courses.enroll`    |
| `GET`       | `/enrollments`             | `EnrollmentController@index` | `enrollments.index` |

*(Los 7 primeros corresponden a una única declaración de recurso.)*

---

## 6. Controladores y validación

### `CourseController`

Usa *Route Model Binding* con `Course $course` en los métodos de detalle, edición, actualización y borrado.

* **`index()`:** obtiene los cursos ordenados alfabéticamente por `title` y devuelve la vista `courses.index` con la variable `$courses`.
* **`create()`:** obtiene los temas ordenados alfabéticamente por `name` y devuelve `courses.create` con `$topics`.
* **`store()`:** valida, crea el curso, sincroniza los temas recibidos en la tabla pivote (sin fallar si no se marca ningún checkbox) y redirige a `courses.index` con mensaje flash `'message'`.
* **`show(Course $course)`:** devuelve `courses.show` con `$course`.
* **`edit(Course $course)`:** obtiene los temas ordenados por `name` y devuelve `courses.edit` con `$course` y `$topics`.
* **`update(Request $request, Course $course)`:** valida, actualiza los datos del curso, sincroniza los temas (quitando los que se hayan desmarcado y limpiando todos si no llega ninguno) y redirige a `courses.index` con mensaje flash `'message'`.
* **`destroy(Course $course)`:** elimina el curso (sus matrículas y filas en `course_topic` deben caer automáticamente por `ON DELETE CASCADE`) y redirige a `courses.index` con mensaje flash `'message'`.

**Reglas de validación para `store()` y `update()`:**

* `title`: obligatorio, cadena de texto, mínimo **3** caracteres, máximo **100**.
* `price`: obligatorio, numérico, mínimo **0**.
* `topics`: opcional (`nullable`), array.

### `EnrollmentController`

* **`index()`:** obtiene todas las matrículas ordenadas por `enrolled_at` de la más reciente a la más antigua y devuelve `enrollments.index` con `$enrollments`.
* **`store(Request $request, Course $course)`:** valida, registra la matrícula usando la clave primaria correcta del curso (`referencia`) y la fecha/hora actual, y redirige a `courses.index` con mensaje flash `'message'`.

**Reglas de validación para `store()`:**

* `student_name`: obligatorio, cadena de texto, mínimo **2** caracteres, máximo **100**.

---

## 7. Checklist de pruebas funcionales

Arranca `php artisan serve`, entra en `http://127.0.0.1:8000` y comprueba cada punto:

- [ ] `/` redirige automáticamente a `/courses`.
- [ ] En `/courses` aparecen los 3 cursos ordenados alfabéticamente por título, con sus temas y precios formateados.
- [ ] Únicamente **Desarrollo Web con PHP** muestra la etiqueta **Alta demanda**; los otros dos muestran **Normal**.
- [ ] En **Ver** de *Desarrollo Web con PHP* salen sus 5 matrículas y estado *Alta demanda*; en *Administración SQL* indica que todavía no hay matrículas.
- [ ] Acceder a `/courses/999` devuelve un error **404**.
- [ ] **Nuevo curso**: enviar el formulario vacío, con título de 2 letras o precio negativo muestra los errores de validación y conserva lo escrito.
- [ ] **Nuevo curso**: crear un curso marcando 2 temas lo guarda y lo muestra correctamente; crearlo sin temas también funciona sin error.
- [ ] **Editar**: abre el curso con sus datos y checkboxes de temas actuales marcados; al desmarcar un tema (o todos) y guardar, se actualiza la tabla pivote correctamente.
- [ ] **Matricular**: dejar el nombre del alumno vacío muestra el error de validación en `/courses`; escribir un nombre válido registra la matrícula, muestra el mensaje flash verde y aparece la primera en `/enrollments`.
- [ ] Si matriculas 3 alumnos nuevos en *Interfaces Modernas* (pasará de 2 a 5 matrículas), su etiqueta cambia automáticamente de **Normal** a **Alta demanda**.
- [ ] **Borrar**: eliminar un curso que tenga matrículas y temas asociados (como *Desarrollo Web con PHP* o uno de prueba con matrícula) funciona sin error de clave ajena `1451`.

---

## 8. Bonus opcional (si te sobra tiempo)

* Añade validación de los elementos del array de temas (`topics.*` con entero y existencia en `temas,id`).
* Evita consultas repetidas (*N+1*) usando carga impaciente/anticipada (`with(...)`) en `CourseController@index` (`topics`) y `EnrollmentController@index` (`course`).
* Extrae las reglas de validación de `CourseController` a clases `FormRequest` (`StoreCourseRequest` y `UpdateCourseRequest`).

---

## 9. Anexo: archivos del paquete (SQL y vistas Blade)

### `academia_examen.sql`

```sql
-- =====================================================================
-- Script inicial - Simulacro de examen UT06 Laravel: Academia de Cursos
-- Ejecutar UNA sola vez en MySQL Workbench
-- =====================================================================

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `academia_examen`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `academia_examen`;

CREATE TABLE `temas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(60) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `courses` (
  `referencia` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(100) NOT NULL,
  `price` DECIMAL(8,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`referencia`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `temas` (`name`, `created_at`, `updated_at`) VALUES
  ('Backend', NOW(), NOW()),
  ('Frontend', NOW(), NOW()),
  ('Bases de datos', NOW(), NOW());

INSERT INTO `courses` (`title`, `price`, `created_at`, `updated_at`) VALUES
  ('Desarrollo Web con PHP', 120.00, NOW(), NOW()),
  ('Interfaces Modernas', 95.50, NOW(), NOW()),
  ('Administración SQL', 80.00, NOW(), NOW());
```

### `resources/views/layouts/app.blade.php`

```blade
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
```

### `resources/views/courses/index.blade.php`

```blade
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
```

### `resources/views/courses/create.blade.php`

```blade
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
```

### `resources/views/courses/edit.blade.php`

```blade
@extends('layouts.app')

@section('title', 'Editar Curso')

@section('content')
    <h1>Editar curso: {{ $course->title }}</h1>

    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Título</label>
            <input type="text" id="title" name="title" value="{{ old('title', $course->title) }}">
            @error('title')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="price">Precio (€)</label>
            <input type="number" id="price" name="price" step="0.01" value="{{ old('price', $course->price) }}">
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
                            @checked(in_array($topic->id, old('topics', $course->topics->pluck('id')->all())))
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
            <button type="submit" class="btn btn-primary">Actualizar curso</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
@endsection
```

### `resources/views/courses/show.blade.php`

```blade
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
```

### `resources/views/enrollments/index.blade.php`

```blade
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
```
