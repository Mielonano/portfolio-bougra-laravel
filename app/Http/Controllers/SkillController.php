<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSkillRequest;
use App\Models\Skill;
use Illuminate\Http\Request;

/**
 * SkillController — RESTful CRUD for skills.
 *
 * Routes:
 *   GET    /dashboard/skills           index()   — list with search + pagination
 *   GET    /dashboard/skills/create    create()  — create form
 *   POST   /skills                     store()   — save new skill
 *   GET    /dashboard/skills/{id}/edit edit()    — edit form
 *   PUT    /skills/{id}                update()  — save changes
 *   DELETE /skills/{id}                destroy() — delete
 */
class SkillController extends Controller
{
    /**
     * GET /dashboard/skills
     * List all skills for the authenticated user, with search + pagination.
     */
    public function index(Request $request)
    {
        $query = Skill::where('user_id', auth()->id());

        // Search by name
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by level
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        $skills = $query->topFirst()->paginate(10)->withQueryString();

        return view('dashboard.skills.index', compact('skills'));
    }

    /**
     * GET /dashboard/skills/create
     * Show the create form.
     */
    public function create()
    {
        return view('dashboard.skills.create');
    }

    /**
     * POST /skills
     * Store a new skill.
     *
     * The name is already normalized to lowercase by StoreSkillRequest.
     */
    public function store(StoreSkillRequest $request)
    {
        Skill::create([
            'user_id' => auth()->id(),
            'name'    => $request->name,   // Already lowercased by Form Request
            'level'   => $request->level,
        ]);

        return redirect()->route('dashboard.skills.index')
            ->with('success', 'Skill "' . ucfirst($request->name) . '" added successfully!');
    }

    /**
     * GET /dashboard/skills/{skill}/edit
     * Show the edit form.
     */
    public function edit(Skill $skill)
    {
        // Ensure users can only edit their own skills
        $this->authorizeOwner($skill);

        return view('dashboard.skills.edit', compact('skill'));
    }

    /**
     * PUT /skills/{skill}
     * Update an existing skill.
     */
    public function update(StoreSkillRequest $request, Skill $skill)
    {
        $this->authorizeOwner($skill);

        $skill->update([
            'name'  => $request->name,
            'level' => $request->level,
        ]);

        return redirect()->route('dashboard.skills.index')
            ->with('success', 'Skill updated successfully!');
    }

    /**
     * DELETE /skills/{skill}
     * Delete a skill.
     */
    public function destroy(Skill $skill)
    {
        $this->authorizeOwner($skill);

        $name = ucfirst($skill->name);
        $skill->delete();

        return redirect()->route('dashboard.skills.index')
            ->with('success', '"' . $name . '" has been removed.');
    }

    // ─── Private helper ──────────────────────────────────────────

    /** Abort if the current user doesn't own this skill */
    private function authorizeOwner(Skill $skill): void
    {
        if ($skill->user_id !== auth()->id()) {
            abort(403, 'You can only manage your own skills.');
        }
    }
}
