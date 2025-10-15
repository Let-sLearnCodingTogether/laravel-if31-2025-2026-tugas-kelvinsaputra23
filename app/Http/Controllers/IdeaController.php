<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IdeaController extends Controller
{
    // Lihat semua ide milik user login
    public function index()
    {
        $ideas = Idea::where('user_id', Auth::id())->get();
        return response()->json($ideas);
    }

    // Simpan ide baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string',
            'priority' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        $idea = Idea::create($validated);

        return response()->json(['message' => 'Idea created successfully', 'data' => $idea]);
    }

    // Lihat ide tertentu (hanya pemilik)
    public function show($id)
    {
        $idea = Idea::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return response()->json($idea);
    }

    // Update ide (hanya pemilik)
    public function update(Request $request, $id)
    {
        $idea = Idea::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string',
            'priority' => 'nullable|string',
        ]);

        $idea->update($validated);
        return response()->json(['message' => 'Idea updated successfully', 'data' => $idea]);
    }

    // Hapus ide (hanya pemilik)
    public function destroy($id)
    {
        $idea = Idea::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $idea->delete();
        return response()->json(['message' => 'Idea deleted successfully']);
    }
}
