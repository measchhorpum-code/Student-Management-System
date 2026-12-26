<?php

namespace App\Http\Controllers;

use App\Models\ParentGuardian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ParentGuardianController extends Controller
{
    public function index(Request $request)
    {
        $parents = ParentGuardian::withCount('students')
            ->when($request->search, fn ($query, $search) => $query->where(fn ($matches) => $matches
                ->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('parents.index', compact('parents'));
    }

    public function create()
    {
        return view('parents.form', ['parent' => new ParentGuardian]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'occupation' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('parents', 'public');
        }
        ParentGuardian::create($data);

        return redirect()->route('parents.index')->with('success', __('Parent or guardian created successfully.'));
    }

    public function show(ParentGuardian $parent)
    {
        $parent->load('students.schoolClass');

        return view('parents.show', compact('parent'));
    }

    public function edit(ParentGuardian $parent)
    {
        return view('parents.form', compact('parent'));
    }

    public function update(Request $request, ParentGuardian $parent)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'occupation' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $oldPhoto = $parent->photo;
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('parents', 'public');
        }
        $parent->update($data);
        if (isset($data['photo']) && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('parents.index')->with('success', __('Parent or guardian updated successfully.'));
    }

    public function destroy(ParentGuardian $parent)
    {
        if ($parent->students()->exists()) {
            return back()->withErrors(__('Unlink this parent before deleting the record.'));
        }
        $photo = $parent->photo;
        $parent->delete();
        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return back()->with('success', __('Parent or guardian deleted successfully.'));
    }
}
