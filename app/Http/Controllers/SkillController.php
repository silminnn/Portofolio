<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\View\View;

class SkillController extends Controller
{
    /**
     * Show the Skills page.
     */
    public function index(): View
    {
        $skills = Skill::active()->ordered()->get();

        // Split into two sets for the dual marquee if enough items
        $half = (int) ceil($skills->count() / 2);
        $frontendSkills = $skills->slice(0, $half);
        $backendSkills = $skills->slice($half);

        return view('public.skills', compact('skills', 'frontendSkills', 'backendSkills'));
    }
}
