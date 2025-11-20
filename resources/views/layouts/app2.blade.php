<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Mon Blog Laravel</title>
    <!-- Intégration de Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="/" class="text-xl font-bold">Mon Blog</a>
                
                <!-- Liens de navigation -->
                <div class="flex space-x-4">
                    <!-- Lien Dashboard -->
                    <a href="/dashboard" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                        Dashboard
                    </a>
                    
                    <!-- Lien Espace Administrateur -->
                    <a href="/admin" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                        Espace Administrateur
                    </a>
                    
                    <!-- Lien Espace Utilisateur -->
                    <a href="/user" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                        Espace Utilisateur
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Pied de page -->
    <footer class="bg-gray-800 text-white py-6 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} Mon Blog Laravel. Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>