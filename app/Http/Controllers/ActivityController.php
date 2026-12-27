<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Project;
use App\Support\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function create(Request $request, Project $project): View
    {
        $project = $this->resolveProject($request, $project);

        return view('activities.form', [
            'project' => $project,
            'activity' => null,
            'options' => $project->activities()->ordered()->get(),
            'selected' => [],
        ]);
    }

    public function store(Request $request, Project $project): RedirectResponse
    {
        $project = $this->resolveProject($request, $project);
        $data = $this->validated($request, $project);
        $predecessors = $data['pendahulu'] ?? [];
        unset($data['pendahulu']);

        $data['urutan'] ??= (int) $project->activities()->max('urutan') + 1;

        try {
            DB::transaction(function () use ($project, $data, $predecessors) {
                $activity = $project->activities()->create($data);
                $activity->predecessors()->sync($predecessors);

                $this->guardAgainstCycle($project);
            });
        } catch (ValidationException $exception) {
            return back()->withInput()->withErrors($exception->errors());
        }

        return redirect()->route('projects.show', $project)
            ->with('success', 'Aktivitas berhasil ditambahkan dan jadwal sudah dihitung ulang.');
    }

    public function edit(Request $request, Project $project, Activity $activity): View
    {
        $project = $this->resolveProject($request, $project);
        $activity = $this->resolveActivity($project, $activity);

        return view('activities.form', [
            'project' => $project,
            'activity' => $activity,
            'options' => $project->activities()->ordered()->whereKeyNot($activity->id)->get(),
            'selected' => $activity->predecessors()->pluck('activities.id')->all(),
        ]);
    }

    public function update(Request $request, Project $project, Activity $activity): RedirectResponse
    {
        $project = $this->resolveProject($request, $project);
        $activity = $this->resolveActivity($project, $activity);
        $data = $this->validated($request, $project, $activity);
        $predecessors = $data['pendahulu'] ?? [];
        unset($data['pendahulu']);

        $data['urutan'] ??= $activity->urutan;

        $previous = $activity->predecessors()->pluck('activities.id')->all();

        try {
            DB::transaction(function () use ($activity, $data, $predecessors, $project) {
                $activity->update($data);
                $activity->predecessors()->sync($predecessors);

                $this->guardAgainstCycle($project);
            });
        } catch (ValidationException $exception) {
            $activity->predecessors()->sync($previous);

            return back()->withInput()->withErrors($exception->errors());
        }

        return redirect()->route('projects.show', $project)
            ->with('success', 'Aktivitas berhasil diperbarui dan jadwal sudah dihitung ulang.');
    }

    public function destroy(Request $request, Project $project, Activity $activity): RedirectResponse
    {
        $project = $this->resolveProject($request, $project);
        $this->resolveActivity($project, $activity)->delete();

        return redirect()->route('projects.show', $project)
            ->with('success', 'Aktivitas berhasil dihapus.');
    }

    private function resolveProject(Request $request, Project $project): Project
    {
        return $request->user()->projects()->findOrFail($project->getKey());
    }

    private function resolveActivity(Project $project, Activity $activity): Activity
    {
        return $project->activities()->findOrFail($activity->getKey());
    }

    /**
     * Tolak relasi pendahulu yang membentuk siklus, karena jalur kritis
     * tidak dapat dihitung pada jaringan yang berputar.
     */
    private function guardAgainstCycle(Project $project): void
    {
        $schedule = Schedule::build($project->activities()->with('predecessors')->get());

        if ($schedule->hasCycle) {
            throw ValidationException::withMessages([
                'pendahulu' => 'Relasi pendahulu membentuk siklus. Periksa kembali aktivitas yang mendahului.',
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, Project $project, ?Activity $activity = null): array
    {
        $data = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:10',
                'regex:/^[A-Za-z0-9._-]+$/',
                Rule::unique('activities', 'kode')
                    ->where(fn ($query) => $query->where('project_id', $project->id))
                    ->ignore($activity?->id),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'durasi' => ['required', 'integer', 'min:0', 'max:999'],
            'is_milestone' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
            'pendahulu' => ['nullable', 'array'],
            'pendahulu.*' => [
                'integer',
                Rule::exists('activities', 'id')->where(fn ($query) => $query->where('project_id', $project->id)),
            ],
        ], [
            'kode.regex' => 'Kode aktivitas hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.',
            'kode.unique' => 'Kode aktivitas sudah dipakai pada proyek ini.',
        ], [
            'kode' => 'kode aktivitas',
            'nama' => 'nama aktivitas',
            'durasi' => 'durasi',
            'pendahulu' => 'aktivitas pendahulu',
        ]);

        $data['is_milestone'] = $request->boolean('is_milestone');
        $data['pendahulu'] = array_values(array_unique($data['pendahulu'] ?? []));

        return $data;
    }
}
