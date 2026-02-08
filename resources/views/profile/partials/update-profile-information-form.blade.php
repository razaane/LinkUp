<section class="max-w-2xl mx-auto
                bg-white/80 backdrop-blur-xl
                shadow-2xl rounded-3xl p-8">

    <!-- Header -->
    <header class="mb-8 text-center">
        <h2 class="text-2xl font-extrabold text-gray-800">
            Profile Information 
        </h2>

        <p class="mt-2 text-sm text-gray-600">
            Update your account's profile information and email address.
        </p>
    </header>

    <!-- Email verification form (UNCHANGED logic) -->
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <!-- Profile update form -->
    <form method="post"
          action="{{ route('profile.update') }}"
          enctype="multipart/form-data"
          class="space-y-6">
        @csrf
        @method('patch')

        <!-- Photo -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Photo de profil
            </label>

            <input
                id="photo"
                name="photo"
                type="file"
                accept="image/*"
                class="block w-full text-sm text-gray-600
                       file:mr-4 file:py-2 file:px-4
                       file:rounded-full file:border-0
                       file:text-sm file:font-semibold
                       file:bg-gradient-to-r file:from-pink-500 file:to-purple-600
                       file:text-white
                       hover:file:opacity-90
                       focus:outline-none focus:ring-2 focus:ring-pink-400" />

            <x-input-error class="mt-2" :messages="$errors->get('photo')" />
        </div>

        <!-- Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Name
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $user->name) }}"
                class="w-full px-4 py-3 rounded-xl border border-gray-300
                       focus:border-pink-400 focus:ring-pink-400" />

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Pseudo -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Pseudo
            </label>

            <input
                type="text"
                name="pseudo"
                value="{{ old('pseudo', $user->pseudo) }}"
                class="w-full px-4 py-3 rounded-xl border border-gray-300
                       focus:border-pink-400 focus:ring-pink-400" />

            <x-input-error class="mt-2" :messages="$errors->get('pseudo')" />
        </div>

        <!-- Email -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Email
            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email', $user->email) }}"
                class="w-full px-4 py-3 rounded-xl border border-gray-300
                       focus:border-pink-400 focus:ring-pink-400" />

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="text-sm mt-3 text-gray-700">
                    Your email address is unverified.
                    <button
                        form="send-verification"
                        class="underline text-pink-600 hover:text-pink-700 font-medium">
                        Click here to re-send the verification email.
                    </button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 text-sm font-medium text-green-600">
                        A new verification link has been sent.
                    </p>
                @endif
            @endif
        </div>

        <!-- Bio -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Bio
            </label>

            <input
                type="text"
                name="bio"
                value="{{ old('bio', $user->bio) }}"
                class="w-full px-4 py-3 rounded-xl border border-gray-300
                       focus:border-pink-400 focus:ring-pink-400" />

            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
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

            @if (session('status') === 'profile-updated')
                <p class="text-sm text-gray-600">
                    Saved.
                </p>
            @endif
        </div>

    </form>
</section>
