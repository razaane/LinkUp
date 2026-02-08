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

<body class="bg-gradient-to-br from-pink-100 via-purple-100 to-blue-100 min-h-screen flex items-center justify-center">

  <div class="w-full px-6">

    <!-- Main Card -->
    <div class="max-w-5xl mx-auto bg-white/80 backdrop-blur-xl shadow-2xl rounded-3xl p-10 md:p-14
                flex flex-col-reverse md:flex-row items-center gap-12">

      <!-- FORM SECTION -->
      <div class="flex-1 w-full">

        <span class="inline-block mb-4 px-4 py-1 text-sm font-semibold text-pink-600 bg-pink-100 rounded-full">
          Rejoindre LINKUP
        </span>

        <h1 class="text-3xl md:text-4xl font-extrabold text-gray-800 mb-4">
          Créez votre compte
        </h1>

        <p class="text-gray-600 mb-8">
          Commencez votre expérience en créant un profil sécurisé et personnalisé.
        </p>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
          @csrf
          <!-- Name --> 
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Nom complet
            </label>
            <input type="text" name="name"
              class="w-full h-10 pl-3 border border-black rounded-xl border-gray-300 focus:border-pink-400 focus:ring-pink-400"
              placeholder="Votre nom"
              required>
          </div>

          <!-- PseudoName --> 
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              PseudoName
            </label>
            <input type="text" name="pseudo"
              class="w-full h-10 pl-3 border border-black rounded-xl border-gray-300 focus:border-pink-400 focus:ring-pink-400"
              placeholder="Votre pseudo nom"
              required>
          </div>

          <!-- Email -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Adresse email
            </label>
            <input type="email"
              class="w-full h-10 border pl-3 border-black rounded-xl border-gray-300 focus:border-pink-400 focus:ring-pink-400"
              placeholder="exemple@email.com"
              name="email"
              required>
          </div>

          <!-- Password -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Mot de passe
            </label>
            <input type="password"
              class="w-full h-10 pl-3 border border-black rounded-xl border-gray-300 focus:border-pink-400 focus:ring-pink-400"
              placeholder="••••••••"
              name="password"
              required>
          </div>

          <!-- Confirm -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Confirmer le mot de passe
            </label>
            <input type="password"
              class="w-full h-10 pl-3 border border-black rounded-xl border-gray-300 focus:border-pink-400 focus:ring-pink-400"
              placeholder="••••••••"
              name="password_confirmation"
              required>
          </div>

          <!-- Button -->
          <button
            class="w-full mt-4 px-8 py-3 rounded-xl
                   bg-gradient-to-r from-pink-500 to-purple-600
                   text-white font-semibold shadow-lg
                   hover:scale-105 transition-transform duration-300">
            Créer mon compte
          </button>

          <!-- Login -->
          <p class="text-center text-sm text-gray-600 mt-4">
            Déjà inscrite ?
            <a href="/login" class="font-semibold text-purple-600 hover:underline">
              Se connecter
            </a>
          </p>

        </form>
      </div>

      <!-- IMAGE SECTION -->
      <div class="flex-1 flex justify-center">
        <img
          src="https://cdn-icons-png.flaticon.com/512/4140/4140048.png"
          alt="Illustration inscription"
          class="w-full max-w-md animate-[float_4s_ease-in-out_infinite]"/>

      </div>

    </div>

    <!-- Footer -->
    <footer class="mt-10 text-center text-sm text-gray-500">
      © 2026 <span class="font-semibold text-gray-700">LINKUP</span>. Tous droits réservés.
    </footer>

  </div>

</body>

</html>