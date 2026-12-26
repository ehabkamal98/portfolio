<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.projects.index', ['projects' => Project::query()->orderBy('sort')->orderBy('id')->get()]);
    }

    public function create(): View
    {
        $project = new Project(['kind' => 'freelance', 'color' => '#a98bc0', 'building' => 'raya', 'is_published' => true, 'sort' => (int) Project::max('sort') + 10]);

        return view('admin.projects.form', ['project' => $project]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $slug = Str::slug($request->string('name')) ?: 'project';

        if (Project::where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(5));
        }

        Project::create([...$request->validated(), 'slug' => $slug, ...Project::freePlot()]);

        return redirect()->route('admin.projects.index')->with('status', 'Project added to the city.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', ['project' => $project]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return redirect()->route('admin.projects.index')->with('status', 'Project saved.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('status', 'Project deleted.');
    }
}
