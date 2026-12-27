@extends('layouts.app')

@section('title', $activity ? 'Ubah Aktivitas' : 'Aktivitas Baru')

@section('content')
    <div class="mb-6">
        <a href="{{ route('projects.show', $project) }}"
           class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 transition hover:text-slate-800">
            @icon('arrow-left', 14) {{ $project->nama }}
        </a>
        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">
            {{ $activity ? 'Ubah Aktivitas' : 'Aktivitas Baru' }}
        </h1>
        <p class="mt-1.5 text-sm text-slate-500">
            Isi kode, nama, durasi, dan aktivitas pendahulu. Jadwal dihitung ulang setelah disimpan.
        </p>
    </div>

    <form method="POST"
          action="{{ $activity ? route('projects.activities.update', [$project, $activity]) : route('projects.activities.store', $project) }}"
          class="card max-w-3xl p-6">
        @csrf
        @if ($activity)
            @method('PUT')
        @endif

        @if ($errors->any())
            <div class="mb-5 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3">
                <span class="mt-0.5 shrink-0 text-rose-500">@icon('alert-circle', 17)</span>
                <div class="text-xs font-medium leading-relaxed text-rose-800">
                    Data belum lengkap. Periksa kembali isian yang bertanda merah.
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="kode" class="field-label">Kode Aktivitas <span class="text-rose-500">*</span></label>
                <input id="kode" name="kode" type="text" required maxlength="10" style="text-transform: uppercase"
                       value="{{ old('kode', $activity?->kode) }}" placeholder="A"
                       class="field-input @error('kode') border-rose-300 @enderror">
                @error('kode')
                    <p class="field-error">@icon('alert-circle', 13) {{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="urutan" class="field-label">Urutan Tampil</label>
                <input id="urutan" name="urutan" type="number" min="0" max="999"
                       value="{{ old('urutan', $activity?->urutan ?? ((int) $options->max('urutan') + 1)) }}"
                       class="field-input @error('urutan') border-rose-300 @enderror">
                @error('urutan')
                    <p class="field-error">@icon('alert-circle', 13) {{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="nama" class="field-label">Nama Aktivitas <span class="text-rose-500">*</span></label>
                <input id="nama" name="nama" type="text" required maxlength="255"
                       value="{{ old('nama', $activity?->nama) }}" placeholder="Analisis Kebutuhan Software"
                       class="field-input @error('nama') border-rose-300 @enderror">
                @error('nama')
                    <p class="field-error">@icon('alert-circle', 13) {{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="durasi" class="field-label">Durasi (hari kerja) <span class="text-rose-500">*</span></label>
                <input id="durasi" name="durasi" type="number" required min="0" max="999"
                       value="{{ old('durasi', $activity?->durasi ?? 1) }}"
                       class="field-input @error('durasi') border-rose-300 @enderror">
                <p class="mt-1.5 text-xs text-slate-400">Isi 0 untuk milestone.</p>
                @error('durasi')
                    <p class="field-error">@icon('alert-circle', 13) {{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-end">
                <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200 px-3.5 py-2.5">
                    <input type="checkbox" name="is_milestone" value="1" @checked(old('is_milestone', $activity?->is_milestone))
                           class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm font-semibold text-slate-700">Tandai sebagai milestone</span>
                </label>
            </div>
        </div>

        <div class="mt-6">
            <p class="field-label">Aktivitas Pendahulu</p>
            <p class="mb-3 text-xs text-slate-400">
                Pilih aktivitas yang harus selesai sebelum aktivitas ini dimulai. Kosongkan bila boleh dimulai kapan saja.
            </p>

            @php($oldPendahulu = old('pendahulu', $selected))

            @if ($options->isEmpty())
                <p class="rounded-xl bg-slate-50 px-3.5 py-3 text-xs text-slate-500">
                    Belum ada aktivitas lain pada proyek ini.
                </p>
            @else
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @foreach ($options as $option)
                        <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-slate-200 px-3.5 py-2.5 transition hover:border-indigo-300 hover:bg-indigo-50/40">
                            <input type="checkbox" name="pendahulu[]" value="{{ $option->id }}"
                                   @checked(in_array($option->id, array_map('intval', (array) $oldPendahulu), true))
                                   class="mt-0.5 h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="min-w-0">
                                <span class="block text-sm font-bold text-slate-800">{{ $option->kode }} · {{ $option->nama }}</span>
                                <span class="block text-[11px] text-slate-400">{{ $option->durasi }} hari</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif

            @error('pendahulu')
                <p class="field-error">@icon('alert-circle', 13) {{ $message }}</p>
            @enderror
            @error('pendahulu.*')
                <p class="field-error">@icon('alert-circle', 13) {{ $message }}</p>
            @enderror
        </div>

        <div class="mt-7 flex flex-col-reverse gap-2 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('projects.show', $project) }}" class="btn-outline">Batal</a>
            <button type="submit" class="btn-primary">@icon('save', 16) {{ $activity ? 'Simpan Perubahan' : 'Simpan Aktivitas' }}</button>
        </div>
    </form>
@endsection
