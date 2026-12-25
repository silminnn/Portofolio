<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Cv;
use App\Models\Project;
use App\Models\SocialLink;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the public portfolio homepage.
     */
    public function index(): View
    {
        $about = About::first();
        $projects = Project::active()->ordered()->take(3)->get();
        $socialLinks = SocialLink::active()->ordered()->get();
        $cv = Cv::active()->latest()->first();

        return view('public.home', compact('about', 'projects', 'socialLinks', 'cv'));
    }
}
