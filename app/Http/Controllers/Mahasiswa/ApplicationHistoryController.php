<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Response;

class ApplicationHistoryController extends Controller
{
    public function index()
    {
        $profile = auth()->user()->profile;

        $totalPengajuan = 0;
        $pending = 0;
        $accepted = 0;
        $rejected = 0;

        $query = Response::query();

        if ($profile) {
            $profileId = $profile->profile_id;

            $query->where('profile_id', $profileId);

            $totalPengajuan = Response::where('profile_id', $profileId)->count();

            $pending = Response::where('profile_id', $profileId)
                ->where('status', 'Pending')
                ->count();

            $accepted = Response::where('profile_id', $profileId)
                ->where('status', 'Accepted')
                ->count();

            $rejected = Response::where('profile_id', $profileId)
                ->where('status', 'Rejected')
                ->count();
        } else {
            $query->whereRaw('1 = 0');
        }

        $pengajuan = $query
            ->with(['post.competition', 'roleRequirement'])
            ->latest('response_date')
            ->paginate(10);

        return view('mahasiswa.applications.index', compact(
            'pengajuan',
            'totalPengajuan',
            'pending',
            'accepted',
            'rejected'
        ));
    }
}
