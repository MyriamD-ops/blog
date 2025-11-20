<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){

    $users = User::where('id', Auth::user()->id)->get();
    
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



  public function postsByUser()
{
    $users = User::with('posts')->get(); // récupère chaque user avec ses posts
    return view('perso', compact('post'));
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
        $validated['user.id']=Auth::id();

        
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
    public function edit($id)
    {
        
    $user =User::findOrFail($id);
    
    return view('user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $id)
     {
        $user = User::find($id);
       User::where('id', 8)->update(['name','email','contenu']);
      
        return redirect()->route('user')->with('success', 'Tâche mise à jour !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
       $user->delete();
       return redirect()->route('user')->whith('success', 'post mis à jour');
    }
}
