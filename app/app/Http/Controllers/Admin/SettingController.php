<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = Setting::allAsArray();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'campus_name' => ['required', 'string', 'max:255'],
            'academic_year' => ['required', 'string', 'max:50'],
            'campus_address' => ['required', 'string', 'max:500'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:50'],
            'contact_hours' => ['required', 'string', 'max:100'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string', 'max:1000'],
            'rector_name' => ['required', 'string', 'max:255'],
            'rector_title' => ['required', 'string', 'max:255'],
            'greeting_title' => ['required', 'string', 'max:255'],
            'greeting_body' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
        ], [
            'campus_name.required' => 'Nama kampus wajib diisi.',
            'greeting_title.required' => 'Judul sambutan wajib diisi.',
            'greeting_body.required' => 'Isi sambutan wajib diisi.',
            'vision.required' => 'Visi wajib diisi.',
            'mission.required' => 'Misi wajib diisi.',
            'contact_email.email' => 'Format email kontak tidak valid.',
        ]);

        foreach ($validated as $key => $value) {
            Setting::setValue($key, $value);
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Sambutan, visi-misi, dan informasi kampus berhasil diperbarui.');
    }
}
