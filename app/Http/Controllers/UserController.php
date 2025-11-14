<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;



class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){

    $users = User::all();
    
    return view('user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('user.create');
    }



  public function tasksByUser()
{
    $users = User::with('posts')->get(); // récupère chaque user avec ses posts
    return view('users.posts', compact('posts'));
}






    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //// Validation des données
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
        ]);

        // Enregistrer le post en base de données
        User::create($validated);

        // Rediriger vers la liste avec un message de succès
        return redirect()->route('users.index')->with('success', 'Post créé avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //

        return view('user.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
