<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key');
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'school_name' => 'required|string|max:150',
            'school_address' => 'nullable|string',
            'school_phone' => 'nullable|string|max:30',
            'school_email' => 'nullable|email|max:150',
            'academic_term' => 'nullable|string|max:100',
            'timezone' => 'nullable|string|max:100',
        ]);
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        return back()->with('success', 'System settings saved successfully.');
    }
}
