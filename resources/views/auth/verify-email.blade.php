<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification Email – LINKUP</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center
             bg-gradient-to-br from-pink-100 via-purple-100 to-blue-100 px-6">

    <!-- Card -->
    <div class="w-full max-w-lg bg-white/80 backdrop-blur-xl
                shadow-2xl rounded-3xl p-10 md:p-12">

        <span class="inline-block mb-4 px-4 py-1 text-sm font-semibold
                     text-pink-600 bg-pink-100 rounded-full">
            Vérification email
        </span>

        <h1 class="text-3xl font-extrabold text-gray-800 mb-4">
            Confirme ton adresse
        </h1>

        <p class="text-gray-600 mb-6 text-sm leading-relaxed">
            Merci pour ton inscription. Avant de commencer, vérifie ton adresse
            email en cliquant sur le lien que nous venons de t’envoyer.
            Si tu n’as rien reçu, tu peux renvoyer l’email.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-6 text-sm font-medium text-green-600 bg-green-100 px-4 py-2 rounded-xl">
                Un nouveau lien de vérification a été envoyé.
            </div>
        @endif

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-4 mt-6">

            <!-- Resend -->
            <form method="POST" action="{{ route('verification.send') }}" class="flex-1">
                @csrf
                <button
                    class="w-full px-6 py-3 rounded-xl
                           bg-gradient-to-r from-pink-500 to-purple-600
                           text-white font-semibold shadow-lg
                           hover:scale-105 transition-transform duration-300">
                    Renvoyer l’email
                </button>
            </form>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}" class="flex-1">
                @csrf
                <button
                    type="submit"
                    class="w-full px-6 py-3 rounded-xl
                           border border-gray-300 text-gray-700 font-semibold
                           hover:bg-gray-100 transition">
                    Se déconnecter
                </button>
            </form>
        </div>

    </div>

</body>
</html>
