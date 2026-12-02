<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Gestor ADSO') }}</title>
    <style>
        :root {
            --bg-page: #0f172a;
            --bg-card: #ffffff;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #cbd5e1;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: var(--text-main);
            padding: 20px;
        }

        .auth-brand {
            text-align: center;
            margin-bottom: 20px;
            color: #f8fafc;
        }

        .auth-brand a {
            text-decoration: none;
            color: #38bdf8;
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .auth-brand p {
            margin: 4px 0 0 0;
            font-size: 0.9rem;
            color: #94a3b8;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            background: var(--bg-card);
            border-radius: 14px;
            padding: 30px 32px;
            box-shadow: 0 20px 35px rgba(0, 0, 0, 0.3);
        }

        /* Limitar cualquier SVG de Breeze */
        .auth-card svg,
        .auth-brand svg {
            width: 36px !important;
            height: 36px !important;
        }

        .auth-card form > div {
            margin-bottom: 16px;
        }

        .auth-card label {
            display: block;
            font-size: 0.88rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .auth-card input[type="email"],
        .auth-card input[type="password"],
        .auth-card input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.95rem;
            color: var(--text-main);
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .auth-card input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16);
        }

        .auth-card input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--primary);
            vertical-align: middle;
            margin-right: 6px;
        }

        .auth-card .block label,
        .auth-card label.inline-flex {
            display: inline-flex;
            align-items: center;
            font-weight: 500;
            color: var(--text-muted);
            cursor: pointer;
        }

        .auth-card .flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 20px;
        }

        .auth-card a {
            color: var(--primary);
            font-size: 0.86rem;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-card a:hover {
            text-decoration: underline;
        }

        .auth-card button[type="submit"] {
            background: var(--primary);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
        }

        .auth-card button[type="submit"]:hover {
            background: var(--primary-hover);
        }

        .auth-card ul {
            margin: 6px 0 0 0;
            padding-left: 18px;
            color: #dc2626;
            font-size: 0.84rem;
        }

        .auth-footer-links {
            margin-top: 18px;
            text-align: center;
            font-size: 0.88rem;
            color: #cbd5e1;
        }

        .auth-footer-links a {
            color: #38bdf8;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="auth-brand">
        <a href="/">Gestor ADSO</a>
        <p>Sistema de Gestión Académica y Control de Roles</p>
    </div>

    <div class="auth-card">
        {{ $slot }}
    </div>

    <div class="auth-footer-links">
        @if (request()->routeIs('login') && Route::has('register'))
            ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate aquí</a>
        @elseif (request()->routeIs('register') && Route::has('login'))
            ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
        @endif
    </div>
</body>
</html>