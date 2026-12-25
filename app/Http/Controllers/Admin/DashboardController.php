<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cv;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function index(): View
    {
        $stats = [
            'projects_count' => Project::count(),
            'active_projects' => Project::active()->count(),
            'experiences_count' => Experience::count(),
            'skills_count' => Skill::count(),
        ];

        $activeCv = Cv::active()->latest()->first();
        $recentProjects = Project::latest()->take(5)->get();
        $recentExperiences = Experience::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'activeCv', 'recentProjects', 'recentExperiences'));
    }
}
