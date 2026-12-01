<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Brainstorming;
use App\Models\Faculty;
use App\Models\Major;
use App\Models\MentoringRequest;
use App\Models\Profile;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use App\Models\WorkReview;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaMentoringTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Profile $profile;
    private Team $team;
    private Batch $batch;

    protected function setUp(): void
    {
        parent::setUp();

        $faculty = Faculty::create(['code' => 'A', 'name' => 'Fakultas A']);
        $major = Major::create(['faculty_id' => $faculty->faculty_id, 'code' => 'A1', 'name' => 'Prodi A']);

        // Batch aktif: periode mencakup hari ini
        $this->batch = Batch::create([
            'year' => (int) date('Y'),
            'cabinet' => 'Kabinet X',
            'schedule_open' => today()->subDays(10)->toDateString(),
            'schedule_close' => today()->addDays(30)->toDateString(),
        ]);

        $this->user = User::factory()->create(['role' => 'mahasiswa']);
        $this->profile = Profile::create([
            'user_id' => $this->user->user_id,
            'batch_id' => $this->batch->batch_id,
            'faculty_id' => $faculty->faculty_id,
            'major_id' => $major->major_id,
            'code' => 'F2300001',
            'nim' => 'G0000001',
        ]);

        $this->team = $this->makeTeamFor($this->profile);
    }

    private function makeTeamFor(Profile $profile): Team
    {
        $team = Team::create([]);

        TeamMember::create([
            'team_id' => $team->team_id,
            'profile_id' => $profile->profile_id,
            'team_role' => 'Ketua',
            'status' => 'Active',
        ]);

        return $team;
    }

    private function payload(array $overrides = []): array
    {
        return $overrides + [
            'team_id' => $this->team->team_id,
            'mentoring_type' => 'Brainstorming',
            'competition_stage' => 'Proposal',
            'deadline' => today()->addDays(7)->toDateString(),
            'topics' => 'Ide solusi pertanian cerdas',
            'notes' => 'Butuh arahan',
        ];
    }

    public function test_batch_helper_finds_only_the_running_batch(): void
    {
        $this->assertSame($this->batch->batch_id, Batch::current()->batch_id);

        $this->batch->update(['schedule_close' => today()->subDay()->toDateString()]);
        $this->assertNull(Batch::current());
    }

    public function test_brainstorming_request_is_created_with_topics_only(): void
    {
        $this->actingAs($this->user)
            ->post(route('mahasiswa.mentoring.store'), $this->payload())
            ->assertRedirect(route('mahasiswa.mentoring.index'))
            ->assertSessionHas('success');

        $request = MentoringRequest::firstOrFail();
        $this->assertSame('Diajukan', $request->mentoring_status);
        $this->assertSame($this->batch->batch_id, $request->batch_id);
        $this->assertNull($request->mentor_id);
        $this->assertSame('Ide solusi pertanian cerdas', $request->brainstorming->topics);
        $this->assertNull($request->workReview);
        $this->assertSame('Brainstorming', $request->mentoring_type);
    }

    public function test_work_review_request_is_created_with_link_only(): void
    {
        $this->actingAs($this->user)
            ->post(route('mahasiswa.mentoring.store'), $this->payload([
                'mentoring_type' => 'Work Review',
                'work_link' => 'https://drive.google.com/file/d/abc',
                'topics' => 'harus diabaikan',
            ]))
            ->assertSessionHasNoErrors();

        $request = MentoringRequest::firstOrFail();
        $this->assertSame('https://drive.google.com/file/d/abc', $request->workReview->work_link);
        $this->assertNull($request->brainstorming);
        $this->assertSame(0, Brainstorming::count());
        $this->assertSame('Work Review', $request->mentoring_type);
    }

    public function test_type_specific_field_is_required(): void
    {
        $this->actingAs($this->user)
            ->post(route('mahasiswa.mentoring.store'), $this->payload(['topics' => '']))
            ->assertSessionHasErrors('topics');

        $this->actingAs($this->user)
            ->post(route('mahasiswa.mentoring.store'), $this->payload([
                'mentoring_type' => 'Work Review',
                'work_link' => '',
            ]))
            ->assertSessionHasErrors('work_link');

        $this->assertSame(0, MentoringRequest::count());
    }

    public function test_work_link_must_be_http_or_https(): void
    {
        foreach (['javascript:alert(1)', 'not a url', 'ftp://x.test/file'] as $bad) {
            $this->actingAs($this->user)
                ->post(route('mahasiswa.mentoring.store'), $this->payload([
                    'mentoring_type' => 'Work Review',
                    'work_link' => $bad,
                ]))
                ->assertSessionHasErrors('work_link');
        }

        $this->assertSame(0, WorkReview::count());
    }

    public function test_request_is_rejected_when_no_batch_is_active(): void
    {
        $this->batch->update(['schedule_open' => today()->addDays(5)->toDateString()]);

        $this->actingAs($this->user)
            ->post(route('mahasiswa.mentoring.store'), $this->payload())
            ->assertSessionHas('error');

        $this->assertSame(0, MentoringRequest::count());

        $this->actingAs($this->user)
            ->get(route('mahasiswa.mentoring.index'))
            ->assertOk()
            ->assertSee('Pengajuan Sedang Ditutup');
    }

    public function test_deadline_must_be_inside_the_batch_period(): void
    {
        $this->actingAs($this->user)
            ->post(route('mahasiswa.mentoring.store'), $this->payload([
                'deadline' => today()->addDays(60)->toDateString(),  // setelah batch ditutup
            ]))
            ->assertSessionHasErrors('deadline');

        $this->actingAs($this->user)
            ->post(route('mahasiswa.mentoring.store'), $this->payload([
                'deadline' => today()->subDay()->toDateString(),     // sudah lewat
            ]))
            ->assertSessionHasErrors('deadline');
    }

    public function test_student_cannot_request_for_a_team_they_do_not_belong_to(): void
    {
        $other = User::factory()->create(['role' => 'mahasiswa']);
        $otherProfile = Profile::create([
            'user_id' => $other->user_id,
            'batch_id' => $this->batch->batch_id,
            'faculty_id' => $this->profile->faculty_id,
            'major_id' => $this->profile->major_id,
            'code' => 'F2300002',
            'nim' => 'G0000002',
        ]);
        $foreignTeam = $this->makeTeamFor($otherProfile);

        $this->actingAs($this->user)
            ->post(route('mahasiswa.mentoring.store'), $this->payload(['team_id' => $foreignTeam->team_id]))
            ->assertSessionHas('error');

        $this->assertSame(0, MentoringRequest::count());
    }

    public function test_student_sees_status_and_request_details(): void
    {
        $this->actingAs($this->user)->post(route('mahasiswa.mentoring.store'), $this->payload());

        MentoringRequest::firstOrFail()->update(['mentoring_status' => 'Closed']);

        $this->actingAs($this->user)
            ->get(route('mahasiswa.mentoring.index'))
            ->assertOk()
            ->assertSee('Closed')
            ->assertSee('Ide solusi pertanian cerdas');
    }

    public function test_status_values_match_the_database_enum(): void
    {
        $this->assertSame(['Diajukan', 'Sedang dicarikan mentor', 'Closed'], MentoringRequest::STATUSES);
    }
}
