<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Barco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #b7d4ff, #e8f0ff);
            min-height: 100vh;
        }

        /* === BOTONES ANIMADOS === */
        .btn-anim {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 600;
            color: white !important;
            border: none;
            transition: 0.25s;
            width: 100%;
        }

        .btn-anim:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(0,0,0,0.25);
        }

        /* ACTUALIZAR */
        .btn-actualizar {
            background: linear-gradient(135deg, #007bff, #00b8ff);
            box-shadow: 0 3px 10px rgba(0,123,255,0.4);
        }
        .btn-actualizar:hover {
            background: linear-gradient(135deg, #005fcc, #0099dd);
        }

        /* VOLVER */
        .btn-volver {
            background: linear-gradient(135deg, #616161, #9e9e9e);
            color: white !important;
        }
        .btn-volver:hover {
            background: linear-gradient(135deg, #4a4a4a, #888888);
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        h3 {
            font-weight: 700;
        }
    </style>

</head>

<body>

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4" style="width: 100%; max-width: 520px;">
        
        <h3 class="text-center mb-4 text-primary">
            <i class="bi bi-pencil-square"></i> Editar Barco
        </h3>

        @if ($errors->any())
            <div class="alert alert-danger text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('barcos.update', $barco->id) }}">
            @csrf
            @method('PUT')

            <!-- Nombre -->
            <div class="mb-3">
                <label for="nombre" class="form-label fw-bold">Nombre</label>
                <input type="text"
                       name="nombre"
                       id="nombre"
                       class="form-control"
                       value="{{ old('nombre', $barco->nombre) }}"
                       placeholder="Nombre del barco"
                       pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+"
                       required>
            </div>

            <!-- Tipo -->
            <div class="mb-3">
                <label for="tipo" class="form-label fw-bold">Tipo</label>
                <select name="tipo" id="tipo" class="form-select" required>
                    <option value="">Seleccione un tipo...</option>

                    @php
                        $tipos = ['Pesquero', 'Carga', 'Pasajeros'];
                    @endphp

                    @foreach ($tipos as $t)
                        <option value="{{ $t }}" {{ old('tipo', $barco->tipo) == $t ? 'selected' : '' }}>
                            {{ $t }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Capacidad -->
            <div class="mb-3">
                <label for="capacidad" class="form-label fw-bold">Capacidad (Toneladas)</label>
                <input type="number"
                       name="capacidad"
                       id="capacidad"
                       class="form-control"
                       value="{{ old('capacidad', $barco->capacidad) }}"
                       min="1"
                       required>
            </div>

            <!-- Año -->
            <div class="mb-3">
                <label for="año_fabricacion" class="form-label fw-bold">Año de Fabricación</label>
                <input type="number"
                       name="año_fabricacion"
                       id="año_fabricacion"
                       class="form-control"
                       value="{{ old('año_fabricacion', $barco->año_fabricacion) }}"
                       min="1900"
                       max="{{ date('Y') }}"
                       required>
            </div>

            <!-- Botón actualizar -->
            <button type="submit" class="btn-anim btn-actualizar">
                <i class="bi bi-arrow-repeat"></i> Actualizar
            </button>
        </form>

        <!-- Volver -->
        <div class="mt-3">
            <a href="{{ route('barcos.index') }}" class="btn-anim btn-volver">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
