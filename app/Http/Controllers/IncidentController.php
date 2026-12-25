<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        $query = Incident::query();

        // 1. Recherche par titre
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // 2. Filtre par sévérité
        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        // 3. Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $incidents = $query->latest()->get();

        return view('incidents.index', compact('incidents'));
    }

    public function create()
    {
        return view('incidents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'incident_type' => 'required|string|max:255',
            'severity'      => 'required|in:low,medium,high,critical',
            'status'        => 'required|in:open,in_progress,resolved,closed',
            'description'   => 'required|string',
            'evidence_path' => 'nullable|string|max:255',
            'detected_at'   => 'nullable|date',
        ]);

        $validated['user_id'] = Auth::id();

        Incident::create($validated);

        return redirect()->route('incidents.index')
                         ->with('success', 'Incident ajouté avec succès.');
    }

    public function show(Incident $incident)
    {
        return view('incidents.show', compact('incident'));
    }

    public function edit(Incident $incident)
    {
        return view('incidents.edit', compact('incident'));
    }

    public function update(Request $request, Incident $incident)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'incident_type' => 'required|string|max:255',
            'severity'      => 'required|in:low,medium,high,critical',
            'status'        => 'required|in:open,in_progress,resolved,closed',
            'description'   => 'required|string',
            'evidence_path' => 'nullable|string|max:255',
            'detected_at'   => 'nullable|date',
        ]);

        $incident->update($validated);

        return redirect()->route('incidents.index')
                         ->with('success', 'Incident mis à jour avec succès.');
    }

    public function destroy(Incident $incident)
    {
        $incident->delete();

        return redirect()->route('incidents.index')
                         ->with('success', 'Incident supprimé avec succès.');
    }
}