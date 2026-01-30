<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mot de passe oublié – LINKUP</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center
             bg-gradient-to-br from-pink-100 via-purple-100 to-blue-100 px-6">

  <!-- Main Card -->
  <div class="w-full max-w-lg bg-white/80 backdrop-blur-xl
              shadow-2xl rounded-3xl p-10 md:p-12">

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <span class="inline-block mb-4 px-4 py-1 text-sm font-semibold
                 text-pink-600 bg-pink-100 rounded-full">
      Mot de passe oublié
    </span>

    <h1 class="text-3xl font-extrabold text-gray-800 mb-4 text-center">
      Réinitialisation
    </h1>

    <p class="text-gray-600 mb-8 text-center">
      Entrez votre adresse email et recevez un lien pour
      réinitialiser votre mot de passe.
    </p>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
      @csrf

      <!-- Email -->
      <div>
        <x-input-label for="email" value="Adresse email" />
        <x-text-input
          id="email"
          class="block h-10 pl-3 w-full rounded-xl border border-black border-gray-300
                 focus:border-pink-400 focus:ring-pink-400"
          type="email"
          name="email"
          :value="old('email')"
          required
          autofocus
        />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
      </div>

      <!-- Button -->
      <button
        class="w-full mt-4 px-8 py-3 rounded-xl
               bg-gradient-to-r from-pink-500 to-purple-600
               text-white font-semibold shadow-lg
               hover:scale-105 transition-transform duration-300">
        Envoyer le lien
      </button>

      <!-- Back to login -->
      <p class="text-center text-sm text-gray-600 mt-4">
        Vous vous souvenez du mot de passe ?
        <a href="{{ route('login') }}"
           class="font-semibold text-purple-600 hover:underline">
          Se connecter
        </a>
      </p>
    </form>

  </div>

</body>
</html>
