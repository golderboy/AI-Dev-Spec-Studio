<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::withCount('documents')->latest()->paginate(12);

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create', [
            'project' => new Project(['status' => 'Draft', 'type' => 'Dashboard']),
            'statuses' => Project::STATUSES,
            'types' => Project::TYPES,
        ]);
    }

    public function store(StoreProjectRequest $request)
    {
        $project = Project::create($request->validated());

        return redirect()->route('projects.show', $project)->with('status', 'สร้างโปรเจกต์เรียบร้อยแล้ว');
    }

    public function show(Project $project)
    {
        $project->load(['intake', 'documents']);

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        return view('projects.edit', [
            'project' => $project,
            'statuses' => Project::STATUSES,
            'types' => Project::TYPES,
        ]);
    }

    public function update(StoreProjectRequest $request, Project $project)
    {
        $project->update($request->validated());

        return redirect()->route('projects.show', $project)->with('status', 'อัปเดตโปรเจกต์เรียบร้อยแล้ว');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')->with('status', 'ลบโปรเจกต์เรียบร้อยแล้ว');
    }

    public function slug(string $name)
    {
        return response()->json(['slug' => Str::slug($name)]);
    }
}
