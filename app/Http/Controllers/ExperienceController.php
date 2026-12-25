<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    /**
     * Show the Experience timeline page.
     */
    public function index(): View
    {
        $experiences = Experience::active()->ordered()->get();

        return view('public.experience', compact('experiences'));
    }
}
