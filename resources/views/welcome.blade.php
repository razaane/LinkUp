<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bienvenue sur LINKUP</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    @keyframes float {
      0% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
      100% { transform: translateY(0); }
    }
  </style>
</head>

<body class="bg-gradient-to-br from-pink-100 via-purple-100 to-blue-100 min-h-screen flex items-center justify-center">

  <!-- Main Container -->
  <div class="w-full px-6">

    <!-- Card -->
    <div class="max-w-5xl mx-auto bg-white/80 backdrop-blur-xl shadow-2xl rounded-3xl p-10 md:p-14 flex flex-col md:flex-row items-center gap-12">

      <!-- Text Section -->
      <div class="flex-1 text-center md:text-left">

        <span class="inline-block mb-4 px-4 py-1 text-sm font-semibold text-pink-600 bg-pink-100 rounded-full">
          Connect · Discover · Grow
        </span>

        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 leading-tight mb-6">
          Bienvenue sur <br>
          <span class="bg-gradient-to-r from-pink-500 to-purple-600 bg-clip-text text-transparent">
            LINKUP
          </span>
        </h1>

        <p class="text-gray-600 text-lg mb-8">
          Une plateforme sécurisée et élégante pour créer votre profil,
          retrouver d’autres membres et développer des connexions authentiques.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
          <a href="/register"
             class="px-8 py-3 rounded-xl bg-gradient-to-r from-pink-500 to-purple-600 text-white font-semibold shadow-lg hover:scale-105 transition-transform duration-300">
            Créer un compte
          </a>

          <a href="/login"
             class="px-8 py-3 rounded-xl border-2 border-purple-400 text-purple-600 font-semibold hover:bg-purple-50 transition">
            Se connecter
          </a>
        </div>
      </div>

      <!-- Image Section (Girls Illustration) -->
      <div class="flex-1 flex justify-center">
  <img
    src="https://cdn-icons-png.flaticon.com/512/5363/5363451.png"
    alt="Illustration femme interactive"
    class="w-full max-w-sm animate-[float_4s_ease-in-out_infinite]"
  />
</div>

    </div>

    <!-- Footer -->
    <footer class="mt-10 text-center text-sm text-gray-500">
      © 2026 <span class="font-semibold text-gray-700">LINKUP</span>. Tous droits réservés.
    </footer>

  </div>

</body>
</html>
