<section>
    <header style="margin-bottom: 16px;">
        <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 0 0 4px 0;">
            Actualizar Contraseña
        </h2>
        <p style="font-size: 0.9rem; color: #64748b; margin: 0;">
            Asegúrate de usar una contraseña larga y segura para proteger tu cuenta.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" style="display: grid; gap: 14px; max-width: 460px;">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" style="display: block; font-weight: 600; font-size: 0.88rem; color: #334155; margin-bottom: 5px;">
                Contraseña actual
            </label>
            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                style="width: 100%;"
            >
            @foreach ($errors->updatePassword->get('current_password') as $message)
                <p style="color: #dc2626; font-size: 0.84rem; margin: 4px 0 0 0;">{{ $message }}</p>
            @endforeach
        </div>

        <div>
            <label for="update_password_password" style="display: block; font-weight: 600; font-size: 0.88rem; color: #334155; margin-bottom: 5px;">
                Nueva contraseña
            </label>
            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                style="width: 100%;"
            >
            @foreach ($errors->updatePassword->get('password') as $message)
                <p style="color: #dc2626; font-size: 0.84rem; margin: 4px 0 0 0;">{{ $message }}</p>
            @endforeach
        </div>

        <div>
            <label for="update_password_password_confirmation" style="display: block; font-weight: 600; font-size: 0.88rem; color: #334155; margin-bottom: 5px;">
                Confirmar nueva contraseña
            </label>
            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                style="width: 100%;"
            >
            @foreach ($errors->updatePassword->get('password_confirmation') as $message)
                <p style="color: #dc2626; font-size: 0.84rem; margin: 4px 0 0 0;">{{ $message }}</p>
            @endforeach
        </div>

        <div style="display: flex; align-items: center; gap: 12px; margin-top: 4px;">
            <button type="submit">Actualizar contraseña</button>

            @if (session('status') === 'password-updated')
                <span style="color: #16a34a; font-weight: 600; font-size: 0.9rem;">
                    ✓ Contraseña actualizada.
                </span>
            @endif
        </div>
    </form>
</section>