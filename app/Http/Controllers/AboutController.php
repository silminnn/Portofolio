<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Cv;
use App\Models\SocialLink;
use Illuminate\View\View;

class AboutController extends Controller
{
    /**
     * Show the About Me page.
     */
    public function index(): View
    {
        $about = About::first();
        $socialLinks = SocialLink::active()->ordered()->get();
        $cv = Cv::active()->latest()->first();

        return view('public.about', compact('about', 'socialLinks', 'cv'));
    }
}
