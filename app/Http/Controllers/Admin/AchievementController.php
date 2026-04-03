<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::latest()->paginate(10);
        return view('admin.achievements.index', ['achievements' => $achievements]);
    }

    public function create()
    {
        return view('admin.achievements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'year' => 'nullable|numeric|min:1900|max:' . date('Y'),
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('achievements', 'public');
            $validated['image'] = $path;
        }

        $validated['user_id'] = Auth::id();
        Achievement::create($validated);

        return redirect()->route('admin.achievements.index')->with('success', 'Pencapaian berhasil ditambahkan');
    }

    public function show(Achievement $achievement)
    {
        return view('admin.achievements.show', ['achievement' => $achievement]);
    }

    public function edit(Achievement $achievement)
    {
        return view('admin.achievements.edit', ['achievement' => $achievement]);
    }

    public function update(Request $request, Achievement $achievement)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'year' => 'nullable|numeric|min:1900|max:' . date('Y'),
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('achievements', 'public');
            $validated['image'] = $path;
        }

        $achievement->update($validated);

        return redirect()->route('admin.achievements.index')->with('success', 'Pencapaian berhasil diupdate');
    }

    public function destroy(Achievement $achievement)
    {
        $achievement->delete();
        return redirect()->route('admin.achievements.index')->with('success', 'Pencapaian berhasil dihapus');
    }
}
