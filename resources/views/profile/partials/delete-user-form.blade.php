<section>
    <header style="margin-bottom: 16px;">
        <h2 style="font-size: 1.25rem; font-weight: 700; color: #991b1b; margin: 0 0 4px 0;">
            Eliminar Cuenta
        </h2>
        <p style="font-size: 0.9rem; color: #64748b; margin: 0;">
            Una vez que se elimine tu cuenta, todos sus recursos y datos se borrarán permanentemente.
        </p>
    </header>

    <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('¿Estás seguro de que deseas eliminar tu cuenta permanentemente?')" style="display: grid; gap: 12px; max-width: 460px;">
        @csrf
        @method('delete')

        <div>
            <label for="password_delete" style="display: block; font-weight: 600; font-size: 0.88rem; color: #334155; margin-bottom: 5px;">
                Confirma tu contraseña para eliminar la cuenta
            </label>
            <input
                id="password_delete"
                name="password"
                type="password"
                placeholder="Contraseña actual"
                style="width: 100%;"
            >
            @foreach ($errors->userDeletion->get('password') as $message)
                <p style="color: #dc2626; font-size: 0.84rem; margin: 4px 0 0 0;">{{ $message }}</p>
            @endforeach
        </div>

        <div>
            <button type="submit" class="danger-button" style="padding: 8px 14px !important; font-size: 0.9rem !important;">
                Eliminar cuenta
            </button>
        </div>
    </form>
</section>