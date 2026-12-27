<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Project;
use App\Support\Schedule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $projects = $user->projects()
            ->withCount('activities')
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $activityCount = Activity::query()
            ->whereIn('project_id', $user->projects()->select('id'))
            ->count();

        $schedules = $projects->mapWithKeys(fn (Project $project) => [
            $project->id => Schedule::build($project->activities()->with('predecessors')->get()),
        ]);

        $latest = $projects->first();
        $latestSchedule = $latest ? $schedules[$latest->id] : null;

        return view('dashboard', [
            'projects' => $projects,
            'schedules' => $schedules,
            'projectCount' => $user->projects()->count(),
            'activityCount' => $activityCount,
            'latest' => $latest,
            'latestSchedule' => $latestSchedule,
        ]);
    }
}
