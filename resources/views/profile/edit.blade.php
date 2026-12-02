<x-app-layout>
    <div style="display: grid; gap: 22px; max-width: 720px; margin: 0 auto;">
        <div class="content-card">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="content-card">
            @include('profile.partials.update-password-form')
        </div>

        <div class="content-card">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>