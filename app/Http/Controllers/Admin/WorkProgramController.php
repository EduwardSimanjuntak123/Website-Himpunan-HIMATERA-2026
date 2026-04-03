<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkProgramController extends Controller
{
    public function index()
    {
        $programs = WorkProgram::latest()->paginate(10);
        return view('admin.work-programs.index', ['programs' => $programs]);
    }

    public function create()
    {
        return view('admin.work-programs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('work-programs', 'public');
            $validated['image'] = $path;
        }

        $validated['user_id'] = Auth::id();
        WorkProgram::create($validated);

        return redirect()->route('admin.work-programs.index')->with('success', 'Program kerja berhasil ditambahkan');
    }

    public function show(WorkProgram $workProgram)
    {
        return view('admin.work-programs.show', ['program' => $workProgram]);
    }

    public function edit(WorkProgram $workProgram)
    {
        return view('admin.work-programs.edit', ['program' => $workProgram]);
    }

    public function update(Request $request, WorkProgram $workProgram)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('work-programs', 'public');
            $validated['image'] = $path;
        }

        $workProgram->update($validated);

        return redirect()->route('admin.work-programs.index')->with('success', 'Program kerja berhasil diupdate');
    }

    public function destroy(WorkProgram $workProgram)
    {
        $workProgram->delete();
        return redirect()->route('admin.work-programs.index')->with('success', 'Program kerja berhasil dihapus');
    }
}
