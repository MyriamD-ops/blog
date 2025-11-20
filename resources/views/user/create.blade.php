@extends('layouts.app')

@section('content')
    <title>Ajouter un utilisateur</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        form {
            max-width: 600px;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        textarea {
            min-height: 150px;
            resize: vertical;
        }
        button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
        a {
            text-decoration: none;
            color: #007bff;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Ajouter un utilisateur</h1>
    
    <form action="{{route('users.store')}}" method="POST">
        <!-- TODO: Ajouter un token CSRF -->
        @csrf
       

        
        <label for="name">NOM</label>
        <input type="text" id="name" name="name" placeholder="Entrez le nom">
        
        <!-- TODO: Ajouter un input pour l'email -->
        <label for="email">Email</label>
         <input type="text" id="email" name="email" placeholder="Entrez l'adresse email">

         
        <!-- TODO: Ajouter un textarea pour le contenu -->
        <label for="role">Rôle</label>
        <input type="text" id="role" name="role" placeholder="Entrez le rôle">

        <button type="submit">Ajouter</button>
    </form>
    
    <a href="{{route('user.index')}}">Retour à la liste</a>
    
</body>
</html>