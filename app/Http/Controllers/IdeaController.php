<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Idea;

class IdeaController extends Controller
{
    public function index()
    {
        return Idea::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'status' => 'required',
            'priority' => 'required',
        ]);

        $idea = Idea::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'priority' => $request->priority,
            'user_id' => $request->user()->id,
        ]);

        return response()->json($idea, 201);
    }

    public function show($id)
    {
        return Idea::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $idea = Idea::findOrFail($id);
        $idea->update($request->all());
        return response()->json($idea);
    }

    public function destroy($id)
    {
        $idea = Idea::findOrFail($id);
        $idea->delete();
        return response()->json(['message' => 'Idea deleted successfully']);
    }
}
