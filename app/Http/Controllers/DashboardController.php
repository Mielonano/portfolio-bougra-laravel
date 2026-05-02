<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Skill;

/**
 * DashboardController
 *
 * Shows the admin dashboard overview with stats.
 * Requires authentication.
 */
class DashboardController extends Controller
{
    /**
     * GET /dashboard
     */
    public function index()
    {
        $userId = auth()->id();

        $stats = [
            'total_skills'         => Skill::where('user_id', $userId)->count(),
            'expert_skills'        => Skill::where('user_id', $userId)->where('level', 5)->count(),
            'total_certifications' => Certification::where('user_id', $userId)->count(),
            'avg_skill_level'      => round(Skill::where('user_id', $userId)->avg('level'), 1),
        ];

        $recentSkills = Skill::where('user_id', $userId)
            ->latest('created_at')
            ->take(5)
            ->get();

        $recentCertifications = Certification::where('user_id', $userId)
            ->latestFirst()
            ->take(4)
            ->get();

        return view('dashboard.index', compact('stats', 'recentSkills', 'recentCertifications'));
    }
}
