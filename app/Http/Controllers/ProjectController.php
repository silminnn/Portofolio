<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Show the Projects portfolio page.
     */
    public function index(): View
    {
        $projects = Project::active()->ordered()->get();

        return view('public.projects', compact('projects'));
    }
}
