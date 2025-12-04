<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Barco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* FONDO EXACTO DEL LOGIN */
        body {
            background: linear-gradient(135deg, #d7e1ec, #f8f9fc);
        }

        /* CARD IGUAL AL LOGIN */
        .card-glass {
            background: rgba(255, 255, 255, 0.80);
            backdrop-filter: blur(10px);
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 8px 22px rgba(0,0,0,0.12);
            animation: fadeIn 0.5s ease-in-out;
        }

        /* Inputs animados (igual login) */
        .form-control, .form-select {
            border-radius: 12px;
            transition: 0.25s;
        }

        .form-control:focus, .form-select:focus {
            transform: scale(1.03);
            box-shadow: 0 0 10px rgba(0,123,255,0.35);
        }

        /* Botones animados (idénticos) */
        .btn-anim {
            border-radius: 14px;
            transition: all 0.25s ease-in-out;
            font-weight: 600;
            padding: 10px;
        }

        .btn-anim:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 18px rgba(0,0,0,0.25);
        }

        /* Entrada suave */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card-glass" style="max-width: 520px; width: 100%;">

        <h3 class="text-center mb-4 text-primary fw-bold">
            <i class="bi bi-plus-circle"></i> Agregar Barco
        </h3>

        @if ($errors->any())
            <div class="alert alert-danger text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('barcos.store') }}">
            @csrf

            <!-- Nombre -->
            <div class="mb-3">
                <label for="nombre" class="form-label fw-semibold">Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control"
                       placeholder="Ej. Poseidón" required>
            </div>

            <!-- Tipo -->
            <div class="mb-3">
                <label for="tipo" class="form-label fw-semibold">Tipo</label>
                <select name="tipo" id="tipo" class="form-select" required>
                    <option value="">Seleccione un tipo...</option>
                    @foreach (['Pesquero', 'Carga', 'Pasajeros'] as $t)
                        <option value="{{ $t }}">{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Capacidad -->
            <div class="mb-3">
                <label for="capacidad" class="form-label fw-semibold">Capacidad (Toneladas)</label>
                <input type="number" name="capacidad" id="capacidad" class="form-control"
                       placeholder="Ej. 120" min="1" required>
            </div>

            <!-- Año -->
            <div class="mb-3">
                <label for="año_fabricacion" class="form-label fw-semibold">Año de Fabricación</label>
                <input type="number" name="año_fabricacion" id="año_fabricacion"
                       class="form-control" placeholder="Ej. 2010"
                       min="1900" max="{{ date('Y') }}" required>
            </div>

            <!-- Guardar -->
            <button type="submit" class="btn btn-primary btn-anim w-100">
                <i class="bi bi-save2"></i> Guardar
            </button>
        </form>

        <!-- Volver -->
        <div class="text-center mt-3">
            <a href="{{ route('barcos.index') }}" class="btn btn-secondary btn-anim w-100">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

    </div>
</div>

</body>
</html>
