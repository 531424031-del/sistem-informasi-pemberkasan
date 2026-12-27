<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Akun demo + proyek contoh yang datanya diambil dari Tabel 4.2
     * materi Bab 4: "Jadwal proyek untuk Proyek Pengembangan Sistem
     * Informasi Kelola Pemberkasan" (aktivitas A–J).
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'mahasiswa@contoh.id'],
            [
                'name' => 'Mahasiswa Demo',
                'password' => 'password',
            ]
        );

        if ($user->projects()->exists()) {
            return;
        }

        $project = $user->projects()->create([
            'nama' => 'Pengembangan Sistem Informasi Kelola Pemberkasan',
            'deskripsi' => 'Proyek pengadaan sistem informasi kelola pemberkasan. Data aktivitas, durasi, dan pendahulu mengikuti Tabel 4.2 pada materi Bab 4 (Teknik Perancangan ARSI).',
            'tanggal_mulai' => now()->startOfWeek()->toDateString(),
        ]);

        // [kode, nama, durasi, pendahulu, urutan]
        $rows = [
            ['A', 'Analisis Kebutuhan Software', 1, [], 1],
            ['B', 'Pemodelan Sistem', 2, [], 2],
            ['C', 'Analisis Kebutuhan Hardware', 3, [], 3],
            ['D', 'Pengadaan & Instalasi DBMS', 5, ['A'], 4],
            ['E', 'Desain Input Output', 7, ['B'], 5],
            ['F', 'Desain Interface ke User', 4, ['B'], 6],
            ['G', 'Pengadaan Hardware', 12, ['C'], 7],
            ['H', 'Programming', 21, ['D', 'E'], 8],
            ['I', 'Instalasi Hardware', 2, ['G'], 9],
            ['J', 'Implementasi', 3, ['F', 'H', 'I'], 10],
        ];

        $created = [];

        foreach ($rows as [$kode, $nama, $durasi, $pendahulu, $urutan]) {
            $activity = $project->activities()->create([
                'kode' => $kode,
                'nama' => $nama,
                'durasi' => $durasi,
                'urutan' => $urutan,
                'is_milestone' => $durasi === 0,
            ]);

            $created[$kode] = $activity;
        }

        foreach ($rows as [$kode, , , $pendahulu]) {
            $ids = array_map(fn (string $code) => $created[$code]->id, $pendahulu);

            if ($ids !== []) {
                $created[$kode]->predecessors()->sync($ids);
            }
        }
    }
}
