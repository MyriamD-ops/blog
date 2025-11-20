<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Mon Blog Laravel') }}</title>

    <!-- Intégration de Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Scripts Laravel (vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="/" class="text-xl font-bold">{{ config('app.name', 'Mon Blog') }}</a>
                
                <!-- Liens de navigation -->
                <div class="flex space-x-4">
                    <a href="/dashboard" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                        Dashboard
                    </a>
                    <a href="/admin" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                        Espace Administrateur
                    </a>
                    <a href="/users" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                       Utilisateurs
                    </a>

                    <!-- 🔑 Auth links -->
                    @guest
                        <a href="{{ route('login') }}" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                            Connexion
                        </a>
                        <a href="{{ route('register') }}" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                            Inscription
                        </a>
                    @else
                        <span class="px-3">{{ Auth::user()->name }}</span>
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                            Déconnexion
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')   {{-- pour les vues classiques --}}
        {{ $slot ?? '' }}   {{-- pour Breeze/Jetstream --}}
    </main>

    <!-- Pied de page -->
    <footer class="bg-gray-800 text-white py-6 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} Mon Blog Laravel. Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>
