<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #d7e1ec, #f8f9fc);
        }

        .card-glass {
            background: rgba(255, 255, 255, 0.80);
            backdrop-filter: blur(10px);
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 8px 22px rgba(0,0,0,0.12);
        }

        /* Inputs */
        .form-control {
            border-radius: 12px;
            transition: 0.25s;
        }

        .form-control:focus {
            transform: scale(1.03);
            box-shadow: 0 0 10px rgba(0,123,255,0.35);
        }

        /* Botones animados */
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
    </style>
</head>

<body>

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card-glass" style="max-width: 420px; width: 100%;">

        <h3 class="text-center mb-4 text-primary fw-bold">
            <i class="bi bi-person-circle"></i> Iniciar Sesión
        </h3>

        @if (session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger text-center">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Correo electrónico</label>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="tuemail@ejemplo.com" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Contraseña</label>
                <input type="password" id="password" name="password" class="form-control"
                       placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-anim">
                <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
            </button>
        </form>

        <div class="text-center mt-3">
            <small>¿No tienes cuenta?
                <a href="{{ route('register') }}" class="fw-bold text-primary">Regístrate</a>
            </small>
        </div>

    </div>
</div>

</body>
</html>
