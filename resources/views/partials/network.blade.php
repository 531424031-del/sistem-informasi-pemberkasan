@php
    $rows = $schedule->rows;

    $order = [];
    foreach ($activities as $activity) {
        if (isset($rows[$activity->id])) {
            $order[] = $activity->id;
        }
    }

    $esValues = array_values(array_unique(array_map(fn ($id) => $rows[$id]['es'], $order)));
    sort($esValues);
    $columnOf = array_flip($esValues);

    $nodeW = 118;
    $nodeH = 44;
    $gapX = 58;
    $gapY = 30;
    $pad = 18;

    $columns = max(count($esValues), 1);
    $width = $pad * 2 + $columns * $nodeW + max($columns - 1, 0) * $gapX;
    $height = $pad * 2 + max(count($order), 1) * $nodeH + max(count($order) - 1, 0) * $gapY;

    $pos = [];
    foreach ($order as $index => $id) {
        $pos[$id] = [
            'x' => $pad + $columnOf[$rows[$id]['es']] * ($nodeW + $gapX),
            'y' => $pad + $index * ($nodeH + $gapY),
        ];
    }
@endphp

@if ($order === [])
    <p class="px-5 py-10 text-center text-sm text-slate-500">Diagram jaringan muncul setelah ada aktivitas.</p>
@else
    <div class="px-4 py-5">
        <svg viewBox="0 0 {{ $width }} {{ $height }}" preserveAspectRatio="xMidYMid meet"
             class="mx-auto h-auto w-full" role="img" aria-label="Diagram jaringan proyek">
            <defs>
                <marker id="arrow" markerWidth="9" markerHeight="9" refX="8" refY="4.5" orient="auto">
                    <path d="M0 0 L9 4.5 L0 9 z" fill="#94a3b8"/>
                </marker>
                <marker id="arrow-critical" markerWidth="9" markerHeight="9" refX="8" refY="4.5" orient="auto">
                    <path d="M0 0 L9 4.5 L0 9 z" fill="#f43f5e"/>
                </marker>
            </defs>

            {{-- Edges --}}
            @foreach ($order as $id)
                @foreach ($rows[$id]['pred'] as $predId)
                    @continue(! isset($pos[$predId]))
                    @php($from = $pos[$predId])
                    @php($to = $pos[$id])
                    @php($x1 = $from['x'] + $nodeW)
                    @php($y1 = $from['y'] + $nodeH / 2)
                    @php($x2 = $to['x'])
                    @php($y2 = $to['y'] + $nodeH / 2)
                    @php($mid = ($x1 + $x2) / 2)
                    @php($critical = $rows[$id]['critical'] && $rows[$predId]['critical'])
                    <path d="M {{ $x1 }} {{ $y1 }} C {{ $mid }} {{ $y1 }}, {{ $mid }} {{ $y2 }}, {{ $x2 }} {{ $y2 }}"
                          fill="none"
                          stroke="{{ $critical ? '#f43f5e' : '#cbd5e1' }}"
                          stroke-width="{{ $critical ? 2 : 1.5 }}"
                          marker-end="url(#{{ $critical ? 'arrow-critical' : 'arrow' }})"/>
                @endforeach
            @endforeach

            {{-- Nodes --}}
            @foreach ($order as $id)
                @php($row = $rows[$id])
                @php($point = $pos[$id])
                <g>
                    <rect x="{{ $point['x'] }}" y="{{ $point['y'] }}" width="{{ $nodeW }}" height="{{ $nodeH }}" rx="10"
                          fill="{{ $row['critical'] ? '#fff1f2' : '#ffffff' }}"
                          stroke="{{ $row['critical'] ? '#f43f5e' : '#e2e8f0' }}"
                          stroke-width="{{ $row['critical'] ? 2 : 1.5 }}"/>
                    <text x="{{ $point['x'] + 12 }}" y="{{ $point['y'] + 19 }}"
                          font-size="13" font-weight="800" fill="{{ $row['critical'] ? '#e11d48' : '#0f172a' }}">
                        {{ $row['activity']->kode }}
                    </text>
                    <text x="{{ $point['x'] + 12 }}" y="{{ $point['y'] + 33 }}"
                          font-size="10" font-weight="600" fill="#94a3b8">
                        {{ $row['activity']->durasi }} hari &middot; ES {{ $row['es'] }}
                    </text>
                </g>
            @endforeach
        </svg>
    </div>

    <div class="flex flex-wrap items-center gap-4 border-t border-slate-100 px-5 py-3 text-[11px] font-semibold text-slate-500">
        <span class="flex items-center gap-1.5"><span class="h-2.5 w-5 rounded border border-slate-300 bg-white"></span> Aktivitas normal</span>
        <span class="flex items-center gap-1.5"><span class="h-2.5 w-5 rounded border border-rose-500 bg-rose-50"></span> Jalur kritis</span>
        <span class="text-slate-400">Panah menunjukkan aktivitas pendahulu → aktivitas berikutnya.</span>
    </div>
@endif
