@extends('layouts.app')

@section('title', 'Daftar Proyek')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Daftar Proyek</h1>
            <p class="mt-1.5 text-sm text-slate-500">Semua proyek yang Anda jadwalkan beserta hasil perhitungan jalur kritis.</p>
        </div>
        <a href="{{ route('projects.create') }}" class="btn-primary">@icon('plus', 16) Proyek Baru</a>
    </div>

    <form method="GET" action="{{ route('projects.index') }}" class="card mb-5 flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">@icon('search', 16)</span>
            <input type="search" name="q" value="{{ $keyword }}" placeholder="Cari nama atau deskripsi proyek..."
                   class="field-input pl-10">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary">@icon('search', 16) Cari</button>
            @if (filled($keyword))
                <a href="{{ route('projects.index') }}" class="btn-outline">@icon('refresh', 16) Reset</a>
            @endif
        </div>
    </form>

    @if ($projects->isEmpty())
        <div class="card px-5 py-14 text-center">
            <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">@icon('folder', 22)</span>
            <p class="mt-4 text-sm font-bold text-slate-700">
                {{ filled($keyword) ? 'Proyek tidak ditemukan' : 'Belum ada proyek' }}
            </p>
            <p class="mx-auto mt-1 max-w-sm text-xs leading-relaxed text-slate-500">
                {{ filled($keyword)
                    ? 'Coba kata kunci lain atau tampilkan seluruh proyek.'
                    : 'Mulai dengan membuat proyek, misalnya "Pengembangan Sistem Informasi Kelola Pemberkasan".' }}
            </p>
            @if (filled($keyword))
                <a href="{{ route('projects.index') }}" class="btn-outline mt-5">Tampilkan semua</a>
            @else
                <a href="{{ route('projects.create') }}" class="btn-primary mt-5">@icon('plus', 16) Buat Proyek</a>
            @endif
        </div>
    @else
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80">
                        <tr class="text-left text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="px-5 py-3">Proyek</th>
                            <th class="px-4 py-3 whitespace-nowrap">Tanggal Mulai</th>
                            <th class="px-4 py-3 text-center whitespace-nowrap">Aktivitas</th>
                            <th class="px-4 py-3 text-center whitespace-nowrap">Durasi</th>
                            <th class="px-4 py-3 whitespace-nowrap">Jalur Kritis</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($projects as $project)
                            @php($summary = $summaries[$project->id])
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <a href="{{ route('projects.show', $project) }}" class="block max-w-xs">
                                        <p class="truncate font-bold text-slate-900">{{ $project->nama }}</p>
                                        <p class="mt-0.5 line-clamp-1 text-xs text-slate-400">
                                            {{ $project->deskripsi ?: 'Tanpa deskripsi' }}
                                        </p>
                                    </a>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-slate-600">{{ tanggal_singkat($project->tanggal_mulai) }}</td>
                                <td class="px-4 py-4 text-center text-slate-600">{{ $project->activities_count }}</td>
                                <td class="whitespace-nowrap px-4 py-4 text-center font-semibold text-slate-700">
                                    {{ $summary['duration'] }} hari
                                </td>
                                <td class="px-4 py-4">
                                    @if ($summary['cycle'])
                                        <span class="badge bg-amber-50 text-amber-700">Siklus</span>
                                    @else
                                        <span class="badge bg-rose-50 text-rose-600">{{ $summary['path'] }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('projects.show', $project) }}" class="btn-icon text-slate-500 hover:bg-indigo-50 hover:text-indigo-600" title="Lihat jadwal">
                                            @icon('eye', 16)
                                        </a>
                                        <a href="{{ route('projects.edit', $project) }}" class="btn-icon text-slate-500 hover:bg-slate-100" title="Ubah proyek">
                                            @icon('pencil', 16)
                                        </a>
                                        <form method="POST" action="{{ route('projects.destroy', $project) }}"
                                              onsubmit="return confirm('Hapus proyek ini beserta seluruh aktivitasnya?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon text-slate-500 hover:bg-rose-50 hover:text-rose-600" title="Hapus proyek">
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
        </div>

        <div class="mt-5">
            {{ $projects->links() }}
        </div>
    @endif
@endsection
