<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $now = now();

        /*
            |--------------------------------------------------------------------------
            | 1. FACULTIES
            |--------------------------------------------------------------------------
            */

        $faculty1 = DB::table('faculties')->insertGetId([
            'code' => 'FAP',
            'name' => 'Fakultas Pertanian',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'faculty_id');

        $faculty2 = DB::table('faculties')->insertGetId([
            'code' => 'FEM',
            'name' => 'Fakultas Ekonomi dan Manajemen',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'faculty_id');


        /*
            |--------------------------------------------------------------------------
            | 2. MAJORS
            |--------------------------------------------------------------------------
            */

        $major1 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'STK',
            'name' => 'Statistika',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major2 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty2,
            'code' => 'INF',
            'name' => 'Ilmu Komputer',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major3 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty2,
            'code' => 'MNJ',
            'name' => 'Manajemen',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');


        /*
            |--------------------------------------------------------------------------
            | 3. BATCHES
            |--------------------------------------------------------------------------
            */

        $batch1 = DB::table('batches')->insertGetId([
            'year' => 2025,
            'cabinet' => 'Kabinet Inspirasi',
            'schedule_open' => '2025-01-01',
            'schedule_close' => '2025-12-31',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'batch_id');

        $batch2 = DB::table('batches')->insertGetId([
            'year' => 2026,
            'cabinet' => 'Kabinet Kolaborasi',
            'schedule_open' => '2026-01-01',
            'schedule_close' => '2026-12-31',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'batch_id');


        /*
            |--------------------------------------------------------------------------
            | 4. MENTORS
            |--------------------------------------------------------------------------
            */

        $mentor1 = DB::table('mentors')->insertGetId([
            'name' => 'Dr. Andi Pratama',
            'phone_number' => '081234567801',
            'email' => 'andi@example.com',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'mentor_id');

        $mentor2 = DB::table('mentors')->insertGetId([
            'name' => 'Dr. Siti Rahma',
            'phone_number' => '081234567802',
            'email' => 'siti@example.com',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'mentor_id');


        /*
            |--------------------------------------------------------------------------
            | 5. COMPETITIONS
            |--------------------------------------------------------------------------
            */

        $competition1 = DB::table('competitions')->insertGetId([
            'competition_name' => 'Data Science Competition',
            'year' => 2026,
            'organizing_institution' => 'Universitas Indonesia',
            'cluster' => 'Data Science',
            'guidebook_link' => 'https://example.com/guidebook1',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'competition_id');

        $competition2 = DB::table('competitions')->insertGetId([
            'competition_name' => 'Business Plan Competition',
            'year' => 2026,
            'organizing_institution' => 'Institut Teknologi Bandung',
            'cluster' => 'Business',
            'guidebook_link' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'competition_id');


        /*
            |--------------------------------------------------------------------------
            | 6. USERS
            |--------------------------------------------------------------------------
            */

        $password = Hash::make('password123');

        $user1 = DB::table('users')->insertGetId([
            'name' => 'Nurul Auliya',
            'username' => 'nurul',
            'email' => 'nurul@example.com',
            'email_verified_at' => $now,
            'password' => $password,
            'role' => 'mahasiswa',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'user_id');

        $user2 = DB::table('users')->insertGetId([
            'name' => 'Budi Santoso',
            'username' => 'budi',
            'email' => 'budi@example.com',
            'email_verified_at' => $now,
            'password' => $password,
            'role' => 'mahasiswa',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'user_id');

        $user3 = DB::table('users')->insertGetId([
            'name' => 'Citra Amelia',
            'username' => 'citra',
            'email' => 'citra@example.com',
            'email_verified_at' => $now,
            'password' => $password,
            'role' => 'mahasiswa',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'user_id');

        $user4 = DB::table('users')->insert([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'email_verified_at' => $now,
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // =========================
        // INSERT DATA PROFILES
        // =========================

        DB::table('profiles')->insert([
            [
                'user_id' => $user1,
                'code' => 'USR001',
                'batch_id' => $batch1,
                'faculty_id' => $faculty1,
                'major_id' => $major1,
                'nim' => 'G150125001',
                'portfolio' => 'https://example.com/nurul',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $user2,
                'code' => 'USR002',
                'batch_id' => $batch1,
                'faculty_id' => $faculty2,
                'major_id' => $major2,
                'nim' => 'G150125002',
                'portfolio' => 'https://example.com/budi',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $user3,
                'code' => 'USR003',
                'batch_id' => $batch2,
                'faculty_id' => $faculty2,
                'major_id' => $major3,
                'nim' => 'G150126003',
                'portfolio' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        /*
            |--------------------------------------------------------------------------
            | 7. POSTS
            |--------------------------------------------------------------------------
            */

        $post1 = DB::table('posts')->insertGetId([
            'profile_id' => $user1,
            'competition_id' => $competition1,
            'quota' => 3,
            'filled_quota' => 1,
            'deadline' => '2026-12-15',
            'post_date' => '2026-11-20',
            'description' => 'Mencari anggota untuk mengikuti Data Science Competition.',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'post_id');

        $post2 = DB::table('posts')->insertGetId([
            'profile_id' => $user2,
            'competition_id' => $competition2,
            'quota' => 2,
            'filled_quota' => 0,
            'deadline' => '2026-12-20',
            'post_date' => '2026-11-21',
            'description' => 'Mencari anggota untuk mengikuti Business Plan Competition.',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'post_id');


        /*
            |--------------------------------------------------------------------------
            | 8. ROLE REQUIREMENTS
            |--------------------------------------------------------------------------
            */

        $role1 = DB::table('role_requirements')->insertGetId([
            'post_id' => $post1,
            'required_role' => 'Data Analyst',
            'required_skill' => 'Statistik dan Python',
            'slot_status' => 'Filled',
            'portfolio_requirement' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'role_requirement_id');

        $role2 = DB::table('role_requirements')->insertGetId([
            'post_id' => $post1,
            'required_role' => 'Programmer',
            'required_skill' => 'Python dan SQL',
            'slot_status' => 'Open',
            'portfolio_requirement' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'role_requirement_id');

        $role3 = DB::table('role_requirements')->insertGetId([
            'post_id' => $post2,
            'required_role' => 'Business Analyst',
            'required_skill' => 'Business Analysis dan Research',
            'slot_status' => 'Open',
            'portfolio_requirement' => false,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'role_requirement_id');


        /*
            |--------------------------------------------------------------------------
            | 9. TEAMS
            |--------------------------------------------------------------------------
            */

        $team1 = DB::table('teams')->insertGetId([
            'competition_id' => $competition1,
            'post_id' => $post1,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'team_id');

        $team2 = DB::table('teams')->insertGetId([
            'competition_id' => $competition2,
            'post_id' => $post2,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'team_id');


        /*
            |--------------------------------------------------------------------------
            | 10. RESPONSES
            |--------------------------------------------------------------------------
            */

        DB::table('responses')->insert([
            [
                'post_id' => $post1,
                'role_requirement_id' => $role1,
                'profile_id' => $user2,
                'response_date' => '2026-11-22',
                'status' => 'Accepted',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'post_id' => $post1,
                'role_requirement_id' => $role2,
                'profile_id' => $user3,
                'response_date' => '2026-11-23',
                'status' => 'Pending',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'post_id' => $post2,
                'role_requirement_id' => $role3,
                'profile_id' => $user1,
                'response_date' => '2026-11-24',
                'status' => 'Rejected',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);


        /*
            |--------------------------------------------------------------------------
            | 11. TEAM MEMBERS
            |--------------------------------------------------------------------------
            */

        DB::table('team_members')->insert([
            [
                'profile_id' => $user1,
                'team_id' => $team1,
                'team_role' => 'Data Analyst',
                'status' => 'Active',
                'joined_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'profile_id' => $user2,
                'team_id' => $team1,
                'team_role' => 'Programmer',
                'status' => 'Active',
                'joined_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'profile_id' => $user3,
                'team_id' => $team2,
                'team_role' => 'Business Analyst',
                'status' => 'Active',
                'joined_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);


        /*
            |--------------------------------------------------------------------------
            | 12. MENTORING REQUESTS
            |--------------------------------------------------------------------------
            */

        $request1 = DB::table('mentoring_requests')->insertGetId([
            'team_id' => $team1,
            'mentor_id' => $mentor1,
            'batch_id' => $batch1,
            'deadline' => '2026-12-10',
            'competition_stage' => 'Penyisihan',
            'mentoring_status' => 'Diajukan',
            'notes' => 'Memerlukan arahan untuk analisis data.',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'mentoring_request_id');

        $request2 = DB::table('mentoring_requests')->insertGetId([
            'team_id' => $team2,
            'mentor_id' => $mentor2,
            'batch_id' => $batch2,
            'deadline' => '2026-12-18',
            'competition_stage' => 'Final',
            'mentoring_status' => 'Sedang dicarikan mentor',
            'notes' => 'Memerlukan masukan untuk proposal bisnis.',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'mentoring_request_id');


        /*
            |--------------------------------------------------------------------------
            | 13. BRAINSTORMINGS
            |--------------------------------------------------------------------------
            */

        DB::table('brainstormings')->insert([
            'mentoring_request_id' => $request1,
            'topics' => 'Diskusi metode analisis data dan pembagian tugas tim.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        /*
            |--------------------------------------------------------------------------
            | 14. WORK REVIEWS
            |--------------------------------------------------------------------------
            */

        DB::table('work_reviews')->insert([
            'mentoring_request_id' => $request1,
            'work_link' => 'https://example.com/data-science-project',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
