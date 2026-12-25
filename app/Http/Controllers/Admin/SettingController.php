<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Cv;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Show the CV & Contact Settings page.
     */
    public function index(): View
    {
        $contact = Contact::firstOrCreate(['id' => 1], [
            'email' => 'hello@example.com',
            'whatsapp' => '',
        ]);

        $cvs = Cv::latest()->get();
        $activeCv = Cv::active()->latest()->first();
        $socialLinks = SocialLink::ordered()->get();

        return view('admin.settings.index', compact('contact', 'cvs', 'activeCv', 'socialLinks'));
    }

    /**
     * Update contact settings.
     */
    public function updateContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
        ]);

        $contact = Contact::firstOrCreate(['id' => 1]);
        $contact->update($validated);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Contact settings updated successfully.');
    }

    /**
     * Upload and activate a new CV PDF.
     */
    public function uploadCv(Request $request): RedirectResponse
    {
        $request->validate([
            'cv_file' => ['required', 'file', 'mimes:pdf', 'max:10240'], // 10MB max
        ]);

        $file = $request->file('cv_file');
        $fileName = $file->getClientOriginalName();
        $fileSize = $file->getSize();
        $path = $file->store('cv', 'public');

        // Deactivate previous active CVs
        Cv::where('is_active', true)->update(['is_active' => false]);

        // Create new active CV
        Cv::create([
            'file_name' => $fileName,
            'file_path' => $path,
            'file_size' => $fileSize,
            'is_active' => true,
        ]);

        return redirect()->route('admin.settings.index')
            ->with('success', 'CV uploaded and set as active successfully.');
    }

    /**
     * Toggle active status of a CV.
     */
    public function toggleCvActive(Cv $cv): RedirectResponse
    {
        if (!$cv->is_active) {
            Cv::where('is_active', true)->update(['is_active' => false]);
            $cv->update(['is_active' => true]);
            $msg = 'CV set as active.';
        } else {
            $cv->update(['is_active' => false]);
            $msg = 'CV deactivated.';
        }

        return redirect()->route('admin.settings.index')->with('success', $msg);
    }

    /**
     * Delete a CV from storage and database.
     */
    public function deleteCv(Cv $cv): RedirectResponse
    {
        if ($cv->file_path && Storage::disk('public')->exists($cv->file_path)) {
            Storage::disk('public')->delete($cv->file_path);
        }

        $cv->delete();

        return redirect()->route('admin.settings.index')
            ->with('success', 'CV removed successfully.');
    }
}
