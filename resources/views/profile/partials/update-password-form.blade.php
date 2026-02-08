<section class="max-w-2xl mx-auto
                bg-white/80 backdrop-blur-xl
                shadow-2xl rounded-3xl p-8 mt-10">

    <!-- Header -->
    <header class="mb-8 text-center">
        <h2 class="text-2xl font-extrabold text-gray-800">
            Update Password 
        </h2>

        <p class="mt-2 text-sm text-gray-600">
            Ensure your account is using a long, random password to stay secure.
        </p>
    </header>

    <!-- Update password form -->
    <form method="post"
          action="{{ route('password.update') }}"
          class="space-y-6">
        @csrf
        @method('put')

        <!-- Current password -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Current Password
            </label>

            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                class="w-full px-4 py-3 rounded-xl border border-gray-300
                       focus:border-pink-400 focus:ring-pink-400" />

            <x-input-error
                :messages="$errors->updatePassword->get('current_password')"
                class="mt-2" />
        </div>

        <!-- New password -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                New Password
            </label>

            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="w-full px-4 py-3 rounded-xl border border-gray-300
                       focus:border-pink-400 focus:ring-pink-400" />

            <x-input-error
                :messages="$errors->updatePassword->get('password')"
                class="mt-2" />
        </div>

        <!-- Confirm password -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Confirm Password
            </label>

            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="w-full px-4 py-3 rounded-xl border border-gray-300
                       focus:border-pink-400 focus:ring-pink-400" />

            <x-input-error
                :messages="$errors->updatePassword->get('password_confirmation')"
                class="mt-2" />
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-4">
            <button
                class="px-6 py-3 rounded-xl
                       bg-gradient-to-r from-pink-500 to-purple-600
                       text-white font-semibold shadow-lg
                       hover:scale-105 transition-transform duration-300">
                Save
            </button>

            @if (session('status') === 'password-updated')
                <p class="text-sm text-gray-600">
                    Saved.
                </p>
            @endif
        </div>

    </form>
</section>
