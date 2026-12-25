<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AboutController extends Controller
{
    /**
     * Show the form for editing the About profile.
     */
    public function edit(): View
    {
        $about = About::firstOrCreate(
            ['id' => 1],
            [
                'name' => 'Salman',
                'role' => 'Frontend Developer',
                'short_description' => '',
                'description' => '',
                'education' => '',
                'focus' => '',
            ]
        );

        return view('admin.about.edit', compact('about'));
    }

    /**
     * Update the About profile in storage.
     */
    public function update(Request $request): RedirectResponse
    {
        $about = About::firstOrCreate(['id' => 1]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'description' => ['required', 'string'],
            'education' => ['nullable', 'string', 'max:255'],
            'focus' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            if ($about->photo && Storage::disk('public')->exists($about->photo)) {
                Storage::disk('public')->delete($about->photo);
            }
            $validated['photo'] = $request->file('photo')->store('profile', 'public');
        }

        $about->update($validated);

        return redirect()->route('admin.about.edit')
            ->with('success', 'Profile information updated successfully.');
    }
}
