@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- En-tête de la page -->
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Bienvenue sur notre blog</h1>
        <p class="text-gray-600">Découvrez nos derniers articles</p>
    </div>

    <!-- Liste des articles -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- En-tête de la liste -->
        <div class="bg-gray-50 px-6 py-4 border-b">
            <h2 class="text-xl font-semibold text-gray-800">Articles récents</h2>
        </div>

        <!-- Articles -->
        <div class="divide-y divide-gray-200">
            <!-- Boucle pour afficher chaque article -->
            @foreach($posts as $post)
            <div class="px-6 py-4 hover:bg-gray-50 transition duration-150">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <!-- Titre de l'article -->
                        <h3 class="text-lg font-semibold text-gray-800 mb-1">{{ $post->title }}</h3>
                        
                        <!-- Auteur et date -->
                        <div class="flex items-center text-sm text-gray-500 mb-2">
                            <span class="mr-4">Par {{ $post->user->name }}</span>
                            <span>Publié le {{ $post->created_at->format('d/m/Y') }}</span>
                        </div>
                        
                        <!-- Extrait de l'article -->
                        <p class="text-gray-600 mb-4">
                            {{ Str::limit($post->contenu, 150) }}
                        </p>
                    </div>
                    
                    <!-- Bouton "Lire" -->
                    <div class="ml-4">
                        <a href="{{ route('post.show', $post->id) }}" 
                           class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition duration-200">
                            Lire
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination (si nécessaire) -->
        @if($posts->hasPages())
        <div class="px-6 py-4 bg-gray-50 border-t">
            {{ $posts->links() }}
        </div>
        @endif
    </div>
</div>
@endsection