@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- En-tête de la page utilisateur -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Espace Utilisateur</h1>
        <p class="text-gray-600">Gérez vos informations, articles et commentaires</p>
    </div>

    <!-- Sections de l'espace utilisateur -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Colonne 1: Informations utilisateur -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-blue-600 text-white px-6 py-4">
                <h2 class="text-xl font-semibold">Mes informations</h2>
            </div>
            <div class="p-6">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-medium mb-1">Nom</label>
                    <p class="text-gray-800">{{ $user->name }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-medium mb-1">Email</label>
                    <p class="text-gray-800">{{ $user->email }}</p>
                </div>
                <div class="mt-6">
                    <a href="{{ route('user.edit') }}" 
                       class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition duration-200">
                        Modifier mes informations
                    </a>
                </div>
            </div>
        </div>

        <!-- Colonne 2: Articles de l'utilisateur -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden lg:col-span-2">
            <div class="bg-green-600 text-white px-6 py-4 flex justify-between items-center">
                <h2 class="text-xl font-semibold">Mes articles</h2>
                <a href="{{ route('post.create') }}" 
                   class="bg-green-700 hover:bg-green-800 text-white px-3 py-1 rounded text-sm transition duration-200">
                    Nouvel article
                </a>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($userArticles as $article)
                <div class="p-6">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-lg font-semibold text-gray-800">{{ $article->title }}</h3>
                        <span class="text-sm text-gray-500">{{ $article->created_at->format('d/m/Y') }}</span>
                    </div>
                    <p class="text-gray-600 mb-4">{{ Str::limit($article->content, 100) }}</p>
                    <div class="flex space-x-2">
                        <!-- Bouton Modifier -->
                        <a href="{{ route('article.edit', $article->id) }}" 
                           class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition duration-200">
                            Modifier
                        </a>
                        <!-- Bouton Supprimer -->
                        <form action="{{ route('article.destroy', $article->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button 
                                type="submit" 
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition duration-200"
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')"
                            >
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
                
                <!-- Message si aucun article -->
                @if($userArticles->isEmpty())
                <div class="p-8 text-center text-gray-500">
                    Vous n'avez pas encore publié d'articles.
                    <a href="{{ route('article.create') }}" class="text-blue-600 hover:text-blue-800 ml-1">
                        Créer votre premier article
                    </a>
                </div>
                @endif
            </div>
            
            <!-- Pagination pour les articles -->
            @if($userArticles->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t">
                {{ $userArticles->links() }}
            </div>
            @endif
        </div>

        <!-- Colonne 3: Commentaires de l'utilisateur -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden lg:col-span-3">
            <div class="bg-purple-600 text-white px-6 py-4">
                <h2 class="text-xl font-semibold">Mes commentaires</h2>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($userComments as $comment)
                <div class="p-6">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h3 class="font-medium text-gray-800">
                                Sur l'article: 
                                <a href="{{ route('article.show', $comment->article->id) }}" class="text-blue-600 hover:text-blue-800">
                                    {{ $comment->article->title }}
                                </a>
                            </h3>
                            <span class="text-sm text-gray-500">{{ $comment->created_at->format('d/m/Y à H:i') }}</span>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-4">{{ $comment->content }}</p>
                    <div class="flex space-x-2">
                        <!-- Bouton Modifier -->
                        <a href="{{ route('comment.edit', $comment->id) }}" 
                           class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition duration-200">
                            Modifier
                        </a>
                        <!-- Bouton Supprimer -->
                        <form action="{{ route('comment.destroy', $comment->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button 
                                type="submit" 
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition duration-200"
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce commentaire ?')"
                            >
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
                
                <!-- Message si aucun commentaire -->
                @if($userComments->isEmpty())
                <div class="p-8 text-center text-gray-500">
                    Vous n'avez pas encore publié de commentaires.
                </div>
                @endif
            </div>
            
            <!-- Pagination pour les commentaires -->
            @if($userComments->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t">
                {{ $userComments->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection