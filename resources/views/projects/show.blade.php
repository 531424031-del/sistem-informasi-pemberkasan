@extends('layouts.app')

@section('title', $project->nama)

@section('content')
    <div class="mb-6">
        <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 transition hover:text-slate-800">
            @icon('arrow-left', 14) Daftar Proyek
        </a>

        <div class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">{{ $project->nama }}</h1>
                <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-slate-500">
                    {{ $project->deskripsi ?: 'Belum ada deskripsi proyek.' }}
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('projects.edit', $project) }}" class="btn-outline">@icon('pencil', 16) Ubah</a>
                <form method="POST" action="{{ route('projects.destroy', $project) }}"
                      onsubmit="return confirm('Hapus proyek ini beserta seluruh aktivitasnya?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">@icon('trash-2', 16) Hapus</button>
                </form>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="card p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Durasi Proyek</p>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900">
                {{ $schedule->duration }} <span class="text-sm font-bold text-slate-400">hari kerja</span>
            </p>
            <p class="mt-1 text-xs text-slate-400">Mulai {{ tanggal_singkat($project->tanggal_mulai) }}</p>
        </div>

        <div class="card p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Selesai</p>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900">
                {{ $schedule->finishDate ? tanggal_singkat($schedule->finishDate) : '–' }}
            </p>
            <p class="mt-1 text-xs text-slate-400">Estimasi akhir seluruh aktivitas</p>
        </div>

        <div class="card p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Aktivitas</p>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900">{{ $activities->count() }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ $schedule->criticalCount() }} aktivitas kritis</p>
        </div>

        <div class="card p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Jalur Kritis</p>
            <p class="mt-3 truncate text-lg font-extrabold tracking-tight text-rose-600">{{ $schedule->criticalPathLabel() }}</p>
            <p class="mt-1 text-xs text-slate-400">Penentu lama proyek</p>
        </div>
    </div>

    @if ($schedule->hasCycle)
        <div class="mt-6 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3.5">
            <span class="mt-0.5 shrink-0 text-amber-500">@icon('alert-triangle', 18)</span>
            <div class="text-sm font-medium leading-relaxed text-amber-800">
                Relasi pendahulu membentuk siklus, sehingga jadwal tidak dapat dihitung.
                Perbaiki hubungan antaraktivitas, lalu simpan kembali.
            </div>
        </div>
    @endif

    {{-- Aktivitas --}}
    <div id="aktivitas" class="card mt-6 overflow-hidden">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Aktivitas Proyek</h2>
                <p class="mt-0.5 text-xs text-slate-400">Daftar pekerjaan beserta durasi dan pendahulunya.</p>
            </div>
            <a href="{{ route('projects.activities.create', $project) }}" class="btn-primary">@icon('plus', 16) Tambah</a>
        </div>

        @if ($activities->isEmpty())
            <div class="px-5 py-12 text-center">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">@icon('list', 22)</span>
                <p class="mt-4 text-sm font-bold text-slate-700">Belum ada aktivitas</p>
                <p class="mx-auto mt-1 max-w-md text-xs leading-relaxed text-slate-500">
                    Tambahkan aktivitas pertama, misalnya "Analisis Kebutuhan Software" dengan durasi 1 hari.
                </p>
                <a href="{{ route('projects.activities.create', $project) }}" class="btn-primary mt-5">@icon('plus', 16) Tambah Aktivitas</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80">
                        <tr class="text-left text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="px-5 py-3">Kode</th>
                            <th class="px-4 py-3">Aktivitas</th>
                            <th class="px-4 py-3 text-center whitespace-nowrap">Durasi</th>
                            <th class="px-4 py-3">Pendahulu</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($activities as $activity)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex min-w-8 justify-center rounded-lg bg-slate-100 px-2 py-1 text-[11px] font-extrabold text-slate-700">
                                        {{ $activity->kode }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-slate-800">{{ $activity->nama }}</p>
                                    @if ($activity->is_milestone)
                                        <span class="badge mt-1 bg-sky-50 text-sky-600">Milestone</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-center text-slate-600">{{ $activity->durasi }} hari</td>
                                <td class="px-4 py-3.5 text-xs text-slate-500">
                                    {{ $activity->predecessors->pluck('kode')->implode(', ') ?: '–' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('projects.activities.edit', [$project, $activity]) }}"
                                           class="btn-icon text-slate-500 hover:bg-slate-100" title="Ubah aktivitas">
                                            @icon('pencil', 16)
                                        </a>
                                        <form method="POST" action="{{ route('projects.activities.destroy', [$project, $activity]) }}"
                                              onsubmit="return confirm('Hapus aktivitas {{ $activity->kode }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon text-slate-500 hover:bg-rose-50 hover:text-rose-600" title="Hapus aktivitas">
                                                @icon('trash-2', 16)
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Gantt chart --}}
    <div id="gantt" class="card mt-6 overflow-hidden">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="flex items-center gap-2 text-sm font-extrabold text-slate-900">@icon('gantt', 17) Gantt Chart</h2>
            <p class="mt-0.5 text-xs text-slate-400">Batang jadwal per hari kerja. Aktivitas kritis berwarna merah.</p>
        </div>
        @include('partials.gantt', ['schedule' => $schedule, 'activities' => $activities])
    </div>

    {{-- Analisis jalur kritis --}}
    <div id="jalur-kritis" class="card mt-6 overflow-hidden">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="flex items-center gap-2 text-sm font-extrabold text-slate-900">@icon('bar-chart', 17) Analisis Jalur Kritis</h2>
            <p class="mt-0.5 text-xs text-slate-400">
                ES = mulai paling awal, EF = selesai paling awal, LS = mulai paling lambat, LF = selesai paling lambat.
            </p>
        </div>

        @if ($activities->isEmpty() || $schedule->hasCycle)
            <p class="px-5 py-10 text-center text-sm text-slate-500">
                Analisis muncul setelah ada aktivitas dengan relasi yang valid.
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80">
                        <tr class="text-left text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="px-5 py-3">Kode</th>
                            <th class="px-4 py-3">Aktivitas</th>
                            <th class="px-3 py-3 text-center">Durasi</th>
                            <th class="px-3 py-3 text-center">ES</th>
                            <th class="px-3 py-3 text-center">EF</th>
                            <th class="px-3 py-3 text-center">LS</th>
                            <th class="px-3 py-3 text-center">LF</th>
                            <th class="px-3 py-3 text-center">Kelonggaran</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($activities as $activity)
                            @php($row = $schedule->rows[$activity->id] ?? null)
                            @continue($row === null)
                            <tr class="{{ $row['critical'] ? 'bg-rose-50/40' : '' }}">
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex min-w-8 justify-center rounded-lg px-2 py-1 text-[11px] font-extrabold {{ $row['critical'] ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $activity->kode }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 font-semibold text-slate-800">{{ $activity->nama }}</td>
                                <td class="px-3 py-3.5 text-center text-slate-600">{{ $activity->durasi }}</td>
                                <td class="px-3 py-3.5 text-center text-slate-600">{{ $row['es'] }}</td>
                                <td class="px-3 py-3.5 text-center text-slate-600">{{ $row['ef'] }}</td>
                                <td class="px-3 py-3.5 text-center text-slate-600">{{ $row['ls'] }}</td>
                                <td class="px-3 py-3.5 text-center text-slate-600">{{ $row['lf'] }}</td>
                                <td class="px-3 py-3.5 text-center font-semibold text-slate-700">{{ $row['slack'] }}</td>
                                <td class="px-5 py-3.5">
                                    @if ($row['critical'])
                                        <span class="badge bg-rose-100 text-rose-700">Kritis</span>
                                    @else
                                        <span class="badge bg-slate-100 text-slate-500">Tidak kritis</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-5 py-4 text-xs leading-relaxed text-slate-500">
                Jalur kritis: <span class="font-extrabold text-rose-600">{{ $schedule->criticalPathLabel() }}</span>
                dengan total <span class="font-extrabold text-slate-700">{{ $schedule->duration }} hari kerja</span>.
                Aktivitas pada jalur ini tidak boleh terlambat agar proyek tetap sesuai jadwal.
            </div>
        @endif
    </div>

    {{-- Diagram jaringan --}}
    <div id="diagram-jaringan" class="card mt-6 overflow-hidden">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="flex items-center gap-2 text-sm font-extrabold text-slate-900">@icon('network', 17) Diagram Jaringan Proyek</h2>
            <p class="mt-0.5 text-xs text-slate-400">Hubungan aktivitas pendahulu menjadi dasar perhitungan jalur kritis.</p>
        </div>
        @include('partials.network', ['schedule' => $schedule, 'activities' => $activities])
    </div>
@endsection
