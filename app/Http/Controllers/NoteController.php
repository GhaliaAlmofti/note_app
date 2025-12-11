<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;

use function Laravel\Prompts\note;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nots = Note::all();
        return response()->json($nots);
        //  dd("Hello from API (note controller)") ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $input = $request->validate([
        'title' => 'required','min:30' , 'max:255',
        'description' => 'nullable|string',
        'user_id' => 'required|integer',
        'is_checked' => 'boolean',
       ]);
       Note::create($input);
       return response()->json([
        'message' => 'Note created successfully',
       ], 201);
    }

    /**
     * Display the specified resource.
     */
   public function show(string $id)
    {
        // Load Note, its subnotes, AND its comments
        $note = Note::with(['subnotes', 'comments'])->findOrFail($id);
        return response()->json($note);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $note = Note::findOrFail($id);

        $data = $request->validate([
            'title' => 'sometimes|string|max:255',
            'desc' => 'nullable|string',
            'is_checked' => 'boolean',
            'user_id' => 'integer',
        ]);

        $note->update($data);

        return response()->json($note);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $note = Note::findOrFail($id);
        $note->delete();

        return response()->json(['message' => 'Note deleted successfully']);

    }
}
