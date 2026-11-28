<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Response;
use App\Models\TeamMember;
use App\Models\MentoringRequest;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil profile mahasiswa yang sedang login
        $profile = auth()->user()->profile;

        // Nilai awal jika mahasiswa belum memiliki profile
        $kompetisiDiikuti = 0;
        $timAktif = 0;
        $pengajuanPending = 0;
        $permintaanMentoringAktif = 0;

        $rekomendasiKompetisi = collect();
        $aktivitasTerbaru = collect();

        // Jika mahasiswa sudah memiliki profile
        if ($profile) {
            $profileId = $profile->profile_id;

            // 1. Menghitung jumlah tim aktif
            $timAktif = TeamMember::where('profile_id', $profileId)
                ->where('status', 'Active')
                ->distinct('team_id')
                ->count('team_id');

            // 2. Menghitung jumlah kompetisi yang diikuti
            $kompetisiDiikuti = TeamMember::join(
                    'teams',
                    'team_members.team_id',
                    '=',
                    'teams.team_id'
                )
                ->where('team_members.profile_id', $profileId)
                ->where('team_members.status', 'Active')
                ->distinct()
                ->count('teams.competition_id');

            // 3. Menghitung pengajuan yang masih Pending
            $pengajuanPending = Response::where('profile_id', $profileId)
                ->where('status', 'Pending')
                ->count();

            // 4. Menghitung permintaan mentoring yang belum Closed
            $permintaanMentoringAktif = MentoringRequest::join(
                    'teams',
                    'mentoring_requests.team_id',
                    '=',
                    'teams.team_id'
                )
                ->join(
                    'team_members',
                    'teams.team_id',
                    '=',
                    'team_members.team_id'
                )
                ->where('team_members.profile_id', $profileId)
                ->where('team_members.status', 'Active')
                ->where('mentoring_requests.mentoring_status', '!=', 'Closed')
                ->distinct()
                ->count('mentoring_requests.mentoring_request_id');

            // 5. Mengambil rekomendasi kompetisi
            // Post masih memiliki kuota dan deadline belum lewat
            $rekomendasiKompetisi = Post::with('competition')
                ->whereDate('deadline', '>=', today())
                ->whereColumn('filled_quota', '<', 'quota')
                ->orderByDesc('post_date')
                ->take(5)
                ->get();

            // 6. Mengambil aktivitas pengajuan terbaru
            $aktivitasPengajuan = Response::with('post.competition')
                ->where('profile_id', $profileId)
                ->latest('created_at')
                ->take(5)
                ->get()
                ->map(function ($response) {
                    return [
                        'jenis' => 'Pengajuan Kompetisi',
                        'nama' => $response->post?->competition?->competition_name
                            ?? 'Kompetisi',
                        'status' => $response->status,
                        'tanggal' => $response->created_at,
                    ];
                });

            // 7. Mengambil aktivitas mentoring terbaru
            $aktivitasMentoring = MentoringRequest::with('team.competition')
                ->whereHas('team.teamMembers', function ($query) use ($profileId) {
                    $query->where('profile_id', $profileId)
                        ->where('status', 'Active');
                })
                ->latest('created_at')
                ->take(5)
                ->get()
                ->map(function ($request) {
                    return [
                        'jenis' => 'Permintaan Mentoring',
                        'nama' => $request->team?->competition?->competition_name
                            ?? 'Kompetisi',
                        'status' => $request->mentoring_status,
                        'tanggal' => $request->created_at,
                    ];
                });

            // Menggabungkan dan mengurutkan aktivitas terbaru
            $aktivitasTerbaru = $aktivitasPengajuan
                ->concat($aktivitasMentoring)
                ->sortByDesc('tanggal')
                ->take(5)
                ->values();
        }

        return view('mahasiswa.dashboard', compact(
            'profile',
            'kompetisiDiikuti',
            'timAktif',
            'pengajuanPending',
            'permintaanMentoringAktif',
            'rekomendasiKompetisi',
            'aktivitasTerbaru'
        ));
    }
}
