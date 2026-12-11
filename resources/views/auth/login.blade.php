@extends('adminlte::auth.auth-page', ['authType' => 'login'])

@section('title', 'Iniciar Sesión')

@section('css')
    <style>
        body.login-page {
            background-color: #f4f6f9 !important;
            min-height: 100vh;
        }
        .login-box {
            width: min(430px, 92vw);
        }
        .login-logo a {
            color: #1e293b !important;
            font-weight: 700;
            letter-spacing: 0.04em;
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
        }
        .hotel-login-badge {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.4rem;
            box-shadow: 0 6px 16px rgba(13, 110, 253, 0.25);
        }
        .login-box .card {
            border-radius: 12px;
        }
        .login-box .card-body {
            padding: 1.75rem;
        }
    </style>
@stop

@section('auth_header')
    <div class="py-1">
        <div class="d-flex justify-content-center mb-2">
            <span class="hotel-login-badge">
                <i class="bi bi-building"></i>
            </span>
        </div>
        <div class="fw-bold fs-5">Iniciar Sesión</div>
        <div class="text-secondary small mt-1">Ingresa tus credenciales para acceder al sistema</div>
    </div>
@stop

@section('auth_body')
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 small" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger py-2 px-3 small" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold text-secondary text-uppercase">
                Correo electrónico
            </label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-envelope"></i>
                </span>
                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="admin@hotel.com"
                    required
                    autofocus
                >
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label small fw-semibold text-secondary text-uppercase">
                Contraseña
            </label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-lock"></i>
                </span>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Ingresa tu contraseña"
                    required
                >
                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    id="togglePassword"
                    title="Mostrar u ocultar contraseña"
                    aria-label="Mostrar u ocultar contraseña"
                >
                    <i class="bi bi-eye" id="togglePasswordIcon"></i>
                </button>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="remember"
                    id="remember"
                    {{ old('remember') ? 'checked' : '' }}
                >
                <label class="form-check-label small text-secondary" for="remember">
                    Mantener sesión iniciada
                </label>
            </div>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary fw-semibold py-2">
                <i class="bi bi-box-arrow-in-right me-1"></i> Ingresar al Sistema
            </button>
        </div>
    </form>
@stop

@section('auth_footer')
    <span>Sistema de Gestión Hotelera &amp; POS &bull; Sede Principal</span>
@stop

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('togglePassword');
            const passInput = document.getElementById('password');
            const toggleIcon = document.getElementById('togglePasswordIcon');

            if (toggleBtn && passInput && toggleIcon) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passInput.type === 'password';
                    passInput.type = isPassword ? 'text' : 'password';
                    toggleIcon.classList.toggle('bi-eye', !isPassword);
                    toggleIcon.classList.toggle('bi-eye-slash', isPassword);
                });
            }
        });
    </script>
@stop
