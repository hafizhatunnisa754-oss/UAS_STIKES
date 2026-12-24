<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstitutionSetting;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InstitutionSettingController extends Controller
{
    public function __construct(private readonly MediaStorageService $media) {}

    public function edit(): View
    {
        $setting = InstitutionSetting::current();

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'institution_name' => ['required', 'string', 'max:180'],
            'tagline' => ['required', 'string', 'max:255'],
            'chairperson_name' => ['required', 'string', 'max:150'],
            'chairperson_title' => ['required', 'string', 'max:120'],
            'chairperson_message' => ['required', 'string'],
            'chairperson_photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'history' => ['required', 'string'],
            'address' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:120'],
        ]);

        $setting = InstitutionSetting::query()->first();

        if ($request->hasFile('chairperson_photo_file')) {
            if ($setting) {
                $this->media->delete($setting->chairperson_photo);
            }
            $validated['chairperson_photo'] = $this->media->upload($request->file('chairperson_photo_file'), 'institution');
        }
        unset($validated['chairperson_photo_file']);

        if ($setting) {
            $setting->update($validated);
        } else {
            InstitutionSetting::create($validated);
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Profil & pengaturan institusi berhasil diperbarui.');
    }
}
