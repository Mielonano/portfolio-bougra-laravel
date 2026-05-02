<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * PortfolioController
 *
 * Serves all the public-facing portfolio pages.
 * No authentication required — these are publicly visible.
 */
class PortfolioController extends Controller
{
    /** The portfolio owner's user ID (adjust if needed) */
    private int $ownerId = 1;

    /**
     * GET /
     * Home page — introduction and profile summary.
     */
    public function home()
    {
        // Fetch a few top skills to preview on the home page
        $topSkills = Skill::where('user_id', $this->ownerId)
            ->topFirst()
            ->take(5)
            ->get();

        return view('portfolio.home', compact('topSkills'));
    }

    /**
     * GET /about
     * About page — education, experience, languages.
     */
    public function about()
    {
        return view('portfolio.about');
    }

    /**
     * GET /projects
     * Projects page — list of IT projects.
     */
    public function projects()
    {
        return view('portfolio.projects');
    }

    /**
     * GET /skills
     * Public skills page — all skills displayed as progress bars.
     */
    public function skills()
    {
        $skills = Skill::where('user_id', $this->ownerId)
            ->topFirst()
            ->get();

        return view('portfolio.skills', compact('skills'));
    }

    /**
     * GET /certifications
     * Public certifications page — cards with title, org, year, link.
     */
    public function certifications()
    {
        $certifications = Certification::where('user_id', $this->ownerId)
            ->latestFirst()
            ->get();

        return view('portfolio.certifications', compact('certifications'));
    }

    /**
     * GET /contact
     * Contact page.
     */
    public function contact()
    {
        return view('portfolio.contact');
    }
}
