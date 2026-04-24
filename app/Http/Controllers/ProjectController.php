<?php

namespace App\Http\Controllers;

use App\Models\Project; // On importe le modèle ici pour simplifier le code plus bas
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Affiche le portfolio public
    public function portfolio() {
        $projects = Project::all();
        return view('projects', compact('projects'));
    }

    // Affiche la liste admin (le tableau avec Modifier/Supprimer)
    public function index() {
        $projects = Project::all();
        return view('admin.projects.index', compact('projects'));
    }

    // Affiche le formulaire de création
    public function create() {
        return view('admin.projects.create');
    }

    // Enregistre un nouveau projet
    public function store(Request $request) {
        $validated = $request->validate([
            'titre'       => 'required|max:255',
            'description' => 'required',
            'lien_github' => 'nullable|url',
            'lien_live'   => 'nullable|url',
        ]);

        Project::create($validated);

        return redirect()->route('projects.index')->with('success', 'Projet ajouté !');
    }

    // --- LES DEUX FONCTIONS MANQUANTES ---

    // 1. Affiche le formulaire de modification
    public function edit(Project $project) {
        return view('admin.projects.edit', compact('project'));
    }

    // 2. Enregistre les modifications d'un projet existant
    public function update(Request $request, Project $project) {
        $validated = $request->validate([
            'titre'       => 'required|max:255',
            'description' => 'required',
            'lien_github' => 'nullable|url',
            'lien_live'   => 'nullable|url',
        ]);

        $project->update($validated);

        return redirect()->route('projects.index')->with('success', 'Projet mis à jour !');
    }

    // Supprime un projet
    public function destroy(Project $project) {
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Projet supprimé !');
    }
}