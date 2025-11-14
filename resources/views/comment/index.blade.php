<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Comment</title>
</head>
<body>
 @foreach ($comments as $comment )
    <ul>

   {{$comment->contenu}} <br> {{$comment->user->name}}

    </ul>
   
     
    @endforeach
</body>
</html>