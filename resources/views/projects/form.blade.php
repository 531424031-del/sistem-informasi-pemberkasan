@extends('layouts.app')

@section('title', $project ? 'Ubah Proyek' : 'Proyek Baru')

@section('content')
    <div class="mb-6">
        <a href="{{ $project ? route('projects.show', $project) : route('projects.index') }}"
           class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 transition hover:text-slate-800">
            @icon('arrow-left', 14) Kembali
        </a>
        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">
            {{ $project ? 'Ubah Proyek' : 'Proyek Baru' }}
        </h1>
        <p class="mt-1.5 text-sm text-slate-500">
            Isi nama, deskripsi, dan tanggal mulai proyek. Aktivitas ditambahkan setelah proyek dibuat.
        </p>
    </div>

    <form method="POST" action="{{ $project ? route('projects.update', $project) : route('projects.store') }}" class="card max-w-2xl p-6">
        @csrf
        @if ($project)
            @method('PUT')
        @endif

        <div class="space-y-5">
            <div>
                <label for="nama" class="field-label">Nama Proyek <span class="text-rose-500">*</span></label>
                <input id="nama" name="nama" type="text" required maxlength="255"
                       value="{{ old('nama', $project?->nama) }}"
                       placeholder="Pengembangan Sistem Informasi Kelola Pemberkasan"
                       class="field-input @error('nama') border-rose-300 @enderror">
                @error('nama')
                    <p class="field-error">@icon('alert-circle', 13) {{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="field-label">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="2000"
                          placeholder="Tujuan proyek, lingkup pekerjaan, atau catatan penting."
                          class="field-input @error('deskripsi') border-rose-300 @enderror">{{ old('deskripsi', $project?->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="field-error">@icon('alert-circle', 13) {{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tanggal_mulai" class="field-label">Tanggal Mulai <span class="text-rose-500">*</span></label>
                <input id="tanggal_mulai" name="tanggal_mulai" type="date" required
                       value="{{ old('tanggal_mulai', $project?->tanggal_mulai?->toDateString() ?? now()->toDateString()) }}"
                       class="field-input max-w-xs @error('tanggal_mulai') border-rose-300 @enderror">
                <p class="mt-1.5 text-xs text-slate-400">Perhitungan jadwal memakai hari kerja Senin–Jumat.</p>
                @error('tanggal_mulai')
                    <p class="field-error">@icon('alert-circle', 13) {{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-7 flex flex-col-reverse gap-2 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ $project ? route('projects.show', $project) : route('projects.index') }}" class="btn-outline">Batal</a>
            <button type="submit" class="btn-primary">@icon('save', 16) {{ $project ? 'Simpan Perubahan' : 'Simpan Proyek' }}</button>
        </div>
    </form>
@endsection
