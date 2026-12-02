<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestor ADSO')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --bg-page: #f1f5f9;
            --bg-card: #ffffff;
            --nav-bg: #0f172a;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --danger: #dc2626;
            --danger-hover: #b91c1c;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        body {
            background-color: var(--bg-page);
            color: var(--text-main);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Barra superior */
        .top-nav {
            background-color: var(--nav-bg);
            color: #f8fafc;
            padding: 14px 24px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.15);
            margin-bottom: 28px;
        }

        .top-nav-inner {
            max-width: 1120px;
            margin: 0 auto;
            display: flex;
            gap: 14px;
            align-items: center;
            flex-wrap: wrap;
        }

        .top-nav a {
            color: #e2e8f0;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 6px 10px;
            border-radius: 6px;
            transition: background 0.15s, color 0.15s;
        }

        .top-nav a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #38bdf8;
        }

        .top-nav a.nav-active {
            background: rgba(56, 189, 248, 0.15);
            color: #38bdf8;
        }

        .user-session {
            margin-left: auto;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.08);
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.88rem;
            color: #f1f5f9;
        }

        .role-badge {
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .role-admin { background: #dc2626; color: #fff; }
        .role-instructor { background: #0284c7; color: #fff; }
        .role-aprendiz { background: #16a34a; color: #fff; }

        .top-nav form {
            display: inline;
            margin: 0;
        }

        .btn-logout {
            background: transparent;
            border: 1px solid #475569;
            color: #cbd5e1;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-logout:hover {
            background: var(--danger);
            border-color: var(--danger);
            color: #ffffff;
        }

        /* Contenedor principal */
        .page-container {
            max-width: 1120px;
            margin: 0 auto 40px auto;
            padding: 0 18px;
        }

        .content-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px 28px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        }

        .content-card h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 18px 0;
        }

        /* Alertas */
        .flash {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-weight: 500;
        }

        .danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-weight: 500;
        }

        /* Barra de herramientas y buscador */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .search-form {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .search-form input[type="text"] {
            min-width: 240px;
        }

        .content-card input[type="text"],
        .content-card input[type="email"],
        .content-card input[type="password"],
        .content-card select {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 0.92rem;
            background: #fff;
            color: var(--text-main);
        }

        .content-card input:focus,
        .content-card select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        /* Botones */
        .button,
        .content-card button[type="submit"] {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            color: #ffffff !important;
            border: none;
            padding: 8px 14px;
            border-radius: 7px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.15s;
        }

        .button:hover,
        .content-card button[type="submit"]:hover {
            background: var(--primary-hover);
        }

        .btn-link-muted {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 6px 10px;
        }

        .btn-link-muted:hover {
            color: var(--text-main);
            text-decoration: underline;
        }

        /* Tabla */
        .content-card table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .content-card th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 11px 12px;
            border-bottom: 2px solid var(--border);
            text-align: left;
        }

        .content-card td {
            padding: 11px 12px;
            border-bottom: 1px solid var(--border);
            font-size: 0.92rem;
            vertical-align: middle;
        }

        .content-card tbody tr:hover {
            background: #f8fafc;
        }

        /* Acciones dentro de la tabla */
        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .actions form {
            margin: 0;
            display: inline;
        }

        .edit-button {
            display: inline-flex;
            align-items: center;
            background: #0284c7;
            color: #ffffff !important;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
        }

        .edit-button:hover {
            background: #0369a1;
        }

        .danger-button {
            background: var(--danger) !important;
            color: #ffffff !important;
            padding: 5px 10px !important;
            border-radius: 6px;
            font-size: 0.82rem !important;
        }

        .danger-button:hover {
            background: var(--danger-hover) !important;
        }

        /* Paginación limpia y control de iconos SVG */
        .pagination {
            margin-top: 20px;
        }

        .pagination svg,
        nav[role="navigation"] svg {
            width: 18px !important;
            height: 18px !important;
            display: inline-block;
            vertical-align: middle;
        }

        .pagination nav[role="navigation"] > div:first-child {
            display: none;
        }

        .pagination nav[role="navigation"] > div:last-child {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination nav[role="navigation"] p {
            margin: 0;
            font-size: 0.88rem;
            color: var(--text-muted);
        }

        .pagination nav[role="navigation"] span.relative,
        .pagination nav[role="navigation"] a.relative {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            color: var(--text-main);
            background: #ffffff;
            margin-left: 4px;
            transition: all 0.15s;
        }

        .pagination nav[role="navigation"] a.relative:hover {
            background: #eff6ff;
            border-color: var(--primary);
            color: var(--primary);
        }

        .pagination nav[role="navigation"] span[aria-current="page"] span {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
            color: #ffffff !important;
        }
    </style>
</head>
<body>
    <nav class="top-nav">
        <div class="top-nav-inner">
            @auth
                <a href="{{ route('aprendices.index') }}" class="{{ request()->routeIs('aprendices.*') ? 'nav-active' : '' }}">
                    Aprendices
                </a>

                @can('manage-users')
                    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'nav-active' : '' }}">
                        Usuarios
                    </a>
                @endcan

                <span class="user-session">
                    Hola, <strong>{{ auth()->user()->name }}</strong>
                    <span class="role-badge role-{{ auth()->user()->role }}">
                        {{ auth()->user()->role }}
                    </span>
                </span>

                @if (Route::has('profile.edit'))
                    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'nav-active' : '' }}">
                        Perfil
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">Salir</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}">Iniciar sesión</a>
                <a href="{{ route('register') }}">Registrarse</a>
            @endguest
        </div>
    </nav>

    <div class="page-container">
        @if (session('ok'))
            <div class="flash">{{ session('ok') }}</div>
        @endif

        @if (session('error'))
            <div class="danger">{{ session('error') }}</div>
        @endif

        @isset($header)
            <header class="mb-4">{{ $header }}</header>
        @endisset

        <main>
            @isset($slot)
                {{ $slot }}
            @else
                <div class="content-card">
                    @yield('content')
                </div>
            @endisset
        </main>
    </div>
</body>
</html>