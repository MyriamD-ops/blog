<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;

class PostController extends Controller
{
    /**
     * Afficher la liste
     */
   public function index()
    {
        //
        $posts=Post::all();
        return view('post.index',compact('posts')) ;
    }
    

    /*
        // Afficher la liste des posts de l'utilisateur connecté
        public function index()
    {
        $posts = Post::where('user_id', Auth::user()->id)->get();
        return view ('perso', compact('posts'));

    }
    */



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
         return view('post.create') ;
    }

   /**
     * Valider et enregistrer un nouveau post
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'user_id'=> 'required',
            'contenu' => 'required',
        ]);
        $validated['user.id']=Auth::id();

        
        // Enregistrer le post en base de données
        Post::create($validated);

        // Rediriger vers la liste avec un message de succès
        return redirect()->route('user')->with('success', 'Post créé avec succès !');
    }

    /**
     * Afficher un post.
     */
    public function show(Post $post)
    {
        return view('post.show', compact('post')) ;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
       return view('post.create') ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $post = Post::find('$id');
       Post::where('id',8)->update(['title', 'contenu']);
       return redirect()->route('user')->with('succes', 'Post mis à jour');
       
       } 

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('user')->with('success', 'Post supprimé');
    }
}
