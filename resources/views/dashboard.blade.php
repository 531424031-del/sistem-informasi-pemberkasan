@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold text-indigo-600">{{ tanggal_indo(now(), true) }}</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Selamat datang, {{ auth()->user()->name }}
            </h1>
            <p class="mt-1.5 text-sm text-slate-500">
                Kelola aktivitas proyek, susun jadwal, dan temukan jalur kritisnya.
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('projects.index') }}" class="btn-outline">@icon('folder', 16) Daftar Proyek</a>
            <a href="{{ route('projects.create') }}" class="btn-primary">@icon('plus', 16) Proyek Baru</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Proyek</p>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-indigo-50 text-indigo-600">@icon('folder', 17)</span>
            </div>
            <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">{{ $projectCount }}</p>
            <p class="mt-1 text-xs text-slate-400">Proyek yang Anda kelola</p>
        </div>

        <div class="card p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Aktivitas</p>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-violet-50 text-violet-600">@icon('list', 17)</span>
            </div>
            <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">{{ $activityCount }}</p>
            <p class="mt-1 text-xs text-slate-400">Total aktivitas seluruh proyek</p>
        </div>

        <div class="card p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Durasi Terakhir</p>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-sky-50 text-sky-600">@icon('clock', 17)</span>
            </div>
            <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                {{ $latestSchedule?->duration ?? 0 }} <span class="text-base font-bold text-slate-400">hari</span>
            </p>
            <p class="mt-1 text-xs text-slate-400">
                {{ $latest?->nama ? \Illuminate\Support\Str::limit($latest->nama, 34) : 'Belum ada proyek' }}
            </p>
        </div>

        <div class="card p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Jalur Kritis</p>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-rose-50 text-rose-600">@icon('flag', 17)</span>
            </div>
            <p class="mt-3 truncate text-xl font-extrabold tracking-tight text-rose-600">
                {{ $latestSchedule?->criticalPathLabel() ?? '–' }}
            </p>
            <p class="mt-1 text-xs text-slate-400">
                {{ $latestSchedule?->criticalCount() ?? 0 }} aktivitas kritis pada proyek terakhir
            </p>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="card overflow-hidden lg:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-extrabold text-slate-900">Proyek Terbaru</h2>
                <a href="{{ route('projects.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700">Lihat semua</a>
            </div>

            @if ($projects->isEmpty())
                <div class="px-5 py-12 text-center">
                    <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">@icon('folder', 22)</span>
                    <p class="mt-4 text-sm font-bold text-slate-700">Belum ada proyek</p>
                    <p class="mx-auto mt-1 max-w-sm text-xs leading-relaxed text-slate-500">
                        Buat proyek pertama, lalu tambahkan aktivitas beserta durasi dan pendahulunya.
                    </p>
                    <a href="{{ route('projects.create') }}" class="btn-primary mt-5">@icon('plus', 16) Buat Proyek</a>
                </div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($projects as $project)
                        @php($schedule = $schedules[$project->id])
                        <li>
                            <a href="{{ route('projects.show', $project) }}" class="flex items-center gap-4 px-5 py-4 transition hover:bg-slate-50">
                                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-indigo-50 text-indigo-600">@icon('gantt', 18)</span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-bold text-slate-900">{{ $project->nama }}</p>
                                    <p class="mt-0.5 text-xs text-slate-400">
                                        Mulai {{ tanggal_singkat($project->tanggal_mulai) }} &middot;
                                        {{ $project->activities_count }} aktivitas &middot;
                                        {{ $schedule->duration }} hari
                                    </p>
                                </div>
                                <span class="badge bg-rose-50 text-rose-600">{{ $schedule->criticalCount() }} kritis</span>
                                <span class="text-slate-300">@icon('chevron-right', 16)</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="card p-5">
            <h2 class="text-sm font-extrabold text-slate-900">Cara kerja penjadwalan</h2>
            <ol class="mt-4 space-y-3.5">
                <li class="flex gap-3">
                    <span class="grid h-6 w-6 shrink-0 place-items-center rounded-lg bg-indigo-50 text-[11px] font-extrabold text-indigo-700">1</span>
                    <p class="text-xs leading-relaxed text-slate-600">Tentukan aktivitas proyek beserta kode dan durasinya.</p>
                </li>
                <li class="flex gap-3">
                    <span class="grid h-6 w-6 shrink-0 place-items-center rounded-lg bg-indigo-50 text-[11px] font-extrabold text-indigo-700">2</span>
                    <p class="text-xs leading-relaxed text-slate-600">Hubungkan aktivitas dengan pendahulunya agar urutan kerja benar.</p>
                </li>
                <li class="flex gap-3">
                    <span class="grid h-6 w-6 shrink-0 place-items-center rounded-lg bg-indigo-50 text-[11px] font-extrabold text-indigo-700">3</span>
                    <p class="text-xs leading-relaxed text-slate-600">Sistem menghitung jadwal, Gantt chart, dan jalur kritis otomatis.</p>
                </li>
            </ol>
            <p class="mt-5 rounded-xl bg-slate-50 px-3.5 py-3 text-[11px] leading-relaxed text-slate-500">
                Kalender kerja memakai hari Senin sampai Jumat. Sabtu dan Minggu dilewati.
            </p>
        </div>
    </div>
@endsection
