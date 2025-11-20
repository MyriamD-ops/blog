<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profil Utilisateur</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-900 to-blue-500 min-h-screen flex items-center justify-center font-sans">

    <div class="bg-white rounded-2xl shadow-xl p-8 w-full max-w-lg">
        <!-- En-tête -->
        <div class="flex items-center space-x-4 mb-6">
            <div class="w-16 h-16 bg-blue-200 rounded-full flex items-center justify-center text-2xl font-bold text-blue-900">
                {{ strtoupper(substr($user->name,0,1)) }}
            </div>
            <div>
                <h1 class="text-2xl font-semibold text-gray-800">{{ $user->name }}</h1>
                <p class="text-gray-500">{{ $user->email }}</p>
            </div>
        </div>

        <!-- Infos principales -->
        <ul class="space-y-2 mb-6">
            <li class="flex justify-between text-gray-700">
                <span class="font-medium">Identifiant :</span> {{ $user->id }}
            </li>
             <li class="flex justify-between text-gray-700">
                <span class="font-medium">Rôle :</span> {{ $user->role }}
            </li>
            <li class="flex justify-between text-gray-700">
                <span class="font-medium">Email :</span> {{ $user->email }}
            </li>
        </ul>

        <!-- Posts -->
        <h2 class="text-lg font-semibold text-gray-800 mb-2">📌 Posts</h2>
        <ul class="space-y-2 mb-6">
            @forelse($user->posts as $post)
             <li class="bg-blue-50 p-3 rounded-lg shadow-sm">
                    <span class="font-medium text-blue-900">{{ $post->title}}</span>
                </li>   
           
            @empty
                <li class="text-gray-500 italic">Aucun post pour le moment.</li>
            @endforelse
        </ul>
       
        <!-- Commentaires -->
        <h2 class="text-lg font-semibold text-gray-800 mb-2">💬 Commentaires </h2>
        <ul class="space-y-2">
            @forelse($user->comments as $comment)
                     @dd($comment)
                <li class="bg-green-50 p-3 rounded-lg shadow-sm">{{$comment->user->name}} a commenté
                    <span class="text-gray-700"> le post {{$comment->post_id}} <br> {{$comment->posts->title}} </span> <br>
                 </li>
            @empty
                <li class="text-gray-500 italic">Aucun commentaire pour le moment.</li>
            @endforelse
        </ul>
    </div>
</body>
</html>
