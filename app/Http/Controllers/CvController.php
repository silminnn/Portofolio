<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CvController extends Controller
{
    /**
     * Download the currently active CV.
     */
    public function download(): BinaryFileResponse|Response
    {
        $cv = Cv::active()->latest()->first();

        if (!$cv || !Storage::disk('public')->exists($cv->file_path)) {
            abort(404, 'CV file not found.');
        }

        $fullPath = Storage::disk('public')->path($cv->file_path);
        return response()->download($fullPath, $cv->file_name);
    }

    /**
     * View the currently active CV in browser.
     */
    public function view(): BinaryFileResponse|Response
    {
        $cv = Cv::active()->latest()->first();

        if (!$cv || !Storage::disk('public')->exists($cv->file_path)) {
            abort(404, 'CV file not found.');
        }

        $fullPath = Storage::disk('public')->path($cv->file_path);
        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $cv->file_name . '"',
        ]);
    }
}
