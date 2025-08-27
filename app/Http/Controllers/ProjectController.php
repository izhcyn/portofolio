<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $projects = Project::all();
    return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $data = $request->validate([
                'image' => 'required|image|mimes:jpg,jpeg,png,gif',
                'title' => 'required',
                'description' => 'required',
                'figma_link' => 'nullable',
                'github_link' => 'nullable',
                'web_link' => 'nullable',
            ]);
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('projects', 'public');
            }
            Project::create($data);
            return redirect()->route('admin.projects.index')->with('success', 'Project berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $project = Project::findOrFail($id);
        return view('admin.projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
            $project = Project::findOrFail($id);
            $data = $request->validate([
                'image' => 'nullable|image|mimes:jpg,jpeg,png,gif',
                'title' => 'required',
                'description' => 'required',
                'figma_link' => 'nullable',
                'github_link' => 'nullable',
                'web_link' => 'nullable',
            ]);
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('projects', 'public');
            }
            $project->update($data);
            return redirect()->route('admin.projects.index')->with('success', 'Project berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project berhasil dihapus');
    }
}
