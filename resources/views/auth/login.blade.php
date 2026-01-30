<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Créer un compte – LINKUP</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @keyframes float {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }

            100% {
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center
                bg-gradient-to-br from-pink-100 via-purple-100 to-blue-100 px-6">

    <!-- Main Card -->
    <div class="w-full max-w-5xl bg-white/80 backdrop-blur-xl
                    shadow-2xl rounded-3xl p-10 md:p-14
                    flex flex-col-reverse md:flex-row gap-12 items-center">

        <!-- FORM SECTION -->
        <div class="flex-1 w-full">

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <span class="inline-block mb-4 px-4 py-1 text-sm font-semibold
                             text-pink-600 bg-pink-100 rounded-full">
                Bienvenue sur LINKUP
            </span>

            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-800 mb-4">
                Connexion
            </h1>

            <p class="text-gray-600 mb-8">
                Accédez à votre espace personnel en toute sécurité.
            </p>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <x-input-label for="email" value="Adresse email" />
                    <x-text-input
                        id="email"
                        class="block h-10 pl-3 border border-black w-full rounded-xl border-gray-300
                                   focus:border-pink-400 focus:ring-pink-400"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus
                        autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" value="Mot de passe" />
                    <x-text-input
                        id="password"
                        class="block h-10 pl-3 border border-black  w-full rounded-xl border-gray-300
                                   focus:border-pink-400 focus:ring-pink-400"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember -->
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center text-sm text-gray-600">
                        <input id="remember_me"
                            type="checkbox"
                            class="rounded h-10 border border-black border-gray-300 text-pink-500 focus:ring-pink-400"
                            name="remember">
                        <span class="ml-2">Se souvenir de moi</span>
                    </label>

                    @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-purple-600 hover:underline"
                        href="{{ route('password.request') }}">
                        Mot de passe oublié ?
                    </a>
                    @endif
                </div>

                <!-- Button -->
                <button
                    class="w-full mt-4 px-8 py-3 rounded-xl
                               bg-gradient-to-r from-pink-500 to-purple-600
                               text-white font-semibold shadow-lg
                               hover:scale-105 transition-transform duration-300">
                    Se connecter
                </button>

                <!-- Register -->
                <p class="text-center text-sm text-gray-600 mt-4">
                    Pas encore de compte ?
                    <a href="{{ route('register') }}"
                        class="font-semibold text-purple-600 hover:underline">
                        Créer un compte
                    </a>
                </p>
            </form>
        </div>

        <!-- IMAGE SECTION -->
        <div class="flex-1 flex justify-center">
            <img
                src="https://cdn-icons-png.flaticon.com/512/4140/4140048.png"
                class="w-full max-w-md animate-[float_4s_ease-in-out_infinite]">
        </div>

    </div>
</body>