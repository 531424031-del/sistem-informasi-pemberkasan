<?php

namespace App\Support;

use App\Models\Activity;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Mesin penjadwalan proyek.
 *
 * Menghitung Early Start/Finish, Late Start/Finish, kelonggaran (slack),
 * aktivitas kritis, dan tanggal kalender kerja (Senin–Jumat).
 * Metode ini sama dengan perhitungan jalur kritis pada materi Bab 4.
 */
final class Schedule
{
    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @param  list<string>  $criticalCodes
     */
    private function __construct(
        public readonly int $duration,
        public readonly array $rows,
        public readonly array $criticalCodes,
        public readonly bool $hasCycle,
        public readonly ?Carbon $startDate,
        public readonly ?Carbon $finishDate,
    ) {
    }

    /**
     * @param  Collection<int, Activity>  $activities
     */
    public static function build(Collection $activities, ?CarbonInterface $projectStart = null): self
    {
        $activities = $activities->values();

        $duration = [];
        $order = [];
        $preds = [];
        $succs = [];
        $indegree = [];

        foreach ($activities as $index => $activity) {
            $duration[$activity->id] = max(0, (int) $activity->durasi);
            $order[$activity->id] = $index;
            $indegree[$activity->id] = 0;
            $preds[$activity->id] = [];
            $succs[$activity->id] = [];
        }

        foreach ($activities as $activity) {
            foreach ($activity->predecessors as $predecessor) {
                $pid = $predecessor->id;

                if (! isset($duration[$pid]) || $pid === $activity->id) {
                    continue;
                }

                if (in_array($pid, $preds[$activity->id], true)) {
                    continue;
                }

                $preds[$activity->id][] = $pid;
                $succs[$pid][] = $activity->id;
                $indegree[$activity->id]++;
            }
        }

        $queue = array_keys(array_filter($indegree, fn (int $value) => $value === 0));
        usort($queue, fn ($a, $b) => $order[$a] <=> $order[$b]);

        $topological = [];
        $es = [];
        $ef = [];

        while ($queue !== []) {
            $id = array_shift($queue);
            $topological[] = $id;

            $start = 0;
            foreach ($preds[$id] as $pid) {
                $start = max($start, $ef[$pid] ?? 0);
            }

            $es[$id] = $start;
            $ef[$id] = $start + $duration[$id];

            foreach ($succs[$id] as $sid) {
                $indegree[$sid]--;
                if ($indegree[$sid] === 0) {
                    $queue[] = $sid;
                }
            }
        }

        if (count($topological) < count($duration)) {
            return new self(0, [], [], true, null, null);
        }

        $total = $ef === [] ? 0 : max($ef);

        $ls = [];
        $lf = [];
        $slack = [];

        foreach (array_reverse($topological) as $id) {
            $finish = $succs[$id] === []
                ? $total
                : min(array_map(fn ($sid) => $ls[$sid], $succs[$id]));

            $lf[$id] = $finish;
            $ls[$id] = $finish - $duration[$id];
            $slack[$id] = $ls[$id] - $es[$id];
        }

        $rows = [];
        $criticalCodes = [];

        foreach ($activities as $activity) {
            $id = $activity->id;
            $isCritical = ($slack[$id] ?? 0) === 0;
            $isMilestone = (bool) $activity->is_milestone || $duration[$id] === 0;

            $rows[$id] = [
                'activity' => $activity,
                'es' => $es[$id],
                'ef' => $ef[$id],
                'ls' => $ls[$id],
                'lf' => $lf[$id],
                'slack' => $slack[$id],
                'critical' => $isCritical,
                'milestone' => $isMilestone,
                'pred' => $preds[$id],
                'succ' => $succs[$id],
                'start' => null,
                'finish' => null,
            ];

            if ($isCritical) {
                $criticalCodes[$id] = $es[$id];
            }
        }

        $startDate = null;
        $finishDate = null;

        if ($projectStart !== null && $activities->isNotEmpty()) {
            $startDate = self::workingDay(0, $projectStart);
            $finishDate = self::workingDay(max($total - 1, 0), $projectStart);

            foreach ($rows as $id => $row) {
                $rows[$id]['start'] = self::workingDay($row['es'], $projectStart);
                $rows[$id]['finish'] = self::workingDay(
                    max($row['ef'] - 1, $row['es']),
                    $projectStart
                );
            }
        }

        uasort($criticalCodes, fn ($a, $b) => $a <=> $b);

        return new self(
            duration: $total,
            rows: $rows,
            criticalCodes: array_keys($criticalCodes),
            hasCycle: false,
            startDate: $startDate,
            finishDate: $finishDate,
        );
    }

    /** Kode aktivitas kritis berurutan, misalnya B–E–H–J. */
    public function criticalPathLabel(): string
    {
        if ($this->criticalCodes === []) {
            return '–';
        }

        $codes = array_map(fn ($id) => $this->rows[$id]['activity']->kode, $this->criticalCodes);

        return implode(' – ', $codes);
    }

    public function criticalCount(): int
    {
        return count($this->criticalCodes);
    }

    /**
     * Tanggal kalender kerja (lewati Sabtu dan Minggu).
     */
    public static function workingDay(int $offset, CarbonInterface $start): Carbon
    {
        $date = Carbon::parse($start->toDateString());
        $offset = max(0, $offset);

        while ($date->isWeekend()) {
            $date->addDay();
        }

        $added = 0;
        while ($added < $offset) {
            $date->addDay();

            if (! $date->isWeekend()) {
                $added++;
            }
        }

        return $date;
    }
}
