@php
    $rows = $schedule->rows;
    $total = max($schedule->duration, 1);
    $dayWidth = $total > 60 ? 18 : ($total > 30 ? 24 : 34);
    $chartWidth = $total * $dayWidth;
    $labelWidth = 210;
@endphp

@if ($rows === [])
    <p class="px-5 py-10 text-center text-sm text-slate-500">
        Belum ada aktivitas. Tambahkan aktivitas untuk melihat Gantt chart.
    </p>
@else
    <div class="overflow-x-auto">
        <div style="min-width: {{ $labelWidth + $chartWidth + 24 }}px">
            {{-- Ruler --}}
            <div class="flex border-b border-slate-100 bg-slate-50/70">
                <div class="shrink-0 px-4 py-2.5 text-[11px] font-bold uppercase tracking-wider text-slate-400"
                     style="width: {{ $labelWidth }}px">Aktivitas</div>
                <div class="relative flex-1" style="height: 34px">
                    @for ($day = 1; $day <= $total; $day++)
                        <div class="absolute top-0 flex h-full items-center justify-center border-l border-slate-100 text-[10px] font-semibold text-slate-400"
                             style="left: {{ ($day - 1) * $dayWidth }}px; width: {{ $dayWidth }}px">
                            {{ $dayWidth >= 24 || $day % 5 === 0 ? $day : '' }}
                        </div>
                    @endfor
                </div>
            </div>

            {{-- Rows --}}
            @foreach ($activities as $activity)
                @php($row = $rows[$activity->id] ?? null)
                @continue($row === null)
                @php($isCritical = $row['critical'])
                @php($left = $row['es'] * $dayWidth)
                @php($width = max($row['activity']->durasi * $dayWidth, 8))

                <div class="flex border-b border-slate-50 last:border-0 hover:bg-slate-50/60">
                    <div class="shrink-0 px-4 py-3" style="width: {{ $labelWidth }}px">
                        <p class="flex items-center gap-1.5 text-xs font-bold text-slate-800">
                            <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-extrabold text-slate-600">{{ $activity->kode }}</span>
                            <span class="truncate">{{ $activity->nama }}</span>
                        </p>
                        <p class="mt-1 text-[10px] text-slate-400">
                            {{ $row['start'] ? tanggal_singkat($row['start']) : '' }}
                            @if ($row['finish'] && $row['finish']->ne($row['start']))
                                – {{ tanggal_singkat($row['finish']) }}
                            @endif
                            &middot; {{ $activity->durasi }} hari
                        </p>
                    </div>

                    <div class="relative flex-1"
                         style="height: 56px; background-image: repeating-linear-gradient(to right, transparent, transparent {{ $dayWidth - 1 }}px, #f1f5f9 {{ $dayWidth - 1 }}px, #f1f5f9 {{ $dayWidth }}px);">
                        @if ($row['milestone'])
                            <div class="absolute top-1/2 h-3.5 w-3.5 -translate-y-1/2 rotate-45 rounded-sm {{ $isCritical ? 'bg-rose-500' : 'bg-indigo-500' }}"
                                 style="left: {{ max($left - 6, 0) }}px"
                                 title="Milestone {{ $activity->kode }}"></div>
                        @else
                            <div class="absolute top-1/2 flex h-6 -translate-y-1/2 items-center justify-center rounded-md text-[10px] font-extrabold text-white shadow-sm {{ $isCritical ? 'bg-rose-500' : 'bg-indigo-500' }}"
                                 style="left: {{ $left }}px; width: {{ $width }}px"
                                 title="{{ $activity->kode }} · {{ $activity->durasi }} hari">
                                {{-- bars shorter than 30px keep a clean look --}}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-4 border-t border-slate-100 px-5 py-3 text-[11px] font-semibold text-slate-500">
        <span class="flex items-center gap-1.5"><span class="h-2.5 w-5 rounded bg-indigo-500"></span> Aktivitas normal</span>
        <span class="flex items-center gap-1.5"><span class="h-2.5 w-5 rounded bg-rose-500"></span> Aktivitas kritis</span>
        <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rotate-45 rounded-sm bg-indigo-500"></span> Milestone</span>
    </div>
@endif
