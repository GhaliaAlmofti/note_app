<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function index() { return response()->json(Comment::all()); }

    public function store(Request $request)
    {
       $validatedData = $request->validate([
            'body' => 'required|string|max:1000',
            'note_id' => 'required|integer|exists:notes,id',
            'user_id' => 'required|integer|exists:users,id', 
       ]);
       
       $comment = Comment::create($validatedData);

       return response()->json([
           'message' => 'Comment created successfully',
           'comment' => $comment
       ], 201);
    }

    public function show(string $id) { return response()->json(Comment::findOrFail($id)); }

    public function update(Request $request, string $id)
    {
        $comment = Comment::findOrFail($id);
        $validatedData = $request->validate(['body' => 'sometimes|string|max:1000']);
        $comment->update($validatedData);
        return response()->json($comment);
    }

    public function destroy(string $id)
    {
        Comment::findOrFail($id)->delete();
        return response()->json(['message' => 'Comment deleted successfully'], 204);
    }
}