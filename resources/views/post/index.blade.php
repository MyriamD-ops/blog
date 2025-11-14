<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Poste</title>
</head>
<body>
    <h1>Les postes</h1>

    @foreach ($posts as $post)
    <ul>

        {{$post->id}}
        {{$post->contenu}}
        {{$post->created_at}}
        {{$post->user->name}}
    </ul>
        
    @endforeach


</body>
</html>