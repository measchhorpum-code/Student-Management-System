<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'principal_name' => 'nullable|string|max:150',
            'academic_term' => 'nullable|string|max:100',
            'timezone' => 'nullable|timezone',
            'certificate_eyebrow' => 'sometimes|nullable|string|max:150',
            'certificate_title' => 'sometimes|nullable|string|max:150',
            'certificate_intro' => 'sometimes|nullable|string|max:255',
            'certificate_statement' => 'sometimes|nullable|string|max:1000',
            'certificate_signatory_title' => 'sometimes|nullable|string|max:100',
            'certificate_issued_date' => 'sometimes|nullable|date',
            'certificate_logo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_certificate_logo' => 'sometimes|boolean',
        ]);

        $oldLogo = Setting::where('key', 'certificate_logo')->value('value');
        if ($request->hasFile('certificate_logo_file')) {
            $data['certificate_logo'] = $request->file('certificate_logo_file')->store('school', 'public');
        } elseif ($request->boolean('remove_certificate_logo')) {
            $data['certificate_logo'] = null;
        }
        unset($data['certificate_logo_file'], $data['remove_certificate_logo']);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        if ($oldLogo && array_key_exists('certificate_logo', $data) && $oldLogo !== $data['certificate_logo']) {
            Storage::disk('public')->delete($oldLogo);
        }

        return back()->with('success', __('System settings saved successfully.'));
    }
}
