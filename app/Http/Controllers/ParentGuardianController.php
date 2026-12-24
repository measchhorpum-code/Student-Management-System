<?php

namespace App\Http\Controllers;

use App\Models\ParentGuardian;
use Illuminate\Http\Request;

class ParentGuardianController extends Controller
{
    public function index(Request $request)
    {
        $parents = ParentGuardian::withCount('students')
            ->when($request->search, fn ($query, $search) =>
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%"))
            ->latest()
            ->paginate(12)
            ->withQueryString();
        return view('parents.index', compact('parents'));
    }

    public function create()
    {
        return view('parents.form', ['parent' => new ParentGuardian()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'occupation' => 'nullable|string|max:100',
            'address' => 'nullable|string',
        ]);
        ParentGuardian::create($data);
        return redirect()->route('parents.index')->with('success', 'Parent or guardian created successfully.');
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
        ]);
        $parent->update($data);
        return redirect()->route('parents.index')->with('success', 'Parent or guardian updated successfully.');
    }

    public function destroy(ParentGuardian $parent)
    {
        if ($parent->students()->exists()) {
            return back()->withErrors('Unlink this parent before deleting the record.');
        }
        $parent->delete();
        return back()->with('success', 'Parent or guardian deleted successfully.');
    }
}
