<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CafeProfile;
use Illuminate\Http\Request;

class CafeProfileController extends Controller
{
    public function edit()
    {
        $profile = CafeProfile::firstOrCreate([]);

        return view('admin.cafe.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $request->merge([
            'open_time'  => $this->normalizeTime($request->input('open_time')),
            'close_time' => $this->normalizeTime($request->input('close_time')),
        ]);

        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:150'],
            'tagline'    => ['nullable', 'string', 'max:255'],
            'story'      => ['nullable', 'string'],
            'address'    => ['nullable', 'string', 'max:255'],
            'maps_url'   => ['nullable', 'url', 'max:500'],
            'open_time'  => ['nullable', 'date_format:H:i'],
            'close_time' => ['nullable', 'date_format:H:i'],
            'phone'      => ['nullable', 'string', 'max:50'],
            'instagram'  => ['nullable', 'string', 'max:100'],
        ]);

        $profile = CafeProfile::firstOrCreate([]);
        $profile->update($validated);

        return redirect()->route('admin.cafe.edit')
            ->with('success', 'Profil kedai berhasil diperbarui.');
    }

    private function normalizeTime(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        $value = trim($value);

        if (preg_match('/^(\d{1,2}):(\d{2})(?::\d{2})?$/', $value, $matches)) {
            return sprintf('%02d:%02d', (int) $matches[1], (int) $matches[2]);
        }

        return $value;
    }
}