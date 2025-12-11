<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\subnote;

class subNoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $nots = subNote::all();
        return response()->json($nots);
    }

    /**
     * Store a newly created resource in storage.
     */
    // In App\Http\Controllers\subNoteController.php

public function store(Request $request)
{
   $input = $request->validate([
   
    'sub_description' => 'required|string',
    'is_checked' => 'nullable|boolean', 
    'note_id' => 'required|integer|exists:notes,id',
   ]);
   
   subnote::create($input); 
   
   return response()->json([
    'message' => 'Note created successfully',
   ], 201);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
          {
        return subNote::findOrFail($id);
    }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $note = subNote::findOrFail($id);

        $data = $request->validate([
        'id' => 'required|integer',
        'sub_description' => 'nullable|string',
        'is_checked' => 'boolean',
        'note_id' => 'required|integer',
        ]);

        $note->update($data);

        return response()->json($note);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $note = subNote::findOrFail($id);
        $note->delete();

        return response()->json(['message' => 'Note deleted successfully']);
    }
    
}
