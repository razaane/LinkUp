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

<body class="min-h-screen
                bg-gradient-to-br from-pink-100 via-purple-100 to-blue-100 px-6">

    <div class="flex">

        <!-- SIDEBAR -->
        <aside class=" mr-5  w-80 min-h-screen rounded-2xl bg-white/70 backdrop-blur-xl
                          shadow-xl px-6 py-8 hidden md:flex flex-col">

            

            <div class="text-center mb-10">
                <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-r
                                from-pink-500 to-purple-600 flex items-center justify-center
                                text-white text-3xl font-bold">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <h3 class="mt-4 font-semibold text-gray-800">
                    {{ Auth::user()->name }}
                </h3>
                <p class="text-sm text-gray-500">
                    {{ Auth::user()->email }}
                </p>
            </div>

            <!-- Menu -->
            <nav class="flex-1 space-y-4">
                <a href="{{ route('profile.edit') }}"
                    class="block px-4 py-2 rounded-xl text-gray-700
                              hover:bg-pink-100 font-medium">
                    Profil
                </a>

                <a href="{{ route('dashboard') }}"
                    class="block px-4 py-2 rounded-xl text-gray-700
                              hover:bg-pink-100 font-medium">
                    Dashboard
                </a>

                <a href="#"
                    class="block px-4 py-2 rounded-xl text-gray-700
                              hover:bg-pink-100 font-medium">
                    Mes amis
                </a>

                <a href="#"
                    class="block px-4 py-2 rounded-xl text-gray-700
                              hover:bg-pink-100 font-medium">
                    Paramètres
                </a>
            </nav>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="w-full mt-6 px-4 py-2 rounded-xl
                               border border-gray-300 text-gray-700
                               hover:bg-gray-100 transition">
                    Se déconnecter
                </button>
            </form>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 px-6 py-10">

            <!-- Header -->
            <h1 class="text-3xl font-extrabold text-gray-800 text-center mb-10">
                Bienvenue sur LINKUP 👋
            </h1>

         

            <!-- SEARCH CARD -->
            <div class="max-w-2xl mx-auto bg-white/80 backdrop-blur-xl
                            shadow-2xl rounded-3xl p-8">

                <p class="text-center text-gray-600 mb-6">
                    Recherche des utilisateurs ou tes amis
                </p>

                <form method="GET" action="/search" class="flex gap-3">
                    <input
                        type="text"
                        name="search"
                        placeholder="Rechercher par nom ou email..."
                        class="flex-1 px-4 py-3 rounded-xl border border-gray-300
                                   focus:border-pink-400 focus:ring-pink-400" />

                    <button
                        class="px-6 py-3 rounded-xl
                                   bg-gradient-to-r from-pink-500 to-purple-600
                                   text-white font-semibold shadow-lg
                                   hover:scale-105 transition-transform duration-300">
                        Rechercher
                    </button>
                </form>
            </div>

        </main>

    </div>
    </div>

</body>

</html>