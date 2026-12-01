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
            'code' => 'A',
            'name' => 'Fakultas Pertanian',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'faculty_id');

        $faculty2 = DB::table('faculties')->insertGetId([
            'code' => 'B',
            'name' => 'Sekolah Kedokteran Hewan dan Biomedis',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'faculty_id');

        $faculty3 = DB::table('faculties')->insertGetId([
            'code' => 'C',
            'name' => 'Fakultas Perikanan dan Ilmu Kelautan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'faculty_id');

        $faculty4 = DB::table('faculties')->insertGetId([
            'code' => 'D',
            'name' => 'Fakultas Peternakan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'faculty_id');

        $faculty5 = DB::table('faculties')->insertGetId([
            'code' => 'E',
            'name' => 'Fakultas Kehutanan dan Lingkungan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'faculty_id');

        $faculty6 = DB::table('faculties')->insertGetId([
            'code' => 'F',
            'name' => 'Fakultas Teknik dan Teknolog',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'faculty_id');

        $faculty7 = DB::table('faculties')->insertGetId([
            'code' => 'G',
            'name' => 'Fakultas Matematika dan Ilmu Pengetahuan Alam',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'faculty_id');

        $faculty8 = DB::table('faculties')->insertGetId([
            'code' => 'H',
            'name' => 'Fakultas Ekonomi dan Manajemen',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'faculty_id');

        $faculty9 = DB::table('faculties')->insertGetId([
            'code' => 'I',
            'name' => 'Fakultas Ekologi Manusia',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'faculty_id');

        $faculty10 = DB::table('faculties')->insertGetId([
            'code' => 'K',
            'name' => 'Sekolah Bisnis',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'faculty_id');

        $faculty11 = DB::table('faculties')->insertGetId([
            'code' => 'L',
            'name' => 'Fakultas Kedokteran',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'faculty_id');

        $faculty12 = DB::table('faculties')->insertGetId([
            'code' => 'M',
            'name' => 'Sekolah Sains Data, Matematika dan Informatika',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'faculty_id');



        /*
            |--------------------------------------------------------------------------
            | 2. MAJORS
            |--------------------------------------------------------------------------
            */

        // Fakultas Pertanian (A)
        $major1 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A14',
            'name' => 'Manajemen Sumberdaya Lahan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major2 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A24',
            'name' => 'Agronomi dan Hortikultura',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major3 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A34',
            'name' => 'Proteksi Tanaman',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major4 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A44',
            'name' => 'Arsitektur Lanskap',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major5 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A51',
            'name' => 'Smart Agriculture',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major6 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A151',
            'name' => 'Ilmu Tanah',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major7 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A156',
            'name' => 'Ilmu Perencanaan Wilayah',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major8 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A251',
            'name' => 'Ilmu dan Teknologi Benih',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major9 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A252',
            'name' => 'Agronomi dan Hortikultura',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major10 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A253',
            'name' => 'Pemuliaan dan Bioteknologi Tanaman',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major11 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A353',
            'name' => 'Pengendalian Hama Terpadu',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major12 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A451',
            'name' => 'Arsitektur Lanskap',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major13 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A161',
            'name' => 'Ilmu Tanah',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major14 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A262',
            'name' => 'Agronomi dan Hortikultura',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major15 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A263',
            'name' => 'Pemuliaan dan Bioteknologi Tanaman',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major16 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A361',
            'name' => 'Entomologi',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major17 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty1,
            'code' => 'A362',
            'name' => 'Fitopatologi',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        // Sekolah Kedokteran Hewan dan Biomedis (B)
        $major18 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty2,
            'code' => 'B04',
            'name' => 'Kedokteran Hewan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major19 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty2,
            'code' => 'B14',
            'name' => 'Sains Biomedis',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major20 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty2,
            'code' => 'B351',
            'name' => 'Ilmu Biomedis Hewan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major21 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty2,
            'code' => 'B361',
            'name' => 'Ilmu Biomedis Hewan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major22 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty2,
            'code' => 'B094',
            'name' => 'Pendidikan Profesi Dokter Hewan (PPDH)',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        // Fakultas Perikanan dan Ilmu Kelautan (C)
        $major23 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C14',
            'name' => 'Teknologi dan Manajemen Perikanan Budidaya',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major24 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C24',
            'name' => 'Manajemen Sumberdaya Perairan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major25 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C34',
            'name' => 'Teknologi Hasil Perairan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major26 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C44',
            'name' => 'Teknologi dan Manajemen Perikanan Tangkap',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major27 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C54',
            'name' => 'Ilmu dan Teknologi Kelautan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major28 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C151',
            'name' => 'Ilmu Akuakultur',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major29 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C251',
            'name' => 'Pengelolaan Sumberdaya Perairan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major30 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C252',
            'name' => 'Pengelolaan Sumberdaya Pesisir dan Lautan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major31 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C351',
            'name' => 'Teknologi Hasil Perairan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major32 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C453',
            'name' => 'Teknologi Perikanan Laut',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major33 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C551',
            'name' => 'Ilmu Kelautan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major34 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C552',
            'name' => 'Teknologi Kelautan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major35 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C161',
            'name' => 'Ilmu Akuakultur',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major36 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C261',
            'name' => 'Pengelolaan Sumberdaya Perairan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major37 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C262',
            'name' => 'Pengelolaan Sumberdaya Pesisir dan Lautan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major38 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C361',
            'name' => 'Teknologi Hasil Perairan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major39 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C463',
            'name' => 'Teknologi Perikanan Laut',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major40 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C561',
            'name' => 'Ilmu Kelautan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major41 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty3,
            'code' => 'C562',
            'name' => 'Teknologi Kelautan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        // Fakultas Peternakan (D)
        $major42 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty4,
            'code' => 'D14',
            'name' => 'Teknologi Produksi Ternak',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major43 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty4,
            'code' => 'D24',
            'name' => 'Nutrisi dan Teknologi Pakan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major44 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty4,
            'code' => 'D34',
            'name' => 'Teknologi Hasil Ternak',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major45 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty4,
            'code' => 'D151',
            'name' => 'Ilmu Produksi dan Teknologi Peternakan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major46 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty4,
            'code' => 'D251',
            'name' => 'Ilmu Nutrisi dan Pakan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major47 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty4,
            'code' => 'D161',
            'name' => 'Ilmu Produksi dan Teknologi Peternakan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major48 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty4,
            'code' => 'D261',
            'name' => 'Ilmu Nutrisi dan Pakan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        // Fakultas Kehutanan dan Lingkungan (E)
        $major49 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty5,
            'code' => 'E14',
            'name' => 'Manajemen Hutan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major50 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty5,
            'code' => 'E24',
            'name' => 'Teknologi Hasil Hutan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major51 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty5,
            'code' => 'E34',
            'name' => 'Konservasi Sumberdaya Hutan dan Ekowisata',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major52 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty5,
            'code' => 'E44',
            'name' => 'Silvikultur',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major53 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty5,
            'code' => 'E151',
            'name' => 'Ilmu Pengelolaan Hutan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major54 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty5,
            'code' => 'E251',
            'name' => 'Ilmu dan Teknologi Hasil Hutan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major55 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty5,
            'code' => 'E351',
            'name' => 'Konservasi Biodiversitas Tropika',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major56 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty5,
            'code' => 'E451',
            'name' => 'Silvikultur Tropika',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major57 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty5,
            'code' => 'E161',
            'name' => 'Ilmu Pengelolaan Hutan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major58 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty5,
            'code' => 'E261',
            'name' => 'Ilmu dan Teknologi Hasil Hutan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major59 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty5,
            'code' => 'E361',
            'name' => 'Konservasi Biodiversitas Tropika',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major60 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty5,
            'code' => 'E461',
            'name' => 'Silvikultur Tropika',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        // Fakultas Teknik dan Teknologi (F)
        $major61 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F01',
            'name' => 'Teknik Pertanian dan Biosistem',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major62 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F02',
            'name' => 'Teknologi Pangan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major63 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F03',
            'name' => 'Teknologi Industri Pertanian',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major64 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F04',
            'name' => 'Teknik Sipil dan Lingkungan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major65 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F05',
            'name' => 'Teknik Mesin',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major66 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F06',
            'name' => 'Teknik Kimia',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major67 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F151',
            'name' => 'Teknik Pertanian dan Biosistem',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major68 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F152',
            'name' => 'Teknologi Pascapanen',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major69 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F251',
            'name' => 'Ilmu Pangan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major70 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F252',
            'name' => 'Teknologi Pangan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major71 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F253',
            'name' => 'Keamanan Pangan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major72 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F351',
            'name' => 'Teknik Industri Pertanian',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major73 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F451',
            'name' => 'Teknik Sipil dan Lingkungan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major74 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F163',
            'name' => 'Ilmu Keteknikan Pertanian',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major75 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F261',
            'name' => 'Ilmu Pangan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major76 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty6,
            'code' => 'F361',
            'name' => 'Teknik Industri Pertanian',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        // Fakultas Matematika dan Ilmu Pengetahuan Alam (G)
        $major77 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G01',
            'name' => 'BioInformatika',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major78 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G24',
            'name' => 'Meteorologi Terapan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major79 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G34',
            'name' => 'Biologi',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major80 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G44',
            'name' => 'Kimia',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major81 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G74',
            'name' => 'Fisika',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major82 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G84',
            'name' => 'Biokimia',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major83 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G251',
            'name' => 'Klimatologi Terapan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major84 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G351',
            'name' => 'Mikrobiologi',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major85 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G352',
            'name' => 'Biosains Hewan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major86 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G353',
            'name' => 'Biologi Tumbuhan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major87 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G451',
            'name' => 'Kimia',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major88 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G751',
            'name' => 'Biofisika',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major89 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G851',
            'name' => 'Biokimia',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major90 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G261',
            'name' => 'Klimatologi Terapan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major91 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G361',
            'name' => 'Mikrobiologi',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major92 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G362',
            'name' => 'Biosains Hewan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major93 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G363',
            'name' => 'Biologi Tumbuhan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major94 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G461',
            'name' => 'Ilmu Kimia',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major95 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G761',
            'name' => 'Fisika',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major96 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty7,
            'code' => 'G861',
            'name' => 'Biokimia',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        // Fakultas Ekonomi dan Manajemen (H)
        $major97 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H14',
            'name' => 'Ekonomi Pembangunan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major98 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H24',
            'name' => 'Manajemen',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major99 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H34',
            'name' => 'Agribisnis',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major100 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H44',
            'name' => 'Ekonomi Sumberdaya dan Lingkungan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major101 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H54',
            'name' => 'Ilmu Ekonomi Syariah',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major102 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H051',
            'name' => 'Ilmu Perencanaan Pembangunan Wilayah dan Pedesaan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major103 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H052',
            'name' => 'Manajemen Pembangunan Daerah',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major104 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H151',
            'name' => 'Ilmu Ekonomi',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major105 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H251',
            'name' => 'Ilmu Manajemen',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major106 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H351',
            'name' => 'Sains Agribisnis',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major107 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H451',
            'name' => 'Ekonomi Sumberdaya dan Lingkungan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major108 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H453',
            'name' => 'Ilmu Ekonomi Pertanian',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major109 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H454',
            'name' => 'Ekonomi Kelautan Tropika',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major110 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H551',
            'name' => 'Ilmu Ekonomi Syariah',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major111 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H061',
            'name' => 'Ilmu Perencanaan Pembangunan Wilayah dan Pedesaan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major112 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H161',
            'name' => 'Ilmu Ekonomi',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major113 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H261',
            'name' => 'Ilmu Manajemen',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major114 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H361',
            'name' => 'Sains Agribisnis',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major115 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H463',
            'name' => 'Ilmu Ekonomi Pertanian',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major116 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty8,
            'code' => 'H464',
            'name' => 'Ekonomi Kelautan Tropika',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        // Fakultas Ekologi Manusia (I)
        $major117 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty9,
            'code' => 'I14',
            'name' => 'Ilmu Gizi',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major118 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty9,
            'code' => 'I24',
            'name' => 'Ilmu Keluarga dan Konsumen',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major119 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty9,
            'code' => 'I34',
            'name' => 'Komunikasi dan Pengembangan Masyarakat',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major120 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty9,
            'code' => 'I154',
            'name' => 'Ilmu Gizi',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major121 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty9,
            'code' => 'I251',
            'name' => 'Ilmu Keluarga dan Perkembangan Anak',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major122 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty9,
            'code' => 'I352',
            'name' => 'Komunikasi Pembangunan Pertanian dan Pedesaan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major123 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty9,
            'code' => 'I353',
            'name' => 'Sosiologi Pedesaan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major124 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty9,
            'code' => 'I164',
            'name' => 'Ilmu Gizi',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major125 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty9,
            'code' => 'I261',
            'name' => 'Ilmu Keluarga',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major126 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty9,
            'code' => 'I362',
            'name' => 'Komunikasi Pembangunan Pertanian dan Pedesaan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major127 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty9,
            'code' => 'I363',
            'name' => 'Sosiologi Pedesaan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major128 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty9,
            'code' => 'I191',
            'name' => 'Pendidikan Profesi Dietisien (RDN)',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        // Sekolah Bisnis (K)
        $major129 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty10,
            'code' => 'K14',
            'name' => 'Bisnis',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major130 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty10,
            'code' => 'K151',
            'name' => 'Manajemen dan Bisnis',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major131 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty10,
            'code' => 'K161',
            'name' => 'Manajemen dan Bisnis',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        // Fakultas Kedokteran (L)
        $major132 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty11,
            'code' => 'L14',
            'name' => 'Kedokteran',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        // Sekolah Sains Data, Matematika dan Informatika (M)
        $major133 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty12,
            'code' => 'M01',
            'name' => 'Statistika dan Sains Data',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major134 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty12,
            'code' => 'M02',
            'name' => 'Matematika',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major135 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty12,
            'code' => 'M03',
            'name' => 'Ilmu Komputer',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major136 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty12,
            'code' => 'M04',
            'name' => 'Aktuaria',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major137 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty12,
            'code' => 'M05',
            'name' => 'Kecerdasan Buatan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major138 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty12,
            'code' => 'M051',
            'name' => 'Statistika dan Sains Data',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major139 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty12,
            'code' => 'M052',
            'name' => 'Matematika Terapan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major140 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty12,
            'code' => 'M053',
            'name' => 'Ilmu Komputer',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major141 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty12,
            'code' => 'M061',
            'name' => 'Statistika dan Sains Data',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major142 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty12,
            'code' => 'M063',
            'name' => 'Ilmu Komputer',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        // Sekolah Vokasi (J)
        $major143 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JA41',
            'name' => 'Komunikasi Digital dan Media',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major144 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JB41',
            'name' => 'Ekowisata',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major145 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JC41',
            'name' => 'Teknologi Rekayasa Perangkat Lunak',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major146 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JD41',
            'name' => 'Teknologi Rekayasa Komputer',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major147 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JE41',
            'name' => 'Supervisor Jaminan Mutu Pangan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major148 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JF41',
            'name' => 'Manajemen Industri Jasa Makanan dan Gizi',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major149 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JG41',
            'name' => 'Pemuliaan Tanaman dan Teknologi Benih',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major150 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JH41',
            'name' => 'Teknologi dan Manajemen Pembenihan Ikan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major151 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JI41',
            'name' => 'Teknologi dan Manajemen Ternak',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major152 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JJ41',
            'name' => 'Manajemen Agribisnis',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major153 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JK41',
            'name' => 'Manajemen Industri',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major154 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JL41',
            'name' => 'Analisis Kimia',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major155 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JM41',
            'name' => 'Teknik dan Manajemen Lingkungan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major156 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JN41',
            'name' => 'Akuntansi',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major157 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JP41',
            'name' => 'Paramedik Veteriner',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major158 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JT41',
            'name' => 'Teknologi dan Manajemen Produksi Perkebunan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major159 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty13,
            'code' => 'JW41',
            'name' => 'Teknologi Produksi dan Pengembangan Masyarakat Pertanian',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        // Sekolah Pascasarjana (P)
        $major160 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty14,
            'code' => 'P051',
            'name' => 'Bioteknologi',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major161 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty14,
            'code' => 'P052',
            'name' => 'Ilmu Pengelolaan Sumberdaya Alam dan Lingkungan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major162 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty14,
            'code' => 'P053',
            'name' => 'Primatologi',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major163 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty14,
            'code' => 'P054',
            'name' => 'Pengembangan Industri Kecil Menengah',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major164 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty14,
            'code' => 'P055',
            'name' => 'Logistik Agro-Maritim',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major165 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty14,
            'code' => 'P062',
            'name' => 'Ilmu Pengelolaan Sumberdaya Alam dan Lingkungan',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major166 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty14,
            'code' => 'P063',
            'name' => 'Primatologi',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'major_id');

        $major167 = DB::table('majors')->insertGetId([
            'faculty_id' => $faculty14,
            'code' => 'P091',
            'name' => 'Pendidikan Profesi Insinyur (PPI)',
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
