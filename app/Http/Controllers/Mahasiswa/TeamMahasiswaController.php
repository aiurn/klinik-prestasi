<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamMahasiswaController extends Controller
{
    public function index()
    {
        $profile = auth()->user()->profile;

        $totalTimAktif = 0;

        $query = Team::query();

        if ($profile) {
            $profileId = $profile->profile_id;

            // Hanya mengambil tim yang diikuti mahasiswa
            // dengan status keanggotaan Active
            $query->whereHas('teamMembers', function ($q) use ($profileId) {
                $q->where('profile_id', $profileId)
                  ->where('status', 'Active');
            });

            $totalTimAktif = (clone $query)->count();

            // Mengambil informasi kompetisi dan anggota tim
            $query->with([
                'competition',
                'post',
                'teamMembers' => function ($q) {
                    $q->where('status', 'Active')
                      ->with('profile.user');
                }
            ]);
        } else {
            $query->whereRaw('1 = 0');
        }

        $timSaya = $query
            ->latest('created_at')
            ->paginate(9);

        return view('mahasiswa.teams.index', compact(
            'timSaya',
            'totalTimAktif',
            'profile'
        ));
    }
}
