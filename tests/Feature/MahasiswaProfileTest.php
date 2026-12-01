<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Faculty;
use App\Models\Major;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MahasiswaProfileTest extends TestCase
{
    use RefreshDatabase;

    private Faculty $facultyA;
    private Faculty $facultyB;
    private Major $majorA;
    private Major $majorB;
    private Batch $batch;

    protected function setUp(): void
    {
        parent::setUp();

        $this->facultyA = Faculty::create(['code' => 'A', 'name' => 'Fakultas A']);
        $this->facultyB = Faculty::create(['code' => 'B', 'name' => 'Fakultas B']);
        $this->majorA = Major::create(['faculty_id' => $this->facultyA->faculty_id, 'code' => 'A1', 'name' => 'Prodi A']);
        $this->majorB = Major::create(['faculty_id' => $this->facultyB->faculty_id, 'code' => 'B1', 'name' => 'Prodi B']);
        $this->batch = Batch::create([
            'year' => 2025, 'cabinet' => 'Kabinet X',
            'schedule_open' => '2025-01-01', 'schedule_close' => '2025-12-31',
        ]);
    }

    private function student(array $profile = [], bool $withProfile = true): User
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        if ($withProfile) {
            Profile::create($profile + [
                'user_id' => $user->user_id,
                'batch_id' => $this->batch->batch_id,
                'faculty_id' => $this->facultyA->faculty_id,
                'major_id' => $this->majorA->major_id,
                'code' => 'F2300001',
                'nim' => 'G0000001',
            ]);
        }

        return $user;
    }

    private function payload(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Nama Baru',
            'username' => 'nama_baru',
            'email' => 'baru@example.com',
            'faculty_id' => $this->facultyB->faculty_id,
            'major_id' => $this->majorB->major_id,
            'nim' => 'G9999999',
            'portfolio' => 'https://github.com/baru',
        ];
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('mahasiswa.profile.edit'))->assertRedirect(route('login'));
    }

    public function test_admin_cannot_access_student_profile_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('mahasiswa.profile.edit'))->assertForbidden();
    }

    public function test_student_sees_profile_page(): void
    {
        $user = $this->student();

        $this->actingAs($user)->get(route('mahasiswa.profile.edit'))
            ->assertOk()
            ->assertSee($user->email)
            ->assertSee('F2300001');
    }

    public function test_student_can_update_account_and_academic_data(): void
    {
        $user = $this->student();

        $this->actingAs($user)
            ->put(route('mahasiswa.profile.update'), $this->payload())
            ->assertRedirect(route('mahasiswa.profile.edit'))
            ->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('nama_baru', $user->username);
        $this->assertSame('baru@example.com', $user->email);

        $profile = $user->profile;
        $this->assertSame($this->majorB->major_id, $profile->major_id);
        $this->assertSame('G9999999', $profile->nim);
        $this->assertSame('https://github.com/baru', $profile->portfolio);
    }

    public function test_batch_and_code_cannot_be_changed_by_student(): void
    {
        $user = $this->student();
        $otherBatch = Batch::create([
            'year' => 2024, 'cabinet' => 'Lama',
            'schedule_open' => '2024-01-01', 'schedule_close' => '2024-12-31',
        ]);

        $this->actingAs($user)->put(route('mahasiswa.profile.update'), $this->payload([
            'batch_id' => $otherBatch->batch_id,
            'code' => 'HACKED',
            'user_id' => 999,
        ]))->assertSessionHasNoErrors();

        $profile = $user->profile->fresh();
        $this->assertSame($this->batch->batch_id, $profile->batch_id);
        $this->assertSame('F2300001', $profile->code);
        $this->assertSame($user->user_id, $profile->user_id);
    }

    public function test_major_must_belong_to_selected_faculty(): void
    {
        $user = $this->student();

        $this->actingAs($user)
            ->put(route('mahasiswa.profile.update'), $this->payload([
                'faculty_id' => $this->facultyA->faculty_id,
                'major_id' => $this->majorB->major_id,
            ]))
            ->assertSessionHasErrors('major_id');
    }

    public function test_username_email_and_nim_must_be_unique_but_own_values_are_allowed(): void
    {
        $other = $this->student(['code' => 'F2300002', 'nim' => 'G0000002']);
        $user = $this->student();

        $this->actingAs($user)
            ->put(route('mahasiswa.profile.update'), $this->payload([
                'username' => $other->username,
                'email' => $other->email,
                'nim' => 'G0000002',
            ]))
            ->assertSessionHasErrors(['username', 'email', 'nim']);

        // Mengirim ulang nilai miliknya sendiri tidak boleh dianggap duplikat.
        $this->actingAs($user)
            ->put(route('mahasiswa.profile.update'), $this->payload([
                'username' => $user->username,
                'email' => $user->email,
                'nim' => 'G0000001',
                'faculty_id' => $this->facultyA->faculty_id,
                'major_id' => $this->majorA->major_id,
            ]))
            ->assertSessionHasNoErrors();
    }

    public function test_student_without_profile_can_still_update_account(): void
    {
        $user = $this->student(withProfile: false);

        $this->actingAs($user)->get(route('mahasiswa.profile.edit'))->assertOk();

        $this->actingAs($user)
            ->put(route('mahasiswa.profile.update'), [
                'name' => 'Tanpa Profil',
                'username' => 'tanpa_profil',
                'email' => 'tp@example.com',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('Tanpa Profil', $user->fresh()->name);
        $this->assertNull($user->fresh()->profile);
    }

    public function test_student_cannot_change_another_students_profile(): void
    {
        $victim = $this->student(['code' => 'F2300002', 'nim' => 'G0000002']);
        $user = $this->student();

        $this->actingAs($user)->put(route('mahasiswa.profile.update'), $this->payload());

        $this->assertSame('G0000002', $victim->profile->fresh()->nim);
    }

    public function test_password_change_requires_current_password(): void
    {
        $user = $this->student();

        $this->actingAs($user)
            ->put(route('mahasiswa.profile.password'), [
                'current_password' => 'salah',
                'password' => 'Baru12345',
                'password_confirmation' => 'Baru12345',
            ])
            ->assertSessionHasErrorsIn('password', 'current_password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_password_can_be_changed(): void
    {
        $user = $this->student();

        $this->actingAs($user)
            ->put(route('mahasiswa.profile.password'), [
                'current_password' => 'password',
                'password' => 'Baru12345',
                'password_confirmation' => 'Baru12345',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success_password');

        $this->assertTrue(Hash::check('Baru12345', $user->fresh()->password));
    }

    public function test_weak_or_unconfirmed_password_is_rejected(): void
    {
        $user = $this->student();

        $this->actingAs($user)
            ->put(route('mahasiswa.profile.password'), [
                'current_password' => 'password',
                'password' => 'pendek',
                'password_confirmation' => 'beda',
            ])
            ->assertSessionHasErrorsIn('password', 'password');
    }
}
