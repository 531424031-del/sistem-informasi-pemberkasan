<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use App\Support\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ProjectSchedulingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Proyek contoh dari Tabel 4.2 materi Bab 4.
     *
     * @param  array<int, array{0: string, 1: string, 2: int, 3: list<string>}>  $rows
     */
    private function makeProject(User $user, array $rows = []): Project
    {
        $project = $user->projects()->create([
            'nama' => 'Pengembangan Sistem Informasi Kelola Pemberkasan',
            'deskripsi' => 'Proyek contoh Tabel 4.2.',
            'tanggal_mulai' => '2026-12-28',
        ]);

        $created = [];

        foreach ($rows as $index => [$kode, $nama, $durasi, $pendahulu]) {
            $activity = $project->activities()->create([
                'kode' => $kode,
                'nama' => $nama,
                'durasi' => $durasi,
                'urutan' => $index + 1,
            ]);

            $created[$kode] = $activity;

            if ($pendahulu !== []) {
                $activity->predecessors()->sync(
                    array_map(fn (string $code) => $created[$code]->id, $pendahulu)
                );
            }
        }

        return $project->fresh();
    }

    /** @return array<int, array{0: string, 1: string, 2: int, 3: list<string>}> */
    private function tabel42(): array
    {
        return [
            ['A', 'Analisis Kebutuhan Software', 1, []],
            ['B', 'Pemodelan Sistem', 2, []],
            ['C', 'Analisis Kebutuhan Hardware', 3, []],
            ['D', 'Pengadaan & Instalasi DBMS', 5, ['A']],
            ['E', 'Desain Input Output', 7, ['B']],
            ['F', 'Desain Interface ke User', 4, ['B']],
            ['G', 'Pengadaan Hardware', 12, ['C']],
            ['H', 'Programming', 21, ['D', 'E']],
            ['I', 'Instalasi Hardware', 2, ['G']],
            ['J', 'Implementasi', 3, ['F', 'H', 'I']],
        ];
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/projects')->assertRedirect('/login');
    }

    public function test_login_works_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'mahasiswa@contoh.id',
            'password' => 'password',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_project_can_be_created_shown_updated_and_deleted(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/projects', [
            'nama' => 'Proyek Uji Coba',
            'deskripsi' => 'Deskripsi proyek.',
            'tanggal_mulai' => '2026-12-28',
        ])->assertRedirect();

        $project = Project::firstOrFail();
        $this->assertSame('Proyek Uji Coba', $project->nama);
        $this->assertSame($user->id, $project->user_id);

        $this->actingAs($user)->get('/projects/'.$project->id)->assertOk()->assertSee('Proyek Uji Coba');

        $this->actingAs($user)->put('/projects/'.$project->id, [
            'nama' => 'Proyek Diperbarui',
            'deskripsi' => null,
            'tanggal_mulai' => '2027-01-04',
        ])->assertRedirect();

        $this->assertSame('Proyek Diperbarui', $project->fresh()->nama);

        $this->actingAs($user)->delete('/projects/'.$project->id)->assertRedirect('/projects');
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_project_requires_name_and_start_date(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/projects', [
            'nama' => '',
            'tanggal_mulai' => '',
        ])->assertSessionHasErrors(['nama', 'tanggal_mulai']);
    }

    public function test_activity_can_be_created_with_predecessor(): void
    {
        $user = User::factory()->create();
        $project = $this->makeProject($user, [
            ['A', 'Analisis Kebutuhan Software', 1, []],
        ]);

        $this->actingAs($user)->post('/projects/'.$project->id.'/activities', [
            'kode' => 'b',
            'nama' => 'Pemodelan Sistem',
            'durasi' => 2,
            'pendahulu' => [$project->activities()->first()->id],
            'urutan' => 2,
        ])->assertRedirect('/projects/'.$project->id);

        $activity = $project->activities()->where('kode', 'B')->firstOrFail();

        $this->assertSame(2, $activity->durasi);
        $this->assertSame(['A'], $activity->predecessors()->pluck('kode')->all());
    }

    public function test_activity_code_must_be_unique_inside_project(): void
    {
        $user = User::factory()->create();
        $project = $this->makeProject($user, [
            ['A', 'Analisis Kebutuhan Software', 1, []],
        ]);

        $this->actingAs($user)->post('/projects/'.$project->id.'/activities', [
            'kode' => 'A',
            'nama' => 'Aktivitas Kembar',
            'durasi' => 2,
        ])->assertSessionHasErrors('kode');
    }

    public function test_activity_duration_must_be_a_positive_number(): void
    {
        $user = User::factory()->create();
        $project = $this->makeProject($user);

        $this->actingAs($user)->post('/projects/'.$project->id.'/activities', [
            'kode' => 'Z',
            'nama' => 'Durasi Salah',
            'durasi' => -3,
        ])->assertSessionHasErrors('durasi');
    }

    public function test_show_page_uses_tabel_4_2_schedule(): void
    {
        $user = User::factory()->create();
        $project = $this->makeProject($user, $this->tabel42());

        $this->actingAs($user)->get('/projects/'.$project->id)
            ->assertOk()
            ->assertViewHas('schedule', function (Schedule $schedule) {
                return ! $schedule->hasCycle
                    && $schedule->duration === 33
                    && $schedule->criticalPathLabel() === 'B – E – H – J';
            });
    }

    public function test_predecessor_cycle_is_rejected_and_relations_unchanged(): void
    {
        $user = User::factory()->create();
        $project = $this->makeProject($user, [
            ['A', 'Aktivitas A', 1, []],
            ['B', 'Aktivitas B', 2, ['A']],
        ]);

        $activityA = $project->activities()->where('kode', 'A')->firstOrFail();
        $activityB = $project->activities()->where('kode', 'B')->firstOrFail();

        $this->actingAs($user)->put('/projects/'.$project->id.'/activities/'.$activityA->id, [
            'kode' => 'A',
            'nama' => 'Aktivitas A',
            'durasi' => 1,
            'pendahulu' => [$activityB->id],
        ])->assertSessionHasErrors('pendahulu');

        $this->assertSame([], $activityA->fresh()->predecessors()->pluck('activities.id')->all());
    }

    public function test_user_cannot_open_another_users_project(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $project = $this->makeProject($owner, [
            ['A', 'Aktivitas A', 1, []],
        ]);

        $this->actingAs($other)->get('/projects/'.$project->id)->assertNotFound();
        $this->actingAs($other)->get('/projects/'.$project->id.'/edit')->assertNotFound();
    }

    public function test_project_search_filters_by_keyword(): void
    {
        $user = User::factory()->create();
        $this->makeProject($user);
        $user->projects()->create([
            'nama' => 'Aplikasi Kasir Toko',
            'deskripsi' => null,
            'tanggal_mulai' => '2026-12-29',
        ]);

        $this->actingAs($user)->get('/projects?q=pemberkasan')
            ->assertOk()
            ->assertViewHas('projects', fn ($projects) => $projects->total() === 1);
    }

    public function test_dashboard_summarises_projects(): void
    {
        $user = User::factory()->create();
        $this->makeProject($user, $this->tabel42());

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertViewHas('projectCount', 1)
            ->assertViewHas('activityCount', 10);
    }

    public function test_activity_can_be_deleted_and_schedule_updates(): void
    {
        $user = User::factory()->create();
        $project = $this->makeProject($user, $this->tabel42());
        $activityJ = $project->activities()->where('kode', 'J')->firstOrFail();

        $this->actingAs($user)
            ->delete('/projects/'.$project->id.'/activities/'.$activityJ->id)
            ->assertRedirect('/projects/'.$project->id);

        $schedule = Schedule::build($project->fresh()->activities()->with('predecessors')->get());

        $this->assertSame(30, $schedule->duration);
        $this->assertSame('B – E – H', $schedule->criticalPathLabel());
    }

    public function test_logout_ends_the_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_working_day_skips_weekend(): void
    {
        $start = Carbon::parse('2026-12-25'); // Jumat

        $this->assertSame('2026-12-25', Schedule::workingDay(0, $start)->toDateString());
        $this->assertSame('2026-12-28', Schedule::workingDay(1, $start)->toDateString());
        $this->assertSame('2026-12-31', Schedule::workingDay(4, $start)->toDateString());
    }
}
