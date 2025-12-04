<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrarse</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* MISMO ESTILO QUE EL LOGIN */
        body {
            background: linear-gradient(135deg, #e0eafc, #cfdef3);
        }

        .card-custom {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.75);
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.1);
        }

        .form-control {
            border-radius: 10px;
            transition: 0.25s;
        }

        .form-control:focus {
            transform: scale(1.03);
            box-shadow: 0 0 10px rgba(0,123,255,0.45);
        }

        /* Botón animado (igual que login) */
        .btn-anim {
            transition: all 0.25s ease-in-out;
            border-radius: 12px;
            padding: 10px;
            font-weight: bold;
        }

        .btn-anim:hover {
            transform: scale(1.06);
            box-shadow: 0 6px 18px rgba(0,0,0,0.25);
        }
    </style>
</head>

<body>

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card card-custom" style="max-width: 420px; width: 100%;">

        <h3 class="text-center mb-4 text-primary fw-bold">
            <i class="bi bi-person-plus"></i> Crear cuenta
        </h3>

        @if ($errors->any())
            <div class="alert alert-danger text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Nombre</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Tu nombre" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Correo electrónico</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="tuemail@ejemplo.com" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label fw-semibold">Confirmar contraseña</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Repite tu contraseña" required>
            </div>

            <!-- Botón animado -->
            <button type="submit" class="btn btn-primary w-100 mt-2 btn-anim">
                <i class="bi bi-person-plus"></i> Registrarse
            </button>
        </form>

        <div class="text-center mt-3">
            <small>¿Ya tienes cuenta?
                <a href="{{ route('login') }}" class="text-decoration-none fw-bold text-primary">
                    Inicia sesión
                </a>
            </small>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
