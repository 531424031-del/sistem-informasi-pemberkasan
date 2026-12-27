<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Support\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $keyword = $request->query('q');

        $projects = $user->projects()
            ->search($keyword)
            ->withCount('activities')
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        $summaries = $projects->getCollection()->mapWithKeys(function (Project $project) {
            $schedule = Schedule::build($project->activities()->with('predecessors')->get());

            return [$project->id => [
                'duration' => $schedule->duration,
                'critical' => $schedule->criticalCount(),
                'path' => $schedule->criticalPathLabel(),
                'cycle' => $schedule->hasCycle,
            ]];
        });

        return view('projects.index', [
            'projects' => $projects,
            'summaries' => $summaries,
            'keyword' => $keyword,
        ]);
    }

    public function create(): View
    {
        return view('projects.form', [
            'project' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $project = $request->user()->projects()->create($this->validated($request));

        return redirect()->route('projects.show', $project)
            ->with('success', 'Proyek "'.$project->nama.'" berhasil dibuat. Tambahkan aktivitas proyek.');
    }

    public function show(Request $request, Project $project): View
    {
        $project = $this->resolve($request, $project);

        $activities = $project->activities()->with(['predecessors', 'successors'])->get();
        $schedule = Schedule::build($activities, $project->tanggal_mulai);

        if ($schedule->hasCycle) {
            session()->now('error', 'Hubungan pendahulu membentuk siklus. Perbaiki relasi aktivitas agar jadwal dapat dihitung.');
        }

        return view('projects.show', [
            'project' => $project,
            'activities' => $activities,
            'schedule' => $schedule,
        ]);
    }

    public function edit(Request $request, Project $project): View
    {
        return view('projects.form', [
            'project' => $this->resolve($request, $project),
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $project = $this->resolve($request, $project);
        $project->update($this->validated($request));

        return redirect()->route('projects.show', $project)
            ->with('success', 'Data proyek berhasil diperbarui.');
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        $project = $this->resolve($request, $project);
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Proyek "'.$project->nama.'" beserta aktivitasnya berhasil dihapus.');
    }

    /**
     * Load a project only from the authenticated user's own records.
     */
    private function resolve(Request $request, Project $project): Project
    {
        return $request->user()->projects()->findOrFail($project->getKey());
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'tanggal_mulai' => ['required', 'date'],
        ], [], [
            'nama' => 'nama proyek',
            'deskripsi' => 'deskripsi',
            'tanggal_mulai' => 'tanggal mulai',
        ]);
    }
}
