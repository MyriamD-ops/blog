@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Bouton de retour -->
    <div class="mb-4">
        <a href="/" class="inline-flex items-center text-blue-600 hover:text-blue-800">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour aux posts
        </a>
    </div>

    <!-- Article -->
    <article class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
        <!-- En-tête du post -->
        <div class="px-6 py-4 border-b">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $post->title }}</h1>
            <div class="flex items-center text-sm text-gray-500">
                <span class="mr-4">Par {{ $post->user->name }}</span>
             
            </div>
        </div>

        <!-- Contenu du post -->
        <div class="px-6 py-4">
            <div class="prose max-w-none">
                {!! nl2br(e($post->contenu)) !!}
            </div>
        </div>
    </article>

    <!-- Section commentaires -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- En-tête des commentaires -->
        <div class="px-6 py-4 border-b">
            <h2 class="text-xl font-semibold text-gray-800">
                Commentaires ({{ $post->comments->count() }})
            </h2>
        </div>

        <!-- Liste des commentaires -->
        <div class="divide-y divide-gray-200">
            @foreach($post->comments as $comment)
            <div class="px-6 py-4">
                <div class="flex justify-between items-start mb-2">
                    <div class="font-medium text-gray-800">{{ $comment->user->name }}</div>
                   
                </div>
                <p class="text-gray-600">{{ $comment->contenu }}</p>
            </div>
            @endforeach
            
            <!-- Message si aucun commentaire -->
            @if($post->comments->isEmpty())
            <div class="px-6 py-8 text-center text-gray-500">
                Aucun commentaire pour le moment. Soyez le premier à commenter !
            </div>
            @endif
        </div>

        <!-- Formulaire pour poster un commentaire -->
        <div class="px-6 py-4 bg-gray-50">
            <h3 class="text-lg font-medium text-gray-800 mb-4">Laisser un commentaire</h3>
            
            <!-- Afficher les erreurs de validation -->
            @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            
            <!-- Message de succès -->
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
            @endif
            
            <!-- Formulaire -->
            <form action="{{ route('comment.store', $post->id) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="content" class="block text-gray-700 text-sm font-medium mb-2">
                        Votre commentaire
                    </label>

                   
                
                <div class="mb-4">
                    <label for="post_id" class="block text-black/80 text-sm mb-2">Identifiant du post</label>
                    <input type="text" id="post_id" name='post_id' placeholder="Entrez l'identifiant du post" 
                           class="w-full bg-white/10  text-black rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-white/30 placeholder-white/60">
                </div>

                    <textarea 
                       
                        name="contenu" 
                        rows="4" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Partagez votre avis..."
                        required
                    >{{ old('contenu') }}</textarea>
                </div>
                <button 
                    type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition duration-200"
                >
                    Poster le commentaire
                </button>
            </form>
        </div>
    </div>
</div>
@endsection