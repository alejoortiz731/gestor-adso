<section>
    <header style="margin-bottom: 16px;">
        <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 0 0 4px 0;">
            Información del Perfil
        </h2>
        <p style="font-size: 0.9rem; color: #64748b; margin: 0;">
            Actualiza el nombre y la dirección de correo electrónico de tu cuenta.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" style="display: grid; gap: 14px; max-width: 460px;">
        @csrf
        @method('patch')

        <div>
            <label for="name" style="display: block; font-weight: 600; font-size: 0.88rem; color: #334155; margin-bottom: 5px;">
                Nombre
            </label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
                style="width: 100%;"
            >
            @foreach ($errors->get('name') as $message)
                <p style="color: #dc2626; font-size: 0.84rem; margin: 4px 0 0 0;">{{ $message }}</p>
            @endforeach
        </div>

        <div>
            <label for="email" style="display: block; font-weight: 600; font-size: 0.88rem; color: #334155; margin-bottom: 5px;">
                Correo electrónico
            </label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
                style="width: 100%;"
            >
            @foreach ($errors->get('email') as $message)
                <p style="color: #dc2626; font-size: 0.84rem; margin: 4px 0 0 0;">{{ $message }}</p>
            @endforeach

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div style="margin-top: 8px; font-size: 0.86rem; color: #475569;">
                    Tu dirección de correo no está verificada.
                    <button form="send-verification" class="btn-link-muted" style="background: none !important; color: #2563eb !important; padding: 0;">
                        Haz clic aquí para reenviar el correo de verificación.
                    </button>
                </div>
            @endif
        </div>

        <div style="display: flex; align-items: center; gap: 12px; margin-top: 4px;">
            <button type="submit">Guardar cambios</button>

            @if (session('status') === 'profile-updated')
                <span style="color: #16a34a; font-weight: 600; font-size: 0.9rem;">
                    ✓ Guardado correctamente.
                </span>
            @endif
        </div>
    </form>
</section>