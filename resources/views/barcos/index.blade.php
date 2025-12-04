<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Barcos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #b7d4ff, #e8f0ff);
            min-height: 100vh;
        }

        h1 {
            font-weight: 700;
            color: #0d47a1;
        }

        .card-filtros {
            border-radius: 15px;
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
            padding: 20px;
        }

        .table thead th {
            background-color: #0d47a1 !important;
            color: white;
            text-align: center;
        }

        .btn-cerrar-sesion {
            position: absolute;
            top: 20px;
            right: 20px;
        }

        /* === ESTILO GLOBAL DE BOTONES === */
        .btn-anim {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: white !important;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            transition: 0.25s;
        }

        .btn-anim:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(0,0,0,0.25);
        }

        /* AGREGAR */
        .btn-agregar {
            background: linear-gradient(135deg, #007bff, #00b8ff);
            box-shadow: 0 3px 10px rgba(0,123,255,0.4);
        }
        .btn-agregar:hover {
            background: linear-gradient(135deg, #005fcc, #0099dd);
        }

        /* EDITAR */
        .btn-editar {
            background: linear-gradient(135deg, #4caf50, #28a745);
        }
        .btn-editar:hover {
            background: linear-gradient(135deg, #3c8c41, #218838);
        }

        /* ELIMINAR */
        .btn-eliminar {
            background: linear-gradient(135deg, #e53935, #ff4444);
        }
        .btn-eliminar:hover {
            background: linear-gradient(135deg, #c62828, #e03131);
        }

        /* FILTROS */
        .btn-filtro {
            background: linear-gradient(135deg, #0d47a1, #1976d2);
            color: white !important;
        }
        .btn-filtro:hover {
            background: linear-gradient(135deg, #083173, #145aa8);
        }

        /* LIMPIAR */
        .btn-limpiar {
            background: linear-gradient(135deg, #616161, #9e9e9e);
            color: white !important;
        }
        .btn-limpiar:hover {
            background: linear-gradient(135deg, #4a4a4a, #888888);
        }

        /* CERRAR SESIÓN */
        .btn-salir {
            background: linear-gradient(135deg, #b71c1c, #d32f2f);
        }
        .btn-salir:hover {
            background: linear-gradient(135deg, #8b1515, #b71c1c);
        }

    </style>
</head>
<body>

<div class="container py-5 position-relative">

    <!-- BOTÓN CERRAR SESIÓN -->
    <form action="{{ route('logout') }}" method="POST" class="btn-cerrar-sesion">
        @csrf
        <button class="btn-anim btn-salir">🚪 Cerrar sesión</button>
    </form>

    <!-- TÍTULO -->
    <h1 class="text-center mb-4">📋 Lista de Barcos</h1>

    <!-- ALERTA -->
    @if (session('success'))
        <div class="alert alert-success text-center fw-bold">
            {{ session('success') }}
        </div>
    @endif

    <!-- CARD DE FILTROS -->
    <div class="card-filtros mb-4">
        <h5 class="mb-3 text-primary fw-bold">🔎 Filtrar Barcos</h5>

        <form method="GET" action="{{ route('barcos.index') }}">

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label fw-bold">Nombre</label>
                    <input type="text" name="nombre" class="form-control"
                           value="{{ request('nombre') }}"
                           placeholder="Ej. Mar Azul">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Tipo</label>
                    <select name="tipo" class="form-select">
                        <option value="">Todos</option>

                        @foreach (['Pesquero', 'Carga', 'Pasajeros'] as $t)
                            <option value="{{ $t }}" {{ request('tipo') == $t ? 'selected' : '' }}>
                                {{ $t }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Año Fabricación</label>
                    <input type="number" name="año"
                           class="form-control"
                           value="{{ request('año') }}"
                           placeholder="Ej. 2010">
                </div>

            </div>

            <div class="text-end mt-3">
                <button class="btn-anim btn-filtro me-2">🔍 Aplicar Filtros</button>
                <a href="{{ route('barcos.index') }}" class="btn-anim btn-limpiar">🧹 Limpiar</a>
            </div>

        </form>
    </div>

    <!-- BOTÓN AGREGAR -->
    <a href="{{ route('barcos.create') }}" class="btn-anim btn-agregar mb-3">
        <i class="bi bi-plus-circle"></i> Agregar Barco
    </a>

    <!-- TABLA -->
    <div class="table-responsive shadow-sm">
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Capacidad</th>
                <th>Año</th>
                <th>Acciones</th>
            </tr>
            </thead>

            <tbody>
            @forelse ($barcos as $barco)
                <tr>
                    <td>{{ $barco->id }}</td>
                    <td>{{ $barco->nombre }}</td>
                    <td>{{ $barco->tipo }}</td>
                    <td>{{ $barco->capacidad }}</td>
                    <td>{{ $barco->año_fabricacion }}</td>

                    <td class="text-center">

                        <a href="{{ route('barcos.edit', $barco->id) }}"
                           class="btn-anim btn-editar btn-sm">
                            ✏️ Editar
                        </a>

                        <form action="{{ route('barcos.destroy', $barco->id) }}"
                              method="POST"
                              style="display:inline-block;">
                            @csrf
                            @method('DELETE')

                            <button class="btn-anim btn-eliminar btn-sm"
                                    onclick="return confirm('¿Eliminar este barco?')">
                                🗑️ Eliminar
                            </button>

                        </form>

                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No hay barcos registrados.</td>
                </tr>

            @endforelse
            </tbody>

        </table>
    </div>

</div>

</body>
</html>
