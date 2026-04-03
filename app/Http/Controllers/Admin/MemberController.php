<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Division;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::with('division')->latest()->paginate(10);
        return view('admin.members.index', ['members' => $members]);
    }

    public function create()
    {
        $divisions = Division::all();
        return view('admin.members.create', ['divisions' => $divisions]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'position_level' => 'nullable|string|in:ketua,wakil,bendahara,sekretaris,anggota',
            'division_id' => 'nullable|exists:divisions,id',
            'angkatan' => 'nullable|string|max:4',
            'bio' => 'nullable|string',
            'contact' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ], [
            'image.max' => 'Foto divisi tidak boleh lebih besar dari 2MB.',
            'photo.max' => 'Foto profil tidak boleh lebih besar dari 2MB.',
            'image.mimes' => 'Format foto divisi harus berupa: JPEG, PNG, JPG, atau GIF.',
            'photo.mimes' => 'Format foto profil harus berupa: JPEG, PNG, JPG, atau GIF.'
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('members', 'public');
            $validated['image'] = $path;
        }

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('members/photos', 'public');
            $validated['photo'] = $path;
        }

        Member::create($validated);

        return redirect()->route('admin.members.index')->with('success', 'Anggota berhasil ditambahkan');
    }

    public function show(Member $member)
    {
        return view('admin.members.show', ['member' => $member]);
    }

    public function edit(Member $member)
    {
        $divisions = Division::all();
        return view('admin.members.edit', ['member' => $member, 'divisions' => $divisions]);
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'position_level' => 'nullable|string|in:ketua,wakil,bendahara,sekretaris,anggota',
            'division_id' => 'nullable|exists:divisions,id',
            'angkatan' => 'nullable|string|max:4',
            'bio' => 'nullable|string',
            'contact' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ], [
            'image.max' => 'Foto divisi tidak boleh lebih besar dari 2MB.',
            'photo.max' => 'Foto profil tidak boleh lebih besar dari 2MB.',
            'image.mimes' => 'Format foto divisi harus berupa: JPEG, PNG, JPG, atau GIF.',
            'photo.mimes' => 'Format foto profil harus berupa: JPEG, PNG, JPG, atau GIF.'
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('members', 'public');
            $validated['image'] = $path;
        }

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('members/photos', 'public');
            $validated['photo'] = $path;
        }

        $member->update($validated);

        return redirect()->route('admin.members.index')->with('success', 'Anggota berhasil diupdate');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('admin.members.index')->with('success', 'Anggota berhasil dihapus');
    }
}
