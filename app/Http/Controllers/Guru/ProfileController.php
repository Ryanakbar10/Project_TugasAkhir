<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('guru.profil', ['guru' => auth()->user()->guru]);
    }

    public function update(Request $request): RedirectResponse
    {
        $guru = auth()->user()->guru;
        $user = auth()->user();
        abort_if(! $guru, 403);

        $data = $request->validate([
            'no_hp' => ['nullable', 'max:30'],
            'alamat' => ['nullable'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $guru->update([
            'no_hp' => $data['no_hp'] ?? null,
            'alamat' => $data['alamat'] ?? null,
        ]);

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            $user->update([
                'profile_photo' => $request->file('profile_photo')->store('profile-photos', 'public'),
            ]);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
