<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function index()
    {
        $divisions = Division::latest()->paginate(10);
        return view('admin.divisions.index', ['divisions' => $divisions]);
    }

    public function create()
    {
        return view('admin.divisions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'responsibilities' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('divisions', 'public');
            $validated['image'] = $path;
        }

        Division::create($validated);

        return redirect()->route('admin.divisions.index')->with('success', 'Divisi berhasil ditambahkan');
    }

    public function show(Division $division)
    {
        return view('admin.divisions.show', ['division' => $division]);
    }

    public function edit(Division $division)
    {
        return view('admin.divisions.edit', ['division' => $division]);
    }

    public function update(Request $request, Division $division)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'responsibilities' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('divisions', 'public');
            $validated['image'] = $path;
        }

        $division->update($validated);

        return redirect()->route('admin.divisions.index')->with('success', 'Divisi berhasil diupdate');
    }

    public function destroy(Division $division)
    {
        $division->delete();
        return redirect()->route('admin.divisions.index')->with('success', 'Divisi berhasil dihapus');
    }
}
