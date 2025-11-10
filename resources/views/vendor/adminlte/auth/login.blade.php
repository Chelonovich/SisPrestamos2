@extends('adminlte::auth.auth-page', ['authType' => 'login'])

@section('adminlte_css_pre')
    <link rel="stylesheet" href="{{ asset('vendor/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <style>
        /* Diseño moderno con tema Nuevo Amanecer */
        .login-page {
            background: linear-gradient(135deg, #ff9a56 0%, #ff6b6b 25%, #4ecdc4 75%, #45b7d1 100%) !important;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow: hidden;
        }

        /* Efectos de partículas flotantes */
        .login-page::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .login-box {
            width: 450px !important;
            margin: 0 auto !important;
            position: relative;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
        }

        /* Ocultar elementos originales */
        .login-logo {
            display: none !important;
        }

        .card {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        .card-body {
            background: rgba(255, 255, 255, 0.15) !important;
            backdrop-filter: blur(20px);
            border-radius: 25px !important;
            padding: 50px !important;
            border: 2px solid rgba(255, 255, 255, 0.3);
            box-shadow: 
                0 15px 35px rgba(0, 0, 0, 0.1),
                0 5px 15px rgba(0, 0, 0, 0.05),
                inset 0 1px 0 rgba(255, 255, 255, 0.3) !important;
            position: relative;
            animation: slideInUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        /* Logo educativo sin animación */
        .education-logo {
            position: absolute;
            top: -60px;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 120px;
        }

        .education-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 8px 25px rgba(69, 183, 209, 0.4));
            border-radius: 50%;
        }

        /* Título principal */
        .main-title {
            color: #fff !important;
            font-size: 28px !important;
            font-weight: 700 !important;
            text-align: center !important;
            margin: 40px 0 15px 0 !important;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            letter-spacing: 1px;
        }

        .sub-title {
            color: rgba(255, 255, 255, 0.9) !important;
            font-size: 32px !important;
            font-weight: 300 !important;
            text-align: center !important;
            margin-bottom: 35px !important;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        /* Campos de entrada estilo neumórfico */
        .input-group {
            margin-bottom: 25px !important;
            border: none !important;
            box-shadow: none !important;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.2) !important;
            border: 2px solid rgba(255, 255, 255, 0.3) !important;
            border-radius: 15px !important;
            color: #fff !important;
            font-size: 16px !important;
            padding: 18px 25px !important;
            height: auto !important;
            transition: all 0.4s ease !important;
            backdrop-filter: blur(10px);
            box-shadow: 
                inset 4px 4px 8px rgba(0, 0, 0, 0.1),
                inset -4px -4px 8px rgba(255, 255, 255, 0.1) !important;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 300;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.25) !important;
            border-color: #ff9a56 !important;
            box-shadow: 
                0 0 0 4px rgba(255, 154, 86, 0.2),
                inset 2px 2px 4px rgba(0, 0, 0, 0.1) !important;
            color: #fff !important;
            transform: translateY(-2px);
        }

        .form-control.is-invalid {
            border-color: #ff6b6b !important;
            box-shadow: 0 0 0 4px rgba(255, 107, 107, 0.2) !important;
        }

        /* Ocultar iconos */
        .input-group-append {
            display: none !important;
        }

        /* Checkbox moderno */
        .icheck-primary {
            display: flex !important;
            align-items: center !important;
            margin-bottom: 0 !important;
            padding: 10px 0;
        }

        .icheck-primary input[type="checkbox"] {
            width: 20px !important;
            height: 20px !important;
            margin-right: 15px !important;
            accent-color: #ff9a56 !important;
            border-radius: 4px;
        }

        .icheck-primary label {
            color: rgba(255, 255, 255, 0.95) !important;
            font-size: 14px !important;
            font-weight: 400 !important;
            margin: 0 !important;
            cursor: pointer !important;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        /* Botón con efecto amanecer */
        .btn-primary {
            background: linear-gradient(135deg, #ff9a56 0%, #ff8a50 50%, #ff7a4a 100%) !important;
            border: none !important;
            border-radius: 15px !important;
            color: white !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            padding: 18px !important;
            width: 100% !important;
            text-transform: uppercase !important;
            letter-spacing: 2px !important;
            transition: all 0.4s ease !important;
            box-shadow: 
                0 8px 20px rgba(255, 154, 86, 0.4),
                0 4px 10px rgba(0, 0, 0, 0.1) !important;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-3px) !important;
            box-shadow: 
                0 12px 30px rgba(255, 154, 86, 0.5),
                0 6px 15px rgba(0, 0, 0, 0.2) !important;
            background: linear-gradient(135deg, #ffaa66 0%, #ff9a56 50%, #ff8a50 100%) !important;
        }

        .btn-primary:active {
            transform: translateY(-1px) !important;
        }

        /* Footer links elegantes */
        .card-footer {
            background: transparent !important;
            border: none !important;
            text-align: center !important;
            padding: 25px 0 0 0 !important;
        }

        .card-footer a {
            color: rgba(255, 255, 255, 0.9) !important;
            text-decoration: none !important;
            font-size: 14px !important;
            font-weight: 400 !important;
            transition: all 0.3s ease !important;
            display: inline-block !important;
            margin: 8px 15px !important;
            padding: 8px 15px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card-footer a:hover {
            color: #ff9a56 !important;
            background: rgba(255, 154, 86, 0.2) !important;
            border-color: rgba(255, 154, 86, 0.4);
            transform: translateY(-2px);
            text-decoration: none !important;
        }

        /* Mensajes de error */
        .invalid-feedback {
            color: #ff6b6b !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            margin-top: 8px !important;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-box {
                width: 90% !important;
                margin: 20px auto !important;
            }
            
            .card-body {
                padding: 35px 25px !important;
            }

            .main-title {
                font-size: 24px !important;
            }
        }

        /* Animaciones de entrada */
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Ajustes del grid */
        .row {
            margin: 0 !important;
        }

        .col-7, .col-5 {
            padding: 0 8px !important;
        }
    </style>
@stop

@php
    $loginUrl = View::getSection('login_url') ?? config('adminlte.login_url', 'login');
    $registerUrl = View::getSection('register_url') ?? config('adminlte.register_url', 'register');
    $passResetUrl = View::getSection('password_reset_url') ?? config('adminlte.password_reset_url', 'password/reset');

    if (config('adminlte.use_route_url', false)) {
        $loginUrl = $loginUrl ? route($loginUrl) : '';
        $registerUrl = $registerUrl ? route($registerUrl) : '';
        $passResetUrl = $passResetUrl ? route($passResetUrl) : '';
    } else {
        $loginUrl = $loginUrl ? url($loginUrl) : '';
        $registerUrl = $registerUrl ? url($registerUrl) : '';
        $passResetUrl = $passResetUrl ? url($passResetUrl) : '';
    }
@endphp

@section('auth_header')
    <!-- Logo desde storage -->
    <div class="education-logo">
        <img src="{{ asset('storage/logos/logologin.png') }}" alt="Logo Sistema de Préstamos">
    </div>
    
    <div class="main-title">
        SISTEMA DE PRÉSTAMOS
    </div>
    <div class="sub-title">
        Nuevo Amanecer
    </div>
@stop

@section('auth_body')
    <form action="{{ $loginUrl }}" method="post">
        @csrf

        {{-- Email field --}}
        <div class="input-group mb-3">
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}" placeholder="Correo Electrónico" autofocus>

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-envelope {{ config('adminlte.classes_auth_icon', '') }}"></span>
                </div>
            </div>

            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        {{-- Password field --}}
        <div class="input-group mb-3">
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                placeholder="Contraseña">

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock {{ config('adminlte.classes_auth_icon', '') }}"></span>
                </div>
            </div>

            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        {{-- Login field --}}
        <div class="row">
            <div class="col-7">
                <div class="icheck-primary" title="{{ __('adminlte::adminlte.remember_me_hint') }}">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                    <label for="remember">
                        Recordarme
                    </label>
                </div>
            </div>

            <div class="col-5">
                <button type="submit" class="btn btn-block {{ config('adminlte.classes_auth_btn', 'btn-flat btn-primary') }}">
                    <span class="fas fa-sign-in-alt"></span>
                    Ingresar
                </button>
            </div>
        </div>

    </form>
@stop

@section('auth_footer')
    {{-- Password reset link --}}
    @if($passResetUrl)
        <p class="my-0">
            <a href="{{ $passResetUrl }}">
                ¿Olvidaste tu contraseña?
            </a>
        </p>
    @endif

    {{-- Register link --}}
    @if($registerUrl)
        <p class="my-0">
            <a href="{{ $registerUrl }}">
                {{ __('adminlte::adminlte.register_a_new_membership') }}
            </a>
        </p>
    @endif
@stop