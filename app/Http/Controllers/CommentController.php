<?php

namespace App\Http\Controllers;

use App\Models\Post;
//use Illuminate\Container\Attributes\Auth;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $comments = Comment::all();
        return view('comment.index', compact('comments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'contenu' => 'required',
            'post_id' => 'required|exists:posts,id',
        ]);

        $validated['user_id'] = Auth::id();
        Comment::create($validated);

        return redirect()->route('post.index')->with('succes', 'Comment créé avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Comment $comment)
    {
        return view('comment.show', compact('comment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('commment.create');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, comment $comment)
    {
        $comment = Comment::find('$id');
        Comment::where('id',8)->update(['contenu']);
        return redirect()->route('post.index')->with('succes', 'Commentaire mis à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();
        return redirect()->route('user')->with('succes', 'Commentaire supprimé');
    }
}
