<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Réinitialiser le mot de passe – LINKUP</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center
             bg-gradient-to-br from-pink-100 via-purple-100 to-blue-100 px-6">

    <!-- Card -->
    <div class="w-full max-w-lg bg-white/80 backdrop-blur-xl
                shadow-2xl rounded-3xl p-10 md:p-12">

        <span class="inline-block mb-4 px-4 py-1 text-sm font-semibold
                     text-pink-600 bg-pink-100 rounded-full">
            Nouveau mot de passe
        </span>

        <h1 class="text-3xl font-extrabold text-gray-800 mb-4">
            Réinitialisation
        </h1>

        <p class="text-gray-600 mb-8">
            Choisissez un nouveau mot de passe sécurisé pour votre compte.
        </p>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
            @csrf

            <!-- Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email -->
            <div>
                <x-input-label for="email" value="Adresse email" />
                <x-text-input
                    id="email"
                    class="block h-10 pl-3 w-full rounded-xl border border-gray-300
                           focus:border-pink-400 focus:ring-pink-400"
                    type="email"
                    name="email"
                    :value="old('email', $request->email)"
                    required
                    autofocus
                    autocomplete="username"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" value="Nouveau mot de passe" />
                <x-text-input
                    id="password"
                    class="block h-10 pl-3 w-full rounded-xl border border-gray-300
                           focus:border-pink-400 focus:ring-pink-400"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
                <x-text-input
                    id="password_confirmation"
                    class="block h-10 pl-3 w-full rounded-xl border border-gray-300
                           focus:border-pink-400 focus:ring-pink-400"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <!-- Button -->
            <button
                class="w-full mt-4 px-8 py-3 rounded-xl
                       bg-gradient-to-r from-pink-500 to-purple-600
                       text-white font-semibold shadow-lg
                       hover:scale-105 transition-transform duration-300">
                Réinitialiser le mot de passe
            </button>
        </form>
    </div>

</body>
</html>
