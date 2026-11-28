<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MentoringRequest;
use App\Models\Team;

class MentoringRequestMahasiswaController extends Controller
{

    public function index()
    {
        $profile = auth()->user()->profile;
        $timSaya = collect();

        $permintaanQuery = MentoringRequest::query();

        if ($profile) {
            $profileId = $profile->profile_id;

            $timSaya = Team::with('competition')
                ->whereHas('teamMembers', function ($query) use ($profileId) {
                    $query->where('profile_id', $profileId)
                        ->where('status', 'Active');
                })
                ->get();

            $permintaanQuery->whereHas('team.teamMembers', function ($query) use ($profileId) {
                $query->where('profile_id', $profileId)
                    ->where('status', 'Active');
            });
        } else {
            $permintaanQuery->whereRaw('1 = 0');
        }

        $permintaan = $permintaanQuery
            ->with(['team.competition', 'batch', 'mentor'])
            ->latest()
            ->paginate(10);

        return view('mahasiswa.mentoring.index', compact(
            'profile',
            'timSaya',
            'permintaan'
        ));
    }


    public function store(Request $request)
    {
        $profile = auth()->user()->profile;

        if (!$profile) {
            return back()->with('error', 'Profil mahasiswa belum tersedia.');
        }

        // Validasi input formulir
        $validated = $request->validate([
            'team_id' => ['required', 'integer'],
            'competition_stage' => ['required', 'string', 'max:100'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string'],
        ]);

        // Pastikan mahasiswa merupakan anggota aktif tim tersebut
        $team = Team::where('team_id', $validated['team_id'])
            ->whereHas('teamMembers', function ($query) use ($profile) {
                $query->where('profile_id', $profile->profile_id)
                    ->where('status', 'Active');
            })
            ->first();

        if (!$team) {
            return back()->with('error', 'Kamu tidak memiliki akses ke tim tersebut.');
        }

        // Membuat permintaan mentoring baru
        MentoringRequest::create([
            'team_id' => $team->team_id,
            'mentor_id' => null,
            'batch_id' => $profile->batch_id,
            'deadline' => $validated['deadline'],
            'competition_stage' => $validated['competition_stage'],
            'mentoring_status' => 'Diajukan',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('mahasiswa.mentoring.index')
            ->with('success', 'Permintaan mentoring berhasil dikirim.');
    }
}
