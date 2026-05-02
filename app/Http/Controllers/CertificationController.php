<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCertificationRequest;
use App\Models\Certification;
use Illuminate\Http\Request;

/**
 * CertificationController — RESTful CRUD for certifications.
 *
 * Routes:
 *   GET    /dashboard/certifications           index()
 *   GET    /dashboard/certifications/create    create()
 *   POST   /certifications                     store()
 *   GET    /dashboard/certifications/{id}/edit edit()
 *   PUT    /certifications/{id}                update()
 *   DELETE /certifications/{id}                destroy()
 */
class CertificationController extends Controller
{
    /**
     * GET /dashboard/certifications
     * List all certifications for the authenticated user, with pagination.
     */
    public function index(Request $request)
    {
        $query = Certification::where('user_id', auth()->id());

        // Search by title or organization
        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('organization', 'like', "%{$term}%");
            });
        }

        $certifications = $query->latestFirst()->paginate(8)->withQueryString();

        return view('dashboard.certifications.index', compact('certifications'));
    }

    /**
     * GET /dashboard/certifications/create
     * Show the create form.
     */
    public function create()
    {
        return view('dashboard.certifications.create');
    }

    /**
     * POST /certifications
     * Store a new certification.
     */
    public function store(StoreCertificationRequest $request)
    {
        Certification::create([
            'user_id'        => auth()->id(),
            'title'          => $request->title,
            'organization'   => $request->organization,
            'year'           => $request->year,
            'credential_url' => $request->credential_url ?: null,
        ]);

        return redirect()->route('dashboard.certifications.index')
            ->with('success', 'Certification "' . $request->title . '" added successfully!');
    }

    /**
     * GET /dashboard/certifications/{certification}/edit
     * Show the edit form.
     */
    public function edit(Certification $certification)
    {
        $this->authorizeOwner($certification);

        return view('dashboard.certifications.edit', compact('certification'));
    }

    /**
     * PUT /certifications/{certification}
     * Update an existing certification.
     */
    public function update(StoreCertificationRequest $request, Certification $certification)
    {
        $this->authorizeOwner($certification);

        $certification->update([
            'title'          => $request->title,
            'organization'   => $request->organization,
            'year'           => $request->year,
            'credential_url' => $request->credential_url ?: null,
        ]);

        return redirect()->route('dashboard.certifications.index')
            ->with('success', 'Certification updated successfully!');
    }

    /**
     * DELETE /certifications/{certification}
     * Delete a certification.
     */
    public function destroy(Certification $certification)
    {
        $this->authorizeOwner($certification);

        $title = $certification->title;
        $certification->delete();

        return redirect()->route('dashboard.certifications.index')
            ->with('success', '"' . $title . '" has been removed.');
    }

    // ─── Private helper ──────────────────────────────────────────

    private function authorizeOwner(Certification $cert): void
    {
        if ($cert->user_id !== auth()->id()) {
            abort(403, 'You can only manage your own certifications.');
        }
    }
}
